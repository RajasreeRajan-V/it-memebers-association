{{-- resources/views/mentor/resume-reviews/index.blade.php --}}
@extends('layouts.app')

@section('content')

@php
    // ---------- Resume URL (expected DB value: resumes/example.pdf) ----------
    $resumeUrl = null;

    if ($selected && !empty($selected->resume_path)) {
        $resumePath = ltrim($selected->resume_path, '/');

        // Avoid storage/storage/... if "storage/" is already stored in the DB
        if (str_starts_with($resumePath, 'storage/')) {
            $resumePath = substr($resumePath, 8);
        }

        // Remove public/ if accidentally stored in the DB
        if (str_starts_with($resumePath, 'public/')) {
            $resumePath = substr($resumePath, 7);
        }

        $resumeUrl = asset('storage/' . $resumePath);
    }
@endphp

<div class="rr-page">
    <div class="container-fluid px-3 px-md-4 py-4">

        @if (session('success'))
            <div class="rr-alert success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif


        {{-- ===================== HERO ===================== --}}

        @php
            $heroReviews = collect($reviews->items())->take(3);
        @endphp

        <section class="rr-hero mb-4">

            <div class="rr-hero-content">

                <span class="rr-hero-eyebrow">
                    <i class="fa-regular fa-file-lines"></i>
                    Mentor Reviews
                </span>

                <h1 class="rr-hero-title">
                    Resume Reviews <span class="blue">Built By Mentors, For Mentees</span>
                </h1>

                <p class="rr-hero-description">
                    Review students' resumes and provide constructive feedback to help
                    them improve, stand out, and land the roles they're aiming for.
                </p>

                <div class="rr-hero-actions">
                    <a href="{{ route('mentor.resume-reviews.index', ['tab' => 'pending']) }}" class="rr-hero-btn">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        Start Reviewing
                    </a>
                </div>

                <div class="rr-hero-stats">

                    <div class="rr-mini-stat">
                        <div class="rr-mini-icon"><i class="fa-regular fa-clock"></i></div>
                        <div>
                            <p class="rr-mini-value">{{ $counts['pending'] ?? 0 }}</p>
                            <p class="rr-mini-label">Pending Reviews</p>
                        </div>
                    </div>

                    <div class="rr-mini-stat orange">
                        <div class="rr-mini-icon"><i class="fa-solid fa-spinner"></i></div>
                        <div>
                            <p class="rr-mini-value">{{ $counts['in_progress'] ?? 0 }}</p>
                            <p class="rr-mini-label">In Progress</p>
                        </div>
                    </div>

                    <div class="rr-mini-stat green">
                        <div class="rr-mini-icon"><i class="fa-solid fa-check-double"></i></div>
                        <div>
                            <p class="rr-mini-value">{{ $counts['reviewed'] ?? 0 }}</p>
                            <p class="rr-mini-label">Reviewed</p>
                        </div>
                    </div>

                </div>

            </div>


            <aside class="rr-hero-panel">

                <div class="rr-hero-panel-head">
                    <span>
                        <i class="fa-regular fa-file-lines"></i>
                        Latest Requests
                    </span>
                    <small>Recent</small>
                </div>

                @forelse ($heroReviews as $heroIndex => $heroReview)

                    <a
                        href="{{ route('mentor.resume-reviews.show', ['review' => $heroReview, 'tab' => $tab, 'q' => $search]) }}"
                        class="rr-hero-top-item"
                    >
                        <span class="rr-hero-rank">{{ $heroIndex + 1 }}</span>

                        <div class="rr-hero-top-text">
                            <p>{{ $heroReview->student->name ?? 'Unknown Student' }}</p>
                            <small>
                                {{ $heroReview->review_type }}
                                ·
                                {{ ucfirst(str_replace('_', ' ', $heroReview->status)) }}
                            </small>
                        </div>
                    </a>

                @empty

                    <p class="rr-hero-panel-empty">
                        No review requests yet.
                    </p>

                @endforelse

            </aside>

        </section>


        {{-- ===================== TABS ===================== --}}
        <div class="rr-tabbar mb-4">

            @php
                $tabMeta = [
                    'pending'     => ['label' => 'Pending Reviews', 'badge' => 'rr-badge-blue'],
                    'in_progress' => ['label' => 'In Progress',     'badge' => 'rr-badge-orange'],
                    'reviewed'    => ['label' => 'Reviewed',        'badge' => 'rr-badge-green'],
                    'all'         => ['label' => 'All Reviews',     'badge' => 'rr-badge-purple'],
                ];
            @endphp

            @foreach ($tabMeta as $key => $meta)
                <a href="{{ route('mentor.resume-reviews.index', ['tab' => $key, 'q' => $search]) }}"
                   class="rr-tab {{ $tab === $key ? 'rr-tab-active' : '' }}">
                    {{ $meta['label'] }}
                    <span class="rr-pill {{ $meta['badge'] }}">{{ $counts[$key] }}</span>
                </a>
            @endforeach

        </div>


        <div class="rr-row">

            {{-- ===================== LEFT COLUMN ===================== --}}
            <div class="rr-col-left">

                {{-- Review Requests --}}
                <div class="card rr-card border-0 mb-4">

                    <div class="card-header rr-list-head">

                        <div class="rr-list-title-row">
                            <h2 class="rr-list-title">Review Requests</h2>
                            <span class="rr-list-count">{{ $counts[$tab] ?? $reviews->count() }}</span>
                        </div>

                        <form method="GET" action="{{ route('mentor.resume-reviews.index') }}">

                            <input type="hidden" name="tab" value="{{ $tab }}">

                            <div class="input-group input-group-sm rr-search">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                </span>
                                <input type="text"
                                       name="q"
                                       value="{{ $search }}"
                                       placeholder="Search by name or skills"
                                       class="form-control border-start-0 ps-0">
                            </div>

                        </form>

                    </div>


                    <div class="list-group list-group-flush rr-scroll" id="reviewList">

                        @forelse ($reviews as $index => $item)

                            @php
                                $isActive = $selected && $selected->id === $item->id;

                                $itemBadge = match($item->status) {
                                    'completed' => ['label' => 'Reviewed',  'class' => 'rr-badge-green'],
                                    'in_review' => ['label' => 'In Review', 'class' => 'rr-badge-orange'],
                                    'rejected'  => ['label' => 'Rejected',  'class' => 'rr-badge-red'],
                                    default     => [
                                        'label' => ucfirst(str_replace('_', ' ', $item->status)),
                                        'class' => 'rr-badge-blue',
                                    ],
                                };
                            @endphp


                            <a href="{{ route('mentor.resume-reviews.show', ['review' => $item, 'tab' => $tab, 'q' => $search]) }}"
                               class="list-group-item list-group-item-action py-3 border-0 border-bottom rr-review-item {{ $isActive ? 'rr-item-active' : '' }} {{ ($index >= 3 && !$isActive) ? 'd-none rr-hidden-item' : '' }}"
                               data-index="{{ $index }}">

                                <div class="d-flex align-items-start gap-2">

                                    <img src="{{ $item->student->avatar_url
                                        ?? 'https://ui-avatars.com/api/?name=' . urlencode($item->student->name ?? 'Student') . '&background=EDE9FE&color=6D28D9' }}"
                                         class="rounded-circle flex-shrink-0"
                                         width="36" height="36" alt="">

                                    <div class="flex-grow-1 min-w-0">

                                        <div class="d-flex justify-content-between align-items-start rr-item-head">
                                            <p class="fw-semibold mb-0 text-truncate rr-item-name"
                                               title="{{ $item->student->name ?? 'Unknown Student' }}">
                                                {{ $item->student->name ?? 'Unknown Student' }}
                                            </p>
                                            <span class="rr-time flex-shrink-0">
                                                {{ $item->created_at->diffForHumans(null, true) }}
                                            </span>
                                        </div>

                                        <p class="small text-muted mb-2 text-truncate rr-item-sub">
                                            {{ $item->student->college ?? $item->student->institution ?? '' }}
                                        </p>

                                        <div class="d-flex flex-wrap gap-1 align-items-center">

                                            @foreach (($item->skills ?? [$item->review_type]) as $i => $skill)
                                                @if($i < 3)
                                                    <span class="rr-tag rr-tag-{{ $i % 3 }}">{{ $skill }}</span>
                                                @endif
                                            @endforeach

                                            <span class="rr-pill {{ $itemBadge['class'] }}">{{ $itemBadge['label'] }}</span>

                                        </div>

                                    </div>

                                </div>

                            </a>

                        @empty

                            <div class="text-center text-muted py-5">No resumes in this tab.</div>

                        @endforelse

                    </div>


                    @if ($reviews->count() > 3)
                        <div class="text-center py-2" id="loadMoreContainer">
                            <a href="#" class="small text-muted text-decoration-none" id="loadMoreBtn">
                                Load More <i class="fa-solid fa-chevron-down ms-1"></i>
                            </a>
                        </div>
                    @endif


                    @if ($reviews->hasPages())
                        <div class="card-footer bg-white text-center border-0">
                            {{ $reviews->links() }}
                        </div>
                    @endif

                </div>


                {{-- ===================== STUDENT DETAILS + REVIEW HISTORY ===================== --}}
                @if ($selected)

                    {{-- Student Details --}}
                    <div class="card rr-card rr-side-card border-0 mb-4">

                        <div class="rr-side-card-accent"></div>

                        <div class="card-body">

                            <p class="rr-side-label mb-3">
                                <i class="fa-regular fa-id-card"></i>
                                Student Details
                            </p>

                            <div class="d-flex align-items-center gap-3 mb-3">

                                <img src="{{ $selected->student->avatar_url
                                    ?? 'https://ui-avatars.com/api/?name=' . urlencode($selected->student->name ?? 'Student') . '&size=80&background=EDE9FE&color=6D28D9' }}"
                                     class="rounded-circle rr-side-avatar"
                                     width="56" height="56" alt="">

                                <div class="min-w-0">
                                    <h3 class="h6 fw-semibold mb-1 text-truncate">
                                        {{ $selected->student->name ?? 'Unknown Student' }}
                                    </h3>
                                    <p class="small text-muted mb-0 text-truncate">
                                        {{ $selected->student->college ?? $selected->student->institution ?? '' }}
                                    </p>
                                </div>

                            </div>


                            <ul class="list-unstyled small mb-3 rr-side-list">

                                @if ($selected->student->studentRegistration)

                                    <li class="mb-2 text-muted">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                        {{ $selected->student->studentRegistration->course ?? 'N/A' }}
                                        @if($selected->student->studentRegistration->year)
                                            - Year {{ $selected->student->studentRegistration->year }}
                                        @endif
                                    </li>

                                    <li class="mb-2 text-muted">
                                        <i class="fa-solid fa-building"></i>
                                        {{ $selected->student->studentRegistration->college_name
                                            ?? $selected->student->studentRegistration->university
                                            ?? 'N/A' }}
                                    </li>

                                    <li class="mb-2 text-truncate">
                                        <i class="fa-regular fa-envelope"></i>
                                        {{ $selected->student->email ?? '—' }}
                                    </li>

                                    <li class="mb-2">
                                        <i class="fa-solid fa-phone"></i>
                                        {{ $selected->student->phone ?? '—' }}
                                    </li>

                                    @if($selected->student->studentRegistration->skills)
                                        <li class="mb-2">
                                            <i class="fa-solid fa-code"></i>
                                            <span class="rr-side-skills">
                                                @php
                                                    $skills = is_array($selected->student->studentRegistration->skills)
                                                        ? $selected->student->studentRegistration->skills
                                                        : explode(',', $selected->student->studentRegistration->skills);
                                                @endphp

                                                {{ implode(', ', array_slice($skills, 0, 5)) }}

                                                @if(count($skills) > 5)
                                                    +{{ count($skills) - 5 }} more
                                                @endif
                                            </span>
                                        </li>
                                    @endif

                                    <li>
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $selected->student->location ?? '—' }}
                                    </li>

                                @else

                                    <li class="mb-2 text-truncate">
                                        <i class="fa-regular fa-envelope"></i>
                                        {{ $selected->student->email ?? '—' }}
                                    </li>

                                    <li class="mb-2">
                                        <i class="fa-solid fa-phone"></i>
                                        {{ $selected->student->phone ?? '—' }}
                                    </li>

                                    <li>
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $selected->student->location ?? '—' }}
                                    </li>

                                @endif

                            </ul>

                        </div>

                    </div>


                    {{-- Review History --}}
                    <div class="card rr-card rr-side-card border-0">

                        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-0">

                            <h3 class="h6 fw-semibold mb-0">
                                <i class="fa-solid fa-file-circle-check me-2" style="color: var(--rr-primary);"></i>
                                Review History
                            </h3>

                            <a href="#" class="rr-side-link rr-side-link-sm">View All</a>

                        </div>


                        <div class="list-group list-group-flush">

                            @forelse ($reviewHistory as $past)

                                <div class="list-group-item py-3 border-0 border-bottom rr-history-item">

                                    <div class="d-flex justify-content-between align-items-center mb-1">

                                        <span class="rr-pill {{ ($past->status ?? '') === 'in_progress' ? 'rr-badge-orange' : 'rr-badge-green' }}">
                                            {{ ($past->status ?? '') === 'in_progress' ? 'In Progress' : 'Reviewed' }}
                                        </span>

                                        <span class="small text-muted">
                                            {{ optional($past->reviewed_at)->format('d M Y') }}
                                        </span>

                                    </div>


                                    <p class="small mb-1">
                                        Overall Rating:
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star {{ $i <= ($past->overall_rating ?? 0) ? 'text-warning' : 'text-secondary opacity-25' }} small"></i>
                                        @endfor
                                    </p>


                                    @if ($past->strengths)
                                        <p class="small text-muted mb-1 text-truncate">{{ $past->strengths }}</p>
                                    @endif


                                    <a href="#" class="rr-side-link rr-side-link-sm">View Feedback</a>

                                </div>

                            @empty

                                <div class="list-group-item text-center text-muted py-4 small border-0">
                                    No previous reviews for this student.
                                </div>

                            @endforelse

                        </div>

                    </div>

                @else

                    <div class="card rr-card rr-side-card border-0">
                        <div class="card-body text-center py-5">
                            <i class="fa-regular fa-id-card fa-2x text-muted mb-3"></i>
                            <p class="fw-semibold mb-1">No student selected</p>
                            <p class="small text-muted mb-0">
                                Pick a request to see student details and review history here.
                            </p>
                        </div>
                    </div>

                @endif

            </div>


            {{-- ===================== RIGHT COLUMN: RESUME TO REVIEW ===================== --}}
            <div class="rr-col-resume">

                @if ($selected)

                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                        <h2 class="h6 fw-semibold mb-0">Resume to Review</h2>

                        <div class="d-flex gap-2 flex-wrap">

                            @if ($resumeUrl)

                                <a href="{{ $resumeUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="fa-regular fa-eye me-1"></i>
                                    View Full Resume
                                </a>

                                <a href="{{ $resumeUrl }}"
                                   download
                                   class="btn btn-sm btn-primary rounded-pill px-3">
                                    <i class="fa-solid fa-download me-1"></i>
                                    Download Resume
                                </a>

                            @else

                                <span class="badge bg-light text-muted border px-3 py-2">Resume not available</span>

                            @endif

                        </div>

                    </div>


                    {{-- PROFILE + SUMMARY CARD --}}
                    <div class="card rr-card border-0 mb-4 overflow-hidden">

                        <div class="rr-profile-row">

                            {{-- Dark profile panel --}}
                            <div class="rr-profile-panel p-4 text-center text-sm-start">

                                <img src="{{ $selected->student->avatar_url
                                    ?? 'https://ui-avatars.com/api/?name=' . urlencode($selected->student->name ?? 'Student') . '&background=6D28D9&color=fff' }}"
                                     class="rounded-3 mb-3"
                                     width="72" height="72" alt="">

                                <p class="text-white fw-semibold mb-1">
                                    {{ $selected->student->name ?? 'Unknown Student' }}
                                </p>

                                <span class="rr-role-badge mb-3 d-inline-block">
                                    {{ $selected->target_role ?? 'Data Scientist' }}
                                </span>

                                <ul class="list-unstyled small text-white-50 mt-3 mb-0">
                                    <li class="mb-2 text-truncate">
                                        <i class="fa-regular fa-envelope me-2"></i>
                                        {{ $selected->student->email ?? '—' }}
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-phone me-2"></i>
                                        {{ $selected->student->phone ?? '—' }}
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-location-dot me-2"></i>
                                        {{ $selected->student->location ?? '—' }}
                                    </li>
                                </ul>

                            </div>


                            {{-- Summary / skills / experience --}}
                            <div class="p-4">

                                @if ($selected->goal)
                                    <p class="rr-section-label mb-1">Summary</p>
                                    <p class="small text-muted mb-3">{{ $selected->goal }}</p>
                                @endif


                                @if (!empty($selected->feedback_focus))
                                    <p class="rr-section-label mb-2">Skills</p>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @foreach ($selected->feedback_focus as $i => $focus)
                                            <span class="rr-tag rr-tag-{{ $i % 3 }}">{{ $focus }}</span>
                                        @endforeach
                                    </div>
                                @endif


                                <p class="rr-section-label mb-2">Experience</p>

                                <p class="small fw-semibold mb-0">{{ $selected->review_type }}</p>

                                <p class="small text-muted mb-0">
                                    {{ $selected->preferred_completion_time ?? '—' }}
                                    &middot;
                                    {{ ucfirst(str_replace('_', ' ', $selected->status)) }}
                                </p>

                            </div>

                        </div>


                        {{-- PDF PREVIEW --}}
                        @if ($resumeUrl && str_ends_with(strtolower($selected->resume_path ?? ''), '.pdf'))
                            <div class="rr-pdf-preview border-top">
                                <iframe src="{{ $resumeUrl }}" title="Resume preview" loading="lazy"></iframe>
                            </div>
                        @endif

                    </div>


                    {{-- ===================== FEEDBACK FORM ===================== --}}
                    <div class="card rr-card border-0">

                        <div class="card-body p-4">

                            {{-- Shown once the review has been submitted --}}
                            @if ($selected->status === 'completed')

                                <div class="rr-confirm-banner rr-confirm-approved mb-4">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <div>
                                        <strong>Review submitted.</strong>
                                        <p class="mb-0 mt-1">
                                            This review is visible to the student. You can update it and submit again.
                                        </p>
                                    </div>
                                </div>

                            @endif


                            <h2 class="h6 fw-semibold mb-4">Your Review &amp; Feedback</h2>


                            <form method="POST" action="{{ route('mentor.resume-reviews.submit', $selected) }}">

                                @csrf

                                <input type="hidden" name="tab" value="{{ $tab }}">
                                <input type="hidden" name="q" value="{{ $search }}">


                                {{-- Ratings --}}
                                <div class="rr-ratings-grid mb-4">

                                    @foreach ([
                                        'overall_rating' => 'Overall Rating',
                                        'resume_quality' => 'Resume Quality',
                                        'relevance'      => 'Relevance',
                                        'presentation'   => 'Presentation',
                                    ] as $field => $label)

                                        <div>

                                            <label class="form-label fw-medium d-flex justify-content-between">
                                                {{ $label }}
                                                <span class="text-muted small">
                                                    {{ (int) old($field, $selected->$field) ?: '—' }}/5
                                                </span>
                                            </label>

                                            <div class="star-rating">
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <input type="radio"
                                                           id="{{ $field }}-{{ $i }}"
                                                           name="{{ $field }}"
                                                           value="{{ $i }}"
                                                           {{ (int) old($field, $selected->$field) === $i ? 'checked' : '' }}>
                                                    <label for="{{ $field }}-{{ $i }}">
                                                        <i class="fa-solid fa-star"></i>
                                                    </label>
                                                @endfor
                                            </div>

                                            @error($field)
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                        </div>

                                    @endforeach

                                </div>


                                {{-- Strengths --}}
                                <div class="rr-feedback-box rr-feedback-green mb-3">
                                    <label for="strengths" class="form-label fw-semibold">
                                        <i class="fa-solid fa-circle-check text-success me-1"></i>
                                        Strengths (What's Good)
                                    </label>
                                    <textarea id="strengths"
                                              name="strengths"
                                              rows="2"
                                              class="form-control border-0 bg-transparent p-0"
                                              placeholder="Well structured resume with clear sections, good use of metrics in projects, relevant skills highlighted.">{{ old('strengths', $selected->strengths) }}</textarea>
                                    @error('strengths')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>


                                {{-- Areas to Improve --}}
                                <div class="rr-feedback-box rr-feedback-red mb-3">
                                    <label for="areas_to_improve" class="form-label fw-semibold">
                                        <i class="fa-solid fa-triangle-exclamation text-danger me-1"></i>
                                        Areas to Improve
                                    </label>
                                    <textarea id="areas_to_improve"
                                              name="areas_to_improve"
                                              rows="2"
                                              class="form-control border-0 bg-transparent p-0"
                                              placeholder="Add more quantified achievements, improve project descriptions, include certifications and awards.">{{ old('areas_to_improve', $selected->areas_to_improve) }}</textarea>
                                    @error('areas_to_improve')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>


                                {{-- Additional Comments --}}
                                <div class="rr-feedback-box rr-feedback-blue mb-4">
                                    <label for="additional_comments" class="form-label fw-semibold">
                                        Additional Comments (Optional)
                                    </label>
                                    <textarea id="additional_comments"
                                              name="additional_comments"
                                              rows="2"
                                              class="form-control border-0 bg-transparent p-0"
                                              placeholder="Sum up the overall resume with an overview and general advice.">{{ old('additional_comments', $selected->additional_comments) }}</textarea>
                                </div>


                                <div class="d-flex gap-2 flex-wrap">

                                    <button type="submit"
                                            class="btn btn-primary rounded-pill flex-fill"
                                            onclick="return confirm('Submit this review? The student will be able to see it immediately.');">
                                        <i class="fa-solid fa-paper-plane me-1"></i>
                                        {{ $selected->status === 'completed' ? 'Update Review' : 'Submit Review' }}
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                @else

                    <div class="card rr-card border-0">
                        <div class="card-body text-center py-5">
                            <i class="fa-solid fa-file-circle-question fa-3x text-muted mb-3"></i>
                            <h2 class="h6 fw-semibold">Select a student to review</h2>
                            <p class="text-muted mb-0">
                                Pick a request from "Review Requests" on the left to open their resume here.
                            </p>
                        </div>
                    </div>

                @endif

            </div>

        </div>

    </div>
</div>


<style>
/* ===================== RESUME REVIEWS - FULL PAGE UI ===================== */
:root {
    --rr-primary: #3376F2; --rr-primary-dark: #245FD0; --rr-purple: #7257E8;
    --rr-green: #22B573; --rr-orange: #F5A623; --rr-red: #EF5350;
    --rr-bg: #F7F9FD; --rr-white: #FFFFFF;
    --rr-text: #17213A; --rr-text-dark: #1F2937; --rr-muted: #7B879A; --rr-light-muted: #9CA3AF;
    --rr-border: #E8EDF5; --rr-radius: 13px; --rr-shadow: 0 4px 15px rgba(35, 61, 105, .035);
}

/* PAGE */
.rr-page { width: 100%; min-height: 100vh; background: var(--rr-bg); color: var(--rr-text); font-family: inherit; padding: 0 28px 40px; font-size: 15px; }
.rr-page .container-fluid { width: 100%; max-width: 1700px; margin: 0 auto; padding-left: 0 !important; padding-right: 0 !important; }

/* ALERT */
.rr-alert { display: flex; align-items: center; gap: 10px; padding: 13px 17px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; font-weight: 600; color: #16764C; background: #EAF9F1; border: 1px solid #CBEEDC; }

/* MAIN GRID */
.rr-row { display: grid; grid-template-columns: 340px minmax(0, 1fr); gap: 20px; width: 100%; align-items: start; }
.rr-col-left, .rr-col-resume { width: 100%; min-width: 0; }

/* Hero - light blue/white banner with search + top reads panel */
.rr-hero {
    position: relative;
    overflow: hidden;
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(0, .7fr);
    gap: 36px;
    align-items: center;
    padding: 44px 46px;
    margin-bottom: 20px;
    border-radius: 22px;
    color: var(--rr-text);
    border: 1px solid #DCE6F7;
    background: #FFFFFF;
    box-shadow: 0 8px 26px rgba(51, 118, 242, .08);
}

/* Single light blue blob */
.rr-hero::after {
    content: "";
    position: absolute;
    width: 400px;
    height: 400px;
    right: -120px;
    top: -170px;
    border-radius: 50%;
    background: rgba(143, 180, 255, .3);
    pointer-events: none;
}

.rr-hero-content,
.rr-hero-panel {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.rr-breadcrumb {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 16px;
    color: var(--rr-primary);
    font-size: 13px;
    font-weight: 700;
}

.rr-breadcrumb span {
    color: #9BA5B5;
}

.rr-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 13px;
    margin-bottom: 14px;
    border-radius: 999px;
    background: #fff;
    border: 1px solid #D6E3FB;
    color: var(--rr-primary);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.rr-hero-title {
    margin: 0;
    font-size: 44px;
    line-height: 1.12;
    font-weight: 800;
    letter-spacing: -1px;
    color: #17213A;
}

.rr-hero-title .blue {
    background: linear-gradient(90deg, #3376F2, #7257E8);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    color: transparent;
}

.rr-hero-description {
    max-width: 560px;
    margin: 14px 0 22px;
    color: #6B7689;
    font-size: 15px;
    line-height: 1.7;
}

/* Hero stats */
.rr-hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.rr-mini-stat {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 150px;
    padding: 11px 15px;
    border-radius: 12px;
    background: #fff;
    border: 1px solid #E3EAF6;
    box-shadow: 0 5px 14px rgba(35, 61, 105, .05);
}

.rr-mini-icon {
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #EEF4FF;
    color: var(--rr-primary);
    font-size: 14px;
}

.rr-mini-stat.orange .rr-mini-icon {
    background: #FFF6E7;
    color: var(--rr-orange);
}

.rr-mini-stat.green .rr-mini-icon {
    background: #EAF9F2;
    color: var(--rr-green);
}

.rr-mini-value {
    margin: 0;
    font-size: 21px;
    line-height: 1;
    font-weight: 800;
    color: #25304A;
}

.rr-mini-label {
    margin: 4px 0 0;
    font-size: 12px;
    color: #8993A4;
}

/* Hero right panel: top reads */
.rr-hero-panel {
    padding: 18px;
    border-radius: 16px;
    background: rgba(255,255,255,.85);
    border: 1px solid #DCE6F7;
    box-shadow: 0 10px 26px rgba(51, 118, 242, .12);
}

.rr-hero-panel-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 14px;
    font-weight: 700;
    color: #1F2937;
}

.rr-hero-panel-head i {
    color: var(--rr-orange);
    margin-right: 7px;
}

.rr-hero-panel-head small {
    font-size: 11px;
    font-weight: 600;
    color: #8993A4;
}

.rr-hero-top-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    margin-top: 8px;
    border-radius: 11px;
    background: #F5F8FF;
    text-decoration: none;
    transition: background .15s ease, transform .15s ease;
}

.rr-hero-top-item:hover {
    background: #E8F0FF;
    transform: translateX(3px);
}

.rr-hero-rank {
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: linear-gradient(145deg, #5C8DFF, #7A5CF0);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
}

.rr-hero-top-text {
    min-width: 0;
}

.rr-hero-top-text p {
    margin: 0;
    font-size: 13px;
    font-weight: 700;
    color: #1F2937;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.rr-hero-top-text small {
    display: block;
    margin-top: 2px;
    font-size: 11.5px;
    color: #8993A4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.rr-hero-panel-empty {
    margin: 0;
    padding: 10px 0;
    font-size: 12.5px;
    color: #8993A4;
}

/* Hero button + actions */
.rr-hero-actions { margin-bottom: 22px; }
.rr-hero-btn { display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 12px 24px; background: var(--rr-primary); color: #fff; border-radius: 8px; font-size: 14px; font-weight: 700; text-decoration: none; box-shadow: 0 6px 14px rgba(51, 118, 242, .25); transition: all .2s ease; }
.rr-hero-btn:hover { background: var(--rr-primary-dark); color: #fff; transform: translateY(-1px); }

/* TABS */
.rr-tabbar { width: 100%; display: flex; align-items: center; gap: 30px; border-bottom: 1px solid #DDE2EA; margin-bottom: 14px; padding: 0 2px; }
.rr-tab { display: inline-flex; align-items: center; gap: 10px; padding: 12px 2px 11px; color: #667085; font-size: 15px; font-weight: 600; text-decoration: none; border-bottom: 2px solid transparent; white-space: nowrap; }
.rr-tab:hover { color: var(--rr-primary); }
.rr-tab-active { color: var(--rr-primary); font-weight: 700; border-bottom-color: var(--rr-primary); }
.rr-pill { display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 23px; padding: 0 8px; border-radius: 999px; font-size: 12px; font-weight: 700; }
.rr-badge-blue { background: #EEF4FF; color: var(--rr-primary); }
.rr-badge-orange { background: #FFF6E7; color: var(--rr-orange); }
.rr-badge-green { background: #EAF9F2; color: var(--rr-green); }
.rr-badge-purple { background: #F3EFFF; color: var(--rr-purple); }
.rr-badge-red { background: #FFF0F2; color: var(--rr-red); }

/* STATUS BANNER */
.rr-confirm-banner { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border-radius: 10px; font-size: 13px; line-height: 1.5; }
.rr-confirm-banner i { font-size: 16px; margin-top: 2px; flex-shrink: 0; }
.rr-confirm-banner strong { display: block; font-size: 13.5px; }
.rr-confirm-banner p { color: inherit; opacity: .9; font-size: 12.5px; }
.rr-confirm-rejected { background: #FFF0F2; color: #B4233E; border: 1px solid #FFD4DB; }
.rr-confirm-pending { background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; }
.rr-confirm-approved { background: #EAF9F1; color: #16764C; border: 1px solid #CBEEDC; }

/* CARDS */
.rr-card { background: #fff; border: 1px solid var(--rr-border) !important; border-radius: var(--rr-radius); box-shadow: var(--rr-shadow); overflow: hidden; }

/* LEFT COLUMN */
.rr-col-left > .card:not(:last-child) { margin-bottom: 18px !important; }
.rr-col-left .card-header { padding: 18px 16px !important; }
.rr-col-left .card-header h2 { font-size: 17px !important; color: #1F2937; font-weight: 700 !important; }
.rr-search { width: 100%; border: 1px solid #E2E6ED; border-radius: 8px; overflow: hidden; }
.rr-search .input-group-text { border: 0 !important; background: #fff !important; padding-left: 10px; padding-right: 6px; }
.rr-search .form-control { border: 0 !important; box-shadow: none !important; height: 42px; font-size: 14px; color: #374151; }
.rr-search .form-control::placeholder { color: #9CA3AF; font-size: 13px; }
.rr-scroll { max-height: 440px; overflow-y: auto; scrollbar-width: thin; }
.rr-scroll::-webkit-scrollbar { width: 5px; }
.rr-scroll::-webkit-scrollbar-thumb { background: #D5DAE3; border-radius: 20px; }
.rr-col-left .list-group-item { padding: 15px 14px !important; border-bottom: 1px solid #F0F2F5 !important; transition: all .15s ease; background: #fff; }
.rr-col-left .list-group-item:hover { background: #F8FAFF; }
.rr-item-active { background: #EEF4FF !important; border-left: 3px solid var(--rr-primary) !important; }
.rr-col-left .fw-semibold { font-size: 15px; color: #1F2937; }
.rr-col-left .small { font-size: 13px; }
.rr-time { background: #FFF6E7; color: #C47A00; font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 999px; white-space: nowrap; flex-shrink: 0; }
.rr-tag { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 5px; font-size: 11px; font-weight: 600; white-space: nowrap; }
.rr-tag-0 { background: #EEF4FF; color: var(--rr-primary); }
.rr-tag-1 { background: #EAF9F2; color: var(--rr-green); }
.rr-tag-2 { background: #F3EFFF; color: var(--rr-purple); }

/* ===== FIX: keep review request title (student name) on a single line ===== */
.min-w-0 { min-width: 0; }

.rr-review-item .flex-grow-1 { min-width: 0; }

.rr-review-item .rr-item-head {
    flex-wrap: nowrap;
    gap: 8px;
}

.rr-review-item .rr-item-name,
.rr-review-item .rr-item-sub {
    display: block;
    min-width: 0;
    max-width: 100%;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.rr-review-item .rr-item-name { flex: 1 1 auto; }

/* ===================== REVIEW REQUESTS CARD – CLEAN UI ===================== */

/* Header: title + count on one row, full-width search below */
.rr-col-left .card-header.rr-list-head {
    display: block;
    padding: 18px 18px 16px !important;
    background: #fff;
    border: 0 !important;
    border-bottom: 1px solid var(--rr-border) !important;
}

.rr-list-title-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
}

.rr-col-left .card-header .rr-list-title {
    margin: 0 !important;
    font-size: 17px !important;
    font-weight: 700 !important;
    color: #1F2937;
    white-space: nowrap;
    letter-spacing: -.1px;
}

.rr-list-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 26px;
    padding: 0 10px;
    border-radius: 999px;
    background: #EEF4FF;
    color: var(--rr-primary);
    font-size: 12px;
    font-weight: 700;
}

.rr-list-head form { margin: 0; }

/* Search: one unified field */
.rr-col-left .rr-search {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    width: 100%;
    background: #F7F9FC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    overflow: hidden;
    transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
}

.rr-col-left .rr-search:focus-within {
    background: #fff;
    border-color: var(--rr-primary);
    box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
}

.rr-col-left .rr-search .input-group-text,
.rr-col-left .rr-search .form-control {
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
}

.rr-col-left .rr-search .input-group-text { padding: 0 6px 0 13px; }
.rr-col-left .rr-search .input-group-text i { color: #94A3B8 !important; font-size: 13px; }

.rr-col-left .rr-search .form-control {
    flex: 1 1 auto;
    min-width: 0;
    height: 44px;
    padding-left: 4px !important;
    font-size: 14px;
    color: #1F2937;
    text-overflow: ellipsis;
}

.rr-col-left .rr-search .form-control::placeholder { color: #94A3B8; font-size: 13.5px; }

/* List rows */
.rr-col-left .rr-review-item {
    padding: 14px 18px !important;
    border-left: 3px solid transparent !important;
    border-bottom: 1px solid #F0F2F5 !important;
    background: #fff;
    transition: background .15s ease, border-color .15s ease;
}

.rr-col-left .rr-review-item:last-child { border-bottom: 0 !important; }
.rr-col-left .rr-review-item:hover { background: #F8FAFF; }

.rr-col-left .rr-review-item.rr-item-active {
    background: #EEF4FF !important;
    border-left-color: var(--rr-primary) !important;
}

.rr-review-item img {
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 0 0 1px #E5E9F2;
}

.rr-review-item .rr-item-name { font-size: 14.5px !important; color: #1F2937; }
.rr-review-item .rr-item-sub { font-size: 12.5px !important; margin-bottom: 8px !important; }

/* Load more button */
#loadMoreContainer {
    padding: 12px !important;
    border-top: 1px solid #F0F2F5;
    background: #fff;
}

#loadMoreBtn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 18px;
    border-radius: 999px;
    background: #F3F6FC;
    color: var(--rr-primary) !important;
    font-size: 12.5px !important;
    font-weight: 600;
    transition: background .15s ease;
}

#loadMoreBtn:hover { background: #E6EEFF; }

/* ===================== STICKY LEFT SIDEBAR (no blank space while scrolling) ===================== */
@media (min-width: 992px) {
    .rr-col-left {
        position: sticky;
        top: 16px;
        align-self: start;
        max-height: calc(100vh - 32px);
        overflow-y: auto;
        overflow-x: hidden;
        padding: 2px 3px 6px 2px;
        scrollbar-width: thin;
    }

    .rr-col-left::-webkit-scrollbar { width: 5px; }
    .rr-col-left::-webkit-scrollbar-thumb { background: #D5DAE3; border-radius: 20px; }

    /* the list scrolls together with the sidebar, so no double scrollbar */
    .rr-col-left .rr-scroll { max-height: none; overflow: visible; }
}

/* ===================== FEEDBACK BOXES – EASY TO WRITE IN ===================== */
.rr-feedback-box {
    padding: 16px 18px;
    border-radius: 12px;
    cursor: text;
    transition: border-color .15s ease, box-shadow .15s ease;
}

.rr-feedback-green:focus-within { border-color: #22B573; box-shadow: 0 0 0 3px rgba(34, 181, 115, .15); }
.rr-feedback-red:focus-within   { border-color: #EF5350; box-shadow: 0 0 0 3px rgba(239, 83, 80, .15); }
.rr-feedback-blue:focus-within  { border-color: var(--rr-primary); box-shadow: 0 0 0 3px rgba(51, 118, 242, .15); }

.rr-feedback-box label.form-label {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
    font-size: 14px;
    cursor: pointer;
}

/* Real, visible writing area (white, bordered, taller) */
.rr-feedback-box textarea.form-control {
    display: block;
    width: 100%;
    min-height: 120px;
    padding: 12px 14px !important;
    background: #fff !important;
    border: 1px solid #D9E0EC !important;
    border-radius: 10px;
    font-size: 14px;
    line-height: 1.6;
    color: #1F2937;
    resize: vertical;
    box-shadow: none;
    overflow-y: auto;
}

.rr-feedback-box textarea.form-control:focus {
    border-color: var(--rr-primary) !important;
    outline: 0;
}

.rr-feedback-box textarea.form-control::placeholder {
    color: #A3ADBD;
    font-size: 13px;
}

.rr-fb-meta {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 7px;
    font-size: 11.5px;
    color: #8993A4;
}

@media (max-width: 767px) {
    .rr-feedback-box { padding: 12px 12px; }
    .rr-feedback-box textarea.form-control { min-height: 100px; padding: 10px 12px !important; }
    .rr-fb-meta { font-size: 10.5px; }
}

@media (max-width: 767px) {
    .rr-col-left .card-header.rr-list-head { padding: 14px 14px 12px !important; }
    .rr-list-title-row { margin-bottom: 10px; }
    .rr-col-left .card-header .rr-list-title { font-size: 15px !important; }
    .rr-col-left .rr-review-item { padding: 12px 12px !important; }
    .rr-review-item .rr-item-name { font-size: 13.5px !important; }
    .rr-review-item .rr-item-sub { font-size: 11.5px !important; }
}

/* STUDENT DETAILS */
.rr-side-card { width: 100%; position: relative; overflow: hidden; }
.rr-side-card-accent { height: 3px; width: 100%; background: var(--rr-primary); }
.rr-side-card .card-body { padding: 18px !important; }
.rr-side-label { display: flex; align-items: center; gap: 8px; color: #374151; font-size: 13px; font-weight: 700; margin-bottom: 15px !important; }
.rr-side-label i { color: var(--rr-primary); }
.rr-side-avatar { width: 48px !important; height: 48px !important; border: 2px solid #EEF2FF; }
.rr-side-card h3 { font-size: 14px !important; color: #1F2937; font-weight: 700; }
.rr-side-card .small { font-size: 12px; }
.rr-side-list { margin-bottom: 15px !important; }
.rr-side-list li { display: flex; align-items: center; gap: 10px; color: #667085; font-size: 12px; line-height: 1.5; margin-bottom: 10px !important; }
.rr-side-list i { width: 16px; text-align: center; color: #7B8798; font-size: 11px; flex-shrink: 0; }
.rr-side-skills { font-size: 11px; color: #374151; word-break: break-all; }
.rr-side-link { display: inline-flex; align-items: center; gap: 7px; color: var(--rr-primary); font-size: 12px; font-weight: 700; text-decoration: none; }
.rr-side-link:hover { color: var(--rr-primary-dark); }
.rr-side-link-sm { font-size: 11px; }

/* HISTORY */
.rr-history-item { padding: 14px 16px !important; border-bottom: 1px solid #F0F2F5 !important; transition: background .15s ease; }
.rr-history-item:hover { background: #FAFBFF; }
.rr-history-item .rr-pill { font-size: 10px; min-width: auto; height: 22px; padding: 0 9px; }
.rr-history-item .small { font-size: 11px; line-height: 1.5; }
.rr-history-item .fa-star { font-size: 11px !important; }
.rr-history-item p { margin-bottom: 7px !important; }

/* RESUME SECTION */
.rr-col-resume > .d-flex { min-height: 38px; margin-bottom: 8px !important; }
.rr-col-resume > .d-flex h2 { font-size: 17px !important; font-weight: 700 !important; color: #1F2937; }
.rr-col-resume > .d-flex .btn { font-size: 13px; padding: 9px 16px; border-radius: 7px !important; }

/* PROFILE */
.rr-profile-row { display: grid; grid-template-columns: 185px minmax(0, 1fr); width: 100%; }
.rr-profile-panel { width: 100%; max-width: none !important; min-height: 190px; background: linear-gradient(145deg, #1E293B, #111827); display: flex; flex-direction: column; justify-content: center; padding: 25px !important; }
.rr-profile-panel img { width: 72px; height: 72px; object-fit: cover; border: none; margin-bottom: 12px !important; }
.rr-profile-panel p { font-size: 16px; color: #fff; font-weight: 700; margin-bottom: 7px !important; }
.rr-profile-panel ul { margin-top: 10px !important; }
.rr-profile-panel li { font-size: 12px; color: rgba(255,255,255,.65); line-height: 1.5; margin-bottom: 7px !important; }
.rr-profile-panel li i { width: 14px; }
.rr-role-badge { width: fit-content; background: rgba(255,255,255,.12); color: #DDE5FF; font-size: 11px; padding: 5px 10px; border-radius: 5px; margin-bottom: 4px !important; }
.rr-profile-row > div:last-child { min-width: 0; padding: 24px !important; }
.rr-section-label { font-size: 11px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #8B95A5; margin-bottom: 8px !important; }
.rr-profile-row > div:last-child p { font-size: 13px; line-height: 1.55; color: #6B7280; }
.rr-profile-row > div:last-child .fw-semibold { font-size: 14px; color: #374151; }

/* PDF PREVIEW */
.rr-pdf-preview { width: 100%; height: 700px; overflow: hidden; background: #F5F7FA; }
.rr-pdf-preview iframe { display: block; width: 100%; height: 100%; min-height: 700px; border: 0; background: #fff; }

/* FEEDBACK */
.rr-col-resume .card-body { padding: 22px !important; }
.rr-col-resume .card-body > h2 { font-size: 17px !important; font-weight: 700 !important; color: #1F2937; }
.rr-ratings-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; margin-bottom: 22px !important; }
.rr-ratings-grid label { font-size: 13px; color: #374151; }
.rr-ratings-grid label span { font-size: 12px; }
.star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 3px; margin-top: 5px; }
.star-rating input { display: none; }
.star-rating label { font-size: 20px; color: #D9DEE8; cursor: pointer; transition: color .15s ease; }
.star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label { color: var(--rr-orange); }
.rr-feedback-box { border-radius: 9px; padding: 13px 15px; border: 1px solid transparent; }
.rr-feedback-green { background: #EAF9F2; border-color: #CBEEDC; }
.rr-feedback-red { background: #FFF0F2; border-color: #FFD4DB; }
.rr-feedback-blue { background: #EEF4FF; border-color: #D8E3F8; }
.rr-feedback-box label { font-size: 13px; margin-bottom: 10px; }
.rr-feedback-box textarea { font-size: 13px; line-height: 1.5; min-height: 60px; resize: vertical; }
.rr-feedback-box textarea::placeholder { color: #9CA3AF; font-size: 12px; }
.rr-col-resume .btn-primary { background: var(--rr-primary); border-color: var(--rr-primary); font-size: 13px; font-weight: 600; }
.rr-col-resume .btn-primary:disabled { opacity: .7; cursor: not-allowed; }
.rr-col-resume .btn-outline-primary { color: var(--rr-primary); border-color: var(--rr-primary); }

/* PAGINATION */
.rr-col-left .pagination { justify-content: center; margin: 10px 0; }
.rr-col-left .pagination .page-link { font-size: 13px; border-radius: 6px; margin: 0 2px; color: var(--rr-primary); }
.rr-col-left .pagination .active .page-link { background: var(--rr-primary); border-color: var(--rr-primary); color: #fff; }

/* EMPTY STATE */
.rr-col-left .text-center.py-5 { padding: 55px 15px !important; color: #6B7280; font-size: 15px; }
#loadMoreBtn { font-size: 13px; }

/* LARGE DESKTOP */
@media (min-width: 1500px) {
    .rr-row { grid-template-columns: 380px minmax(0, 1fr); gap: 24px; }
    .rr-hero-title { font-size: 48px; }
}

/* TABLET / SMALL LAPTOP */
@media (max-width: 1200px) {
    .rr-page { padding-left: 20px; padding-right: 20px; }
    .rr-row { grid-template-columns: 300px minmax(0, 1fr); gap: 16px; }
    .rr-hero { padding: 36px 34px; gap: 26px; }
    .rr-hero-title { font-size: 36px; }
    .rr-profile-row { grid-template-columns: 160px minmax(0, 1fr); }
    .rr-scroll { max-height: 380px; }
    .rr-pdf-preview { height: 600px; }
    .rr-pdf-preview iframe { min-height: 600px; }
}

/* 991 */
@media (max-width: 991px) {
    .rr-row { grid-template-columns: 1fr; }
    .rr-col-left { order: 1; }
    .rr-col-resume { order: 2; }
    .rr-hero { grid-template-columns: 1fr; padding: 30px 26px; }
    .rr-hero-description { max-width: 100%; }
    .rr-scroll { max-height: 380px; }
    .rr-pdf-preview { height: 550px; }
    .rr-pdf-preview iframe { min-height: 550px; }
}

/* MOBILE */
@media (max-width: 767px) {
    .rr-page { font-size: 14px; padding-left: 12px; padding-right: 12px; }
    .rr-hero { padding: 24px 18px; border-radius: 18px; }
    .rr-hero-title { font-size: 28px; }
    .rr-hero-description { font-size: 13px; }
    .rr-hero-stats { flex-direction: column; width: 100%; }
    .rr-mini-stat { min-width: 100%; }
    .rr-hero-panel { display: none; }
    .rr-tabbar { gap: 18px; overflow-x: auto; scrollbar-width: none; }
    .rr-tabbar::-webkit-scrollbar { display: none; }
    .rr-tab { font-size: 13px; gap: 7px; }
    .rr-pill { font-size: 11px; min-width: 22px; height: 21px; padding: 0 7px; }
    .rr-col-left .fw-semibold { font-size: 14px; }
    .rr-col-left .small { font-size: 12px; }
    .rr-profile-panel p { font-size: 15px; }
    .rr-col-resume > .d-flex h2 { font-size: 16px !important; }
    .rr-col-resume > .d-flex .btn { font-size: 12px; padding: 8px 14px; }
    .rr-profile-row { grid-template-columns: 1fr; }
    .rr-profile-panel { min-height: auto; padding: 22px !important; }
    .rr-ratings-grid { grid-template-columns: 1fr; gap: 14px; }
    .rr-scroll { max-height: 340px; }
    .rr-feedback-box textarea { font-size: 12px; min-height: 55px; }
    .rr-ratings-grid label { font-size: 12px; }
    .star-rating label { font-size: 18px; }
    .rr-pdf-preview { height: 500px; }
    .rr-pdf-preview iframe { min-height: 500px; }
}

/* VERY SMALL MOBILE */
@media (max-width: 480px) {
    .rr-page { font-size: 13px; }
    .rr-hero-title { font-size: 22px; }
    .rr-hero-description { font-size: 12px; }
    .rr-hero-btn { width: 100%; }
    .rr-tab { font-size: 12px; gap: 6px; padding: 10px 2px 9px; }
    .rr-pill { font-size: 10px; min-width: 20px; height: 19px; padding: 0 6px; }
    .rr-col-left .fw-semibold { font-size: 13px; }
    .rr-col-left .small { font-size: 11px; }
    .rr-col-resume > .d-flex { align-items: flex-start !important; flex-direction: column; }
    .rr-col-resume > .d-flex > div { width: 100%; }
    .rr-col-resume > .d-flex .btn { font-size: 11px; padding: 7px 12px; }
    .rr-profile-panel p { font-size: 14px; }
    .rr-profile-row > div:last-child { padding: 18px !important; }
    .rr-scroll { max-height: 280px; }
    .rr-feedback-box textarea { font-size: 12px; min-height: 50px; }
    .rr-feedback-box label { font-size: 12px; }
    .star-rating label { font-size: 16px; }
    .rr-col-resume .btn-primary { font-size: 12px; }
    .rr-side-label { font-size: 12px; }
    .rr-side-card h3 { font-size: 13px !important; }
    .rr-side-list li { font-size: 11px; }
    .rr-col-left .card-header h2 { font-size: 16px !important; }
    .rr-pdf-preview { height: 450px; }
    .rr-pdf-preview iframe { min-height: 450px; }
}

/* =========================================================
   MOBILE + TABLET RESPONSIVE ENHANCEMENTS
   ========================================================= */

html {
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

body {
    overflow-x: hidden;
}

.rr-page,
.rr-page * {
    box-sizing: border-box;
}

.rr-page {
    /* "clip" (not "hidden") so position: sticky keeps working inside the page */
    overflow-x: clip;
}

.rr-hero,
.rr-row,
.rr-card,
.rr-profile-row,
.rr-feedback-box,
.rr-confirm-banner,
.rr-hero-panel,
.rr-tabbar {
    min-width: 0;
}

.rr-review-item,
.rr-hero-top-item {
    max-width: 100%;
}

.rr-review-item .text-truncate,
.rr-review-item p,
.rr-side-card p,
.rr-side-card li,
.rr-profile-panel li {
    min-width: 0;
}

.rr-pdf-preview {
    position: relative;
    max-width: 100%;
}

.rr-pdf-preview iframe {
    max-width: 100%;
}

/* Tablet */
@media (max-width: 991px) {
    .rr-page {
        padding: 0 16px 30px;
    }

    .rr-hero {
        grid-template-columns: 1fr;
        gap: 22px;
        padding: 30px 26px;
    }

    .rr-hero-panel {
        display: block;
        width: 100%;
    }

    .rr-hero-title {
        font-size: 36px;
    }

    .rr-hero-description {
        max-width: 760px;
    }

    .rr-row {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .rr-col-left,
    .rr-col-resume {
        width: 100%;
    }

    .rr-col-left {
        order: 1;
    }

    .rr-col-resume {
        order: 2;
    }

    .rr-profile-row {
        grid-template-columns: 210px minmax(0, 1fr);
    }

    .rr-ratings-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .rr-pdf-preview {
        height: 620px;
    }

    .rr-pdf-preview iframe {
        min-height: 620px;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .rr-page {
        width: 100%;
        padding: 0 10px 24px;
        font-size: 14px;
    }

    .rr-page .container-fluid {
        padding: 0 !important;
    }

    .rr-alert {
        align-items: flex-start;
        padding: 11px 12px;
        margin-bottom: 12px;
        font-size: 12px;
        line-height: 1.45;
    }

    /* Hero */
    .rr-hero {
        display: flex;
        flex-direction: column;
        gap: 18px;
        padding: 22px 16px;
        margin-bottom: 14px;
        border-radius: 16px;
    }

    .rr-hero::after {
        width: 220px;
        height: 220px;
        right: -100px;
        top: -100px;
    }

    .rr-hero-content,
    .rr-hero-panel {
        width: 100%;
    }

    .rr-breadcrumb {
        font-size: 11px;
        margin-bottom: 10px;
    }

    .rr-hero-eyebrow {
        font-size: 10px;
        padding: 5px 9px;
        margin-bottom: 10px;
    }

    .rr-hero-title {
        font-size: clamp(23px, 7vw, 30px);
        line-height: 1.2;
        letter-spacing: -.4px;
    }

    .rr-hero-description {
        font-size: 12.5px;
        line-height: 1.6;
        margin: 10px 0 16px;
    }

    .rr-hero-actions {
        width: 100%;
        margin-bottom: 15px;
    }

    .rr-hero-btn {
        width: 100%;
        min-height: 42px;
        padding: 10px 15px;
        font-size: 12px;
    }

    .rr-hero-stats {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        width: 100%;
    }

    .rr-mini-stat {
        width: 100%;
        min-width: 0;
        padding: 9px 11px;
        border-radius: 10px;
    }

    .rr-mini-icon {
        width: 32px;
        height: 32px;
        font-size: 12px;
    }

    .rr-mini-value {
        font-size: 18px;
    }

    .rr-mini-label {
        font-size: 10px;
        margin-top: 3px;
    }

    /* Latest requests panel stays visible and stacks */
    .rr-hero-panel {
        padding: 12px;
        border-radius: 12px;
    }

    .rr-hero-panel-head {
        font-size: 12px;
        margin-bottom: 8px;
    }

    .rr-hero-panel-head small {
        font-size: 9px;
    }

    .rr-hero-top-item {
        gap: 8px;
        padding: 9px 8px;
        margin-top: 6px;
        border-radius: 9px;
    }

    .rr-hero-rank {
        width: 25px;
        height: 25px;
        font-size: 11px;
        border-radius: 7px;
    }

    .rr-hero-top-text p {
        font-size: 11px;
    }

    .rr-hero-top-text small {
        font-size: 9.5px;
    }

    /* Tabs */
    .rr-tabbar {
        width: calc(100% + 2px);
        margin-left: -1px;
        gap: 14px;
        overflow-x: auto;
        overflow-y: hidden;
        padding: 0 2px;
        margin-bottom: 12px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .rr-tabbar::-webkit-scrollbar {
        display: none;
    }

    .rr-tab {
        flex: 0 0 auto;
        font-size: 12px;
        gap: 5px;
        padding: 10px 1px 9px;
    }

    .rr-pill {
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        font-size: 10px;
    }

    /* Cards */
    .rr-card {
        width: 100%;
        border-radius: 11px;
    }

    .rr-col-left .card-header {
        padding: 13px 12px !important;
    }

    .rr-col-left .card-header h2 {
        font-size: 15px !important;
        margin-bottom: 10px !important;
    }

    /* Search - 16px is important for iPhone Safari */
    .rr-search {
        width: 100%;
        min-height: 44px;
    }

    .rr-search .input-group-text {
        padding-left: 10px;
        padding-right: 5px;
    }

    .rr-search .form-control,
    .rr-search input[type="text"],
    .rr-search input[type="search"] {
        height: 42px;
        min-height: 42px;
        font-size: 16px !important;
        line-height: 1.2;
        -webkit-appearance: none;
        appearance: none;
        transform: none;
    }

    .rr-search .form-control::placeholder {
        font-size: 13px;
    }

    /* Request list */
    .rr-scroll {
        max-height: none;
        overflow: visible;
    }

    .rr-col-left .list-group-item {
        padding: 12px 11px !important;
    }

    .rr-col-left .list-group-item > .d-flex {
        gap: 9px !important;
    }

    .rr-col-left .list-group-item img {
        width: 34px !important;
        height: 34px !important;
    }

    .rr-col-left .fw-semibold {
        font-size: 13px;
        line-height: 1.35;
    }

    .rr-col-left .small {
        font-size: 11px;
    }

    .rr-time {
        font-size: 9px;
        padding: 3px 6px;
    }

    .rr-tag {
        max-width: 100%;
        padding: 3px 7px;
        font-size: 9px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rr-col-left .rr-pill {
        font-size: 9px;
        height: 19px;
        min-width: auto;
        padding: 0 6px;
    }

    #loadMoreContainer {
        padding: 9px 8px !important;
    }

    #loadMoreBtn {
        font-size: 11px;
    }

    /* Pagination */
    .rr-col-left .card-footer {
        overflow-x: auto;
        padding: 10px 6px !important;
        -webkit-overflow-scrolling: touch;
    }

    .rr-col-left .pagination {
        flex-wrap: nowrap;
        width: max-content;
        margin: 5px auto;
    }

    .rr-col-left .pagination .page-link {
        font-size: 11px;
        padding: 5px 8px;
        margin: 0 1px;
    }

    /* Student details */
    .rr-side-card .card-body {
        padding: 14px !important;
    }

    .rr-side-label {
        font-size: 11px;
        margin-bottom: 11px !important;
    }

    .rr-side-avatar {
        width: 44px !important;
        height: 44px !important;
    }

    .rr-side-card h3 {
        font-size: 13px !important;
    }

    .rr-side-card .small {
        font-size: 10.5px;
    }

    .rr-side-list li {
        align-items: flex-start;
        gap: 7px;
        font-size: 10.5px;
        word-break: break-word;
    }

    .rr-side-list i {
        margin-top: 2px;
    }

    .rr-side-skills {
        word-break: break-word;
    }

    .rr-history-item {
        padding: 11px 12px !important;
    }

    .rr-history-item .small {
        font-size: 10px;
    }

    /* Resume heading/actions */
    .rr-col-resume > .d-flex {
        width: 100%;
        align-items: flex-start !important;
        flex-direction: column;
        gap: 9px !important;
        margin-bottom: 10px !important;
    }

    .rr-col-resume > .d-flex h2 {
        font-size: 15px !important;
    }

    .rr-col-resume > .d-flex > div {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        gap: 7px !important;
    }

    .rr-col-resume > .d-flex .btn {
        flex: 1 1 145px;
        min-height: 38px;
        font-size: 11px;
        padding: 7px 10px;
        white-space: normal;
    }

    /* Profile */
    .rr-profile-row {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    .rr-profile-panel {
        width: 100%;
        min-height: auto;
        padding: 18px !important;
        text-align: center !important;
        align-items: center;
    }

    .rr-profile-panel img {
        width: 64px;
        height: 64px;
        margin-bottom: 9px !important;
    }

    .rr-profile-panel p {
        font-size: 14px;
    }

    .rr-profile-panel li {
        max-width: 100%;
        font-size: 10.5px;
    }

    .rr-role-badge {
        font-size: 9.5px;
        padding: 4px 8px;
    }

    .rr-profile-row > div:last-child {
        width: 100%;
        padding: 16px !important;
    }

    .rr-section-label {
        font-size: 9.5px;
    }

    .rr-profile-row > div:last-child p {
        font-size: 11.5px;
        line-height: 1.55;
        word-break: break-word;
    }

    .rr-profile-row > div:last-child .fw-semibold {
        font-size: 12px;
    }

    /* PDF */
    .rr-pdf-preview {
        width: 100%;
        height: 500px;
        overflow: hidden;
    }

    .rr-pdf-preview iframe {
        width: 100%;
        height: 100%;
        min-height: 500px;
        border: 0;
    }

    /* Status banner */
    .rr-confirm-banner {
        gap: 9px;
        padding: 11px 12px;
        font-size: 11px;
        line-height: 1.45;
    }

    .rr-confirm-banner i {
        font-size: 14px;
    }

    .rr-confirm-banner strong {
        font-size: 11.5px;
    }

    .rr-confirm-banner p {
        font-size: 10.5px;
    }

    /* Feedback form */
    .rr-col-resume .card-body {
        padding: 15px !important;
    }

    .rr-col-resume .card-body > h2 {
        font-size: 15px !important;
        margin-bottom: 15px !important;
    }

    .rr-ratings-grid {
        grid-template-columns: 1fr;
        gap: 13px;
        margin-bottom: 17px !important;
    }

    .rr-ratings-grid label {
        font-size: 11px;
    }

    .rr-ratings-grid label span {
        font-size: 10px;
    }

    .star-rating {
        gap: 2px;
    }

    .star-rating label {
        font-size: 19px;
        padding: 3px;
    }

    .rr-feedback-box {
        padding: 11px 12px;
        margin-bottom: 10px !important;
    }

    .rr-feedback-box label {
        font-size: 11px;
        margin-bottom: 7px;
    }

    .rr-feedback-box textarea,
    .rr-feedback-box textarea:focus {
        width: 100%;
        font-size: 16px !important;
        line-height: 1.45;
        min-height: 70px;
    }

    .rr-col-resume .btn-primary {
        width: 100%;
        min-height: 42px;
        font-size: 12px;
    }

    /* Empty states */
    .rr-col-left .text-center.py-5,
    .rr-col-resume .text-center.py-5 {
        padding: 38px 14px !important;
        font-size: 12px;
    }
}

/* Very small phones */
@media (max-width: 480px) {
    .rr-page {
        padding-left: 8px;
        padding-right: 8px;
    }

    .rr-hero {
        padding: 19px 13px;
        border-radius: 13px;
    }

    .rr-hero-title {
        font-size: 23px;
    }

    .rr-hero-description {
        font-size: 11.5px;
    }

    .rr-hero-panel {
        padding: 10px;
    }

    .rr-tabbar {
        gap: 12px;
    }

    .rr-tab {
        font-size: 11px;
    }

    .rr-col-resume > .d-flex > div {
        display: grid;
        grid-template-columns: 1fr;
    }

    .rr-col-resume > .d-flex .btn {
        width: 100%;
        flex: none;
    }

    .rr-pdf-preview,
    .rr-pdf-preview iframe {
        height: 430px;
        min-height: 430px;
    }

    .rr-profile-panel {
        padding: 15px !important;
    }

    .rr-profile-panel img {
        width: 58px;
        height: 58px;
    }

    .rr-feedback-box textarea,
    .rr-search .form-control,
    .rr-search input[type="text"],
    .rr-search input[type="search"] {
        font-size: 16px !important;
    }
}

/* Extra-small phones */
@media (max-width: 360px) {
    .rr-page {
        padding-left: 6px;
        padding-right: 6px;
    }

    .rr-hero-title {
        font-size: 21px;
    }

    .rr-hero-description {
        font-size: 11px;
    }

    .rr-hero-stats {
        gap: 6px;
    }

    .rr-mini-stat {
        padding: 8px;
    }

    .rr-tab {
        font-size: 10.5px;
    }

    .rr-col-left .list-group-item {
        padding: 10px 8px !important;
    }

    .rr-col-resume .card-body {
        padding: 12px !important;
    }
}

/* iPhone / iOS Safari: prevent automatic form zoom */
@supports (-webkit-touch-callout: none) {
    @media (max-width: 767px) {
        .rr-page input,
        .rr-page select,
        .rr-page textarea {
            font-size: 16px !important;
            line-height: 1.35;
        }

        .rr-page button,
        .rr-page .btn {
            font-size: 12px;
        }

        .rr-search input,
        .rr-search .form-control {
            font-size: 16px !important;
            zoom: 1;
            -webkit-text-size-adjust: 100%;
        }

        .rr-feedback-box textarea {
            font-size: 16px !important;
        }
    }
}

</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       LOAD MORE
       ========================================================= */
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const container = document.getElementById('loadMoreContainer');
    const items = Array.from(document.querySelectorAll('.rr-review-item'));

    function hideInitialItems() {
        items.forEach(function (item, index) {
            if (index >= 3 && !item.classList.contains('rr-item-active')) {
                item.classList.add('d-none', 'rr-hidden-item');
            }
        });
    }

    if (loadMoreBtn) {
        hideInitialItems();

        loadMoreBtn.addEventListener('click', function (e) {
            e.preventDefault();

            const hiddenItems = document.querySelectorAll('.rr-review-item.rr-hidden-item');
            const itemsToShow = Math.min(3, hiddenItems.length);

            for (let i = 0; i < itemsToShow; i++) {
                if (hiddenItems[i]) {
                    hiddenItems[i].classList.remove('d-none', 'rr-hidden-item');
                }
            }

            const remainingHidden = document.querySelectorAll('.rr-review-item.rr-hidden-item');

            if (remainingHidden.length === 0 && container) {
                container.style.display = 'none';
            }
        });
    }

    /* =========================================================
       AUTOMATIC SEARCH FILTER
       - Filters the currently rendered requests immediately.
       - Also submits the GET form after a short pause so the
         Laravel/server-side search remains fully functional.
       ========================================================= */
    const searchInput = document.querySelector('.rr-search input[name="q"]');
    const searchForm = searchInput ? searchInput.closest('form') : null;

    if (searchInput) {
        let searchTimer = null;

        function normalize(value) {
            return String(value || '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, ' ');
        }

        function filterVisibleRequests() {
            const query = normalize(searchInput.value);

            items.forEach(function (item) {
                const searchableText = normalize(item.textContent);
                const matches = !query || searchableText.includes(query);

                item.dataset.searchMatch = matches ? '1' : '0';

                if (!matches) {
                    item.classList.add('d-none');
                } else if (!item.classList.contains('rr-hidden-item')) {
                    item.classList.remove('d-none');
                }
            });

            /* If a search is active, reveal matching items even if
               they were originally hidden by "Load More". */
            if (query) {
                items.forEach(function (item) {
                    if (item.dataset.searchMatch === '1') {
                        item.classList.remove('d-none');
                    }
                });
            }

            const visibleMatches = items.filter(function (item) {
                return item.dataset.searchMatch !== '0';
            });

            let noMatch = document.getElementById('rrNoSearchResults');

            if (query && visibleMatches.length === 0) {
                if (!noMatch) {
                    noMatch = document.createElement('div');
                    noMatch.id = 'rrNoSearchResults';
                    noMatch.className = 'text-center text-muted py-4 px-3';
                    noMatch.style.fontSize = '12px';
                    noMatch.textContent = 'No matching resume requests found.';
                    const list = document.getElementById('reviewList');
                    if (list) list.appendChild(noMatch);
                }
            } else if (noMatch) {
                noMatch.remove();
            }

            /* Hide load-more while searching. */
            if (container) {
                container.style.display = query ? 'none' : '';
            }
        }

        searchInput.addEventListener('input', function () {
            filterVisibleRequests();

            clearTimeout(searchTimer);

            /* Keep the iPhone interaction instant, but let the
               user finish typing before reloading server results. */
            searchTimer = setTimeout(function () {
                if (!searchForm) return;

                const current = normalize(searchInput.value);
                const serverValue = normalize(@json($search));

                if (current === serverValue) return;

                /* Do not reload for an empty query if the current
                   server query is already empty. */
                searchForm.submit();
            }, 550);
        });

        /* Enter still submits immediately. */
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(searchTimer);
                if (searchForm) searchForm.submit();
            }
        });

        /* Apply immediately when the page already has a search value. */
        filterVisibleRequests();
    }

    /* =========================================================
       FEEDBACK BOXES
       - Click anywhere in a box to start typing
       - Auto-grow while typing
       - Live character counter + short hint
       ========================================================= */
    document.querySelectorAll('.rr-feedback-box').forEach(function (box) {
        const textarea = box.querySelector('textarea');
        if (!textarea) return;

        const meta = document.createElement('div');
        meta.className = 'rr-fb-meta';
        meta.innerHTML = '<span>Be specific and constructive.</span><span class="rr-fb-count">0 characters</span>';
        textarea.insertAdjacentElement('afterend', meta);

        const counter = meta.querySelector('.rr-fb-count');

        function refresh() {
            const len = textarea.value.length;
            counter.textContent = len + (len === 1 ? ' character' : ' characters');

            textarea.style.height = 'auto';
            textarea.style.height = Math.max(textarea.scrollHeight + 2, 120) + 'px';
        }

        textarea.addEventListener('input', refresh);
        refresh();

        box.addEventListener('click', function (e) {
            if (e.target === box) textarea.focus();
        });
    });

    /* =========================================================
       KEEP SCROLL POSITION WHEN SWITCHING BETWEEN RESUMES
       - Saves page scroll + sidebar/list scroll when a request
         is clicked, and restores them on the next page load.
       ========================================================= */
    (function keepScrollPosition() {
        const STORE_KEY = 'rrScrollState';
        const leftCol = document.querySelector('.rr-col-left');
        const listEl = document.getElementById('reviewList');

        document.querySelectorAll('.rr-review-item, .rr-hero-top-item').forEach(function (link) {
            link.addEventListener('click', function () {
                try {
                    sessionStorage.setItem(STORE_KEY, JSON.stringify({
                        y: window.scrollY || window.pageYOffset || 0,
                        left: leftCol ? leftCol.scrollTop : 0,
                        list: listEl ? listEl.scrollTop : 0,
                        t: Date.now()
                    }));
                } catch (e) { /* storage unavailable - ignore */ }
            });
        });

        let state = null;

        try {
            const raw = sessionStorage.getItem(STORE_KEY);
            if (raw) {
                sessionStorage.removeItem(STORE_KEY);
                state = JSON.parse(raw);
            }
        } catch (e) { state = null; }

        if (!state || (Date.now() - state.t) > 15000) return;

        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        function restore() {
            window.scrollTo(0, state.y);
            if (leftCol) leftCol.scrollTop = state.left;
            if (listEl) listEl.scrollTop = state.list;
        }

        restore();
        requestAnimationFrame(restore);
        window.addEventListener('load', restore);
    })();

});
</script>

@endsection