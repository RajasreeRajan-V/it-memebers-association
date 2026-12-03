{{-- resources/views/employers/freelancer/bid/bid_approval.blade.php --}}
@extends('layouts.app')

@php
    $bidNo = $bid->bid_number ?? $bid->id;
    $status = in_array($bid->status, ['approved', 'accepted']) ? 'approved' : ($bid->status ?: 'pending');
    $fl = $bid->freelancer;
    $flUser = $fl?->user;

    $desc = trim($bid->project->description ?? '') ?: 'No description provided.';
    $cover = trim($bid->cover_letter ?? '');

    $descLong = mb_strlen($desc) > 150 || substr_count($desc, "\n") >= 2;
    $coverLong = mb_strlen($cover) > 200 || substr_count($cover, "\n") >= 3;

    $skills = collect(
        preg_split('/[,;\n]+/', (string) ($fl?->skills ?? ''))
    )->map(fn($s) => trim($s))->filter();

    $days = $bid->estimated_days;

    $resumeRaw = $fl?->resume_path
        ?? ($fl?->resumePath ?? ($fl?->resume ?? ($fl?->resume_file ?? null)));

    $resumeUrl = null;

    if (!empty($resumeRaw)) {
        if (\Illuminate\Support\Str::startsWith($resumeRaw, ['http://', 'https://'])) {
            $resumeUrl = $resumeRaw;
        } else {
            $clean = ltrim(preg_replace('#^(public/|storage/)#', '', $resumeRaw), '/');

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($clean)) {
                $resumeUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($clean);
            } elseif (file_exists(public_path($resumeRaw))) {
                $resumeUrl = asset($resumeRaw);
            }
        }
    }

    $statusLabel = ucfirst($status);
@endphp

@section('title', 'Bid Approval #' . $bidNo)
@section('page-title', 'Bid Approval')
@section('page-subtitle', '#' . $bidNo)

@section('content')
<div class="ba-page">

    {{-- Back --}}
    <a href="{{ route('employer.freelancer.bids.project', $bid->project->id) }}" class="ba-back">
        <i class="fas fa-arrow-left"></i>
        Back to Project Bids
    </a>

    {{-- Hero --}}
    <section class="ba-hero">
        <div class="ba-hero__content">
            <div class="ba-eyebrow">
                <span class="ba-eyebrow__dot"></span>
                FREELANCER BID MANAGEMENT
            </div>

            <h1>Review Bid Proposal</h1>

            <p>
                Review the freelancer's proposal, check their professional profile,
                and make an informed decision for your project.
            </p>

            <div class="ba-hero__meta">
                <span><i class="fas fa-hashtag"></i> Bid #{{ $bidNo }}</span>
                <span><i class="fas fa-briefcase"></i> {{ $bid->project->title ?? 'Project Bid' }}</span>
                <span><i class="far fa-calendar-alt"></i> {{ optional($bid->created_at)->format('M d, Y') ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="ba-hero__right">
            <div class="ba-hero__icon">
                <i class="fas fa-file-signature"></i>
            </div>

            <span class="ba-hero__status ba-hero__status--{{ $status }}">
                <span></span>{{ $statusLabel }}
            </span>

            <small>Current bid status</small>
        </div>
    </section>

    {{-- Status notice --}}
    @if ($status === 'pending')
        <div class="ba-notice ba-notice--warning">
            <span class="ba-notice__icon"><i class="fas fa-clock"></i></span>
            <div>
                <strong>Awaiting Your Review</strong>
                <p>This proposal is waiting for a decision. Review the details below before proceeding.</p>
            </div>
        </div>
    @elseif ($status === 'approved')
        <div class="ba-notice ba-notice--success">
            <span class="ba-notice__icon"><i class="fas fa-check-circle"></i></span>
            <div>
                <strong>Bid Approved</strong>
                <p>
                    This bid was approved on
                    {{ optional($bid->approved_at ?? $bid->updated_at)->format('M d, Y \a\t H:i') ?? 'the recorded approval date' }}.
                </p>
            </div>
        </div>
    @elseif ($status === 'rejected')
        <div class="ba-notice ba-notice--danger">
            <span class="ba-notice__icon"><i class="fas fa-times-circle"></i></span>
            <div>
                <strong>Bid Rejected</strong>
                <p>This proposal has been rejected and is no longer awaiting a decision.</p>
            </div>
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="ba-stats">
        <div class="ba-stat">
            <span class="ba-stat__icon ba-stat__icon--blue"><i class="fas fa-wallet"></i></span>
            <div class="ba-stat__content">
                <span class="ba-stat__label">Proposed Amount</span>
                <strong>₹{{ number_format((float) $bid->bid_amount, 2) }}</strong>
                <small>Freelancer's quotation</small>
            </div>
        </div>

        <div class="ba-stat">
            <span class="ba-stat__icon ba-stat__icon--purple"><i class="fas fa-hourglass-half"></i></span>
            <div class="ba-stat__content">
                <span class="ba-stat__label">Estimated Duration</span>
                <strong>{{ $days ? $days . (is_numeric($days) ? ' days' : '') : 'Not specified' }}</strong>
                <small>Proposed project timeline</small>
            </div>
        </div>

        <div class="ba-stat">
            <span class="ba-stat__icon ba-stat__icon--green"><i class="fas fa-user-tie"></i></span>
            <div class="ba-stat__content">
                <span class="ba-stat__label">Freelancer</span>
                <strong>{{ $flUser->name ?? 'Unknown Bidder' }}</strong>
                <small>{{ $fl->specialization ?? 'Freelancer' }}</small>
            </div>
        </div>
    </div>

    <div class="ba-grid">

        {{-- Main column --}}
        <main class="ba-main">

            {{-- Bid details --}}
            <section class="ba-panel">
                <header class="ba-panel__head">
                    <div class="ba-heading">
                        <span class="ba-heading__icon ba-heading__icon--blue">
                            <i class="fas fa-file-alt"></i>
                        </span>
                        <div>
                            <h2>Bid Information</h2>
                            <p>Project details and submitted proposal</p>
                        </div>
                    </div>

                    <span class="ba-badge ba-badge--{{ $status }}">{{ $statusLabel }}</span>
                </header>

                <div class="ba-panel__body">
                    <dl class="ba-info">

                        <div class="ba-info__item">
                            <dt>Bid Number</dt>
                            <dd class="ba-highlight">#{{ $bidNo }}</dd>
                        </div>

                        <div class="ba-info__item">
                            <dt>Date Submitted</dt>
                            <dd>
                                <i class="far fa-calendar-alt"></i>
                                {{ optional($bid->created_at)->format('M d, Y \a\t H:i') ?? 'N/A' }}
                            </dd>
                        </div>

                        <div class="ba-info__item ba-info__item--wide">
                            <dt>Project Title</dt>
                            <dd class="ba-project-title">{{ $bid->project->title ?? 'N/A' }}</dd>
                        </div>

                        <div class="ba-info__item">
                            <dt>Project Category</dt>
                            <dd>
                                <span class="ba-chip">
                                    <i class="fas fa-layer-group"></i>
                                    {{ $bid->category ?? 'Uncategorized' }}
                                </span>
                            </dd>
                        </div>

                        <div class="ba-info__item ba-info__item--wide">
                            <dt>Project Description</dt>
                            <dd class="ba-description">
                                <div class="ba-clamp {{ $descLong ? '' : 'ba-expanded' }}" id="descBox">{{ $desc }}</div>

                                @if ($descLong)
                                    <button type="button" class="ba-more" data-expand="descBox">
                                        <span>Show More</span><i class="fas fa-chevron-down"></i>
                                    </button>
                                @endif
                            </dd>
                        </div>

                        <div class="ba-info__item ba-info__item--wide">
                            <dt>Project Posted By</dt>
                            <dd>
                                <div class="ba-person">
                                    <span class="ba-avatar">
                                        {{ strtoupper(substr($bid->employer->name ?? 'U', 0, 1)) }}
                                    </span>
                                    <span class="ba-person__details">
                                        <strong>{{ $bid->employer->name ?? 'Unknown Employer' }}</strong>
                                        <small>
                                            <i class="fas fa-envelope"></i>
                                            {{ $bid->employer->email ?? 'Email not available' }}
                                        </small>
                                    </span>
                                </div>
                            </dd>
                        </div>

                    </dl>
                </div>
            </section>

            {{-- Freelancer profile --}}
            <section class="ba-panel ba-panel--profile">
                <header class="ba-panel__head">
                    <div class="ba-heading">
                        <span class="ba-heading__icon ba-heading__icon--purple">
                            <i class="fas fa-user-circle"></i>
                        </span>
                        <div>
                            <h2>Freelancer Profile</h2>
                            <p>Review background, skills and professional details</p>
                        </div>
                    </div>

                    @if ($flUser?->profile_verified ?? false)
                        <span class="ba-verified"><i class="fas fa-check-circle"></i> Verified</span>
                    @endif
                </header>

                <div class="ba-panel__body">
                    <div class="ba-profile">
                        <div class="ba-profile__avatar">
                            {{ strtoupper(substr($flUser->name ?? 'U', 0, 1)) }}
                        </div>

                        <div class="ba-profile__content">
                            <h3>{{ $flUser->name ?? 'Unknown Bidder' }}</h3>
                            <p class="ba-profile__role">{{ $fl->specialization ?? 'Freelancer' }}</p>

                            <div class="ba-profile__meta">
                                <span><i class="fas fa-phone"></i> {{ $flUser->phone ?? 'Phone not specified' }}</span>
                                <span>
                                    <i class="far fa-calendar-alt"></i>
                                    Member since {{ optional($flUser?->created_at)->format('M Y') ?? '—' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <nav class="ba-tabs" aria-label="Freelancer profile sections">
                        <button type="button" class="ba-tab is-active" data-tab="bio">
                            <i class="fas fa-id-card"></i> Bio &amp; Skills
                        </button>
                        <button type="button" class="ba-tab" data-tab="experience">
                            <i class="fas fa-briefcase"></i> Experience
                        </button>
                        <button type="button" class="ba-tab" data-tab="portfolio">
                            <i class="fas fa-globe"></i> Portfolio
                        </button>
                        <button type="button" class="ba-tab" data-tab="resume">
                            <i class="fas fa-file-pdf"></i> Resume
                        </button>
                    </nav>

                    {{-- Bio and skills --}}
                    <div class="ba-pane is-active" id="pane-bio">
                        <div class="ba-section-label">
                            <i class="fas fa-address-card"></i> Contact Information
                        </div>

                        <div class="ba-contact-grid">
                            <div class="ba-contact-item">
                                <span class="ba-contact-item__icon"><i class="fas fa-envelope"></i></span>
                                <div>
                                    <small>Email Address</small>
                                    <strong>{{ $flUser->email ?? 'No email provided' }}</strong>
                                </div>
                            </div>

                            <div class="ba-contact-item">
                                <span class="ba-contact-item__icon"><i class="fas fa-phone"></i></span>
                                <div>
                                    <small>Phone Number</small>
                                    <strong>{{ $flUser->phone ?? 'No phone number provided' }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="ba-section-label ba-section-label--spaced">
                            <i class="fas fa-tags"></i> Professional Skills
                        </div>

                        <div class="ba-tags">
                            @forelse ($skills as $skill)
                                <span class="ba-skill">{{ $skill }}</span>
                            @empty
                                <p class="ba-empty">No skills have been added to this profile yet.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Experience --}}
                    <div class="ba-pane" id="pane-experience">
                        @if (!empty($fl?->experience))
                            <div class="ba-experience-card">
                                <span class="ba-experience-card__icon"><i class="fas fa-briefcase"></i></span>
                                <div>
                                    <small>Professional Experience</small>
                                    <strong>
                                        {{ $fl->experience }}
                                        {{ is_numeric($fl->experience) ? 'years' : '' }}
                                    </strong>
                                </div>
                            </div>
                        @else
                            <div class="ba-empty-state">
                                <i class="fas fa-briefcase"></i>
                                <strong>No experience listed</strong>
                                <p>The freelancer has not added experience details yet.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Portfolio --}}
                    <div class="ba-pane" id="pane-portfolio">
                        @if (!empty($fl?->portfolio_link) || !empty($fl?->github))
                            <div class="ba-links">
                                @if (!empty($fl->portfolio_link))
                                    <a href="{{ $fl->portfolio_link }}" target="_blank" rel="noopener noreferrer" class="ba-resource-link">
                                        <span class="ba-resource-link__icon"><i class="fas fa-globe"></i></span>
                                        <span class="ba-resource-link__details">
                                            <strong>Personal Portfolio</strong>
                                            <small>View portfolio website</small>
                                        </span>
                                        <i class="fas fa-external-link-alt ba-resource-link__arrow"></i>
                                    </a>
                                @endif

                                @if (!empty($fl->github))
                                    <a href="{{ $fl->github }}" target="_blank" rel="noopener noreferrer" class="ba-resource-link">
                                        <span class="ba-resource-link__icon"><i class="fab fa-github"></i></span>
                                        <span class="ba-resource-link__details">
                                            <strong>GitHub Profile</strong>
                                            <small>View projects and repositories</small>
                                        </span>
                                        <i class="fas fa-external-link-alt ba-resource-link__arrow"></i>
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="ba-empty-state">
                                <i class="fas fa-globe"></i>
                                <strong>No portfolio available</strong>
                                <p>The freelancer has not provided portfolio or GitHub links.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Resume --}}
                    <div class="ba-pane" id="pane-resume">
                        @if ($resumeUrl)
                            <div class="ba-resume-card">
                                <span class="ba-resume-card__icon"><i class="fas fa-file-pdf"></i></span>
                                <div class="ba-resume-card__details">
                                    <strong>Freelancer Resume</strong>
                                    <small>Open the resume for a closer review.</small>
                                </div>
                                <a href="{{ route('employer.freelancer.bids.resume', $bid->id) }}"
                                   target="_blank" rel="noopener noreferrer" class="ba-btn ba-btn--primary">
                                    <i class="fas fa-eye"></i> View Resume
                                </a>
                            </div>
                        @else
                            <div class="ba-empty-state">
                                <i class="fas fa-file-pdf"></i>
                                <strong>No resume available</strong>
                                <p>This freelancer has not uploaded a resume.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Approval timeline --}}
            @if (isset($bid->approvals) && $bid->approvals->count() > 0)
                <section class="ba-panel">
                    <header class="ba-panel__head">
                        <div class="ba-heading">
                            <span class="ba-heading__icon ba-heading__icon--green">
                                <i class="fas fa-history"></i>
                            </span>
                            <div>
                                <h2>Approval Timeline</h2>
                                <p>History of decisions and comments</p>
                            </div>
                        </div>
                    </header>

                    <div class="ba-panel__body">
                        <ul class="ba-timeline">
                            @foreach ($bid->approvals as $a)
                                @php
                                    $as = in_array($a->status, ['approved', 'accepted']) ? 'approved' : $a->status;
                                @endphp

                                <li class="ba-timeline__item">
                                    <span class="ba-timeline__dot ba-timeline__dot--{{ $as }}">
                                        <i class="fas fa-{{ $as === 'approved' ? 'check' : ($as === 'rejected' ? 'times' : 'clock') }}"></i>
                                    </span>

                                    <div class="ba-timeline__content">
                                        <div class="ba-timeline__top">
                                            <strong>{{ $a->approver->name ?? 'System' }}</strong>
                                            <span class="ba-badge ba-badge--{{ $as }}">{{ ucfirst($as) }}</span>
                                            <small>{{ optional($a->created_at)->format('M d, Y \a\t H:i') ?? 'N/A' }}</small>
                                        </div>

                                        @if ($a->comments)
                                            <p>{{ $a->comments }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endif

        </main>

        {{-- Sidebar --}}
        <aside class="ba-sidebar">

            {{-- Cover letter --}}
            <section class="ba-panel ba-sidebar-card">
                <header class="ba-panel__head">
                    <div class="ba-heading">
                        <span class="ba-heading__icon ba-heading__icon--orange">
                            <i class="fas fa-envelope-open-text"></i>
                        </span>
                        <div>
                            <h2>Cover Letter</h2>
                            <p>Freelancer's proposal message</p>
                        </div>
                    </div>
                </header>

                <div class="ba-panel__body">
                    @if ($cover !== '')
                        <div class="ba-cover-letter">
                            <span class="ba-cover-letter__quote"><i class="fas fa-quote-left"></i></span>
                            <div class="ba-clamp {{ $coverLong ? '' : 'ba-expanded' }}" id="coverBox">{{ $cover }}</div>

                            @if ($coverLong)
                                <button type="button" class="ba-more" data-expand="coverBox">
                                    <span>Read More</span><i class="fas fa-chevron-down"></i>
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="ba-empty-state">
                            <i class="fas fa-envelope-open-text"></i>
                            <strong>No cover letter</strong>
                            <p>No cover letter was included with this bid.</p>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Approval form --}}
            @if ($status === 'pending')
                <section class="ba-panel ba-sidebar-card ba-panel--action">
                    <header class="ba-panel__head">
                        <div class="ba-heading">
                            <span class="ba-heading__icon ba-heading__icon--blue">
                                <i class="fas fa-gavel"></i>
                            </span>
                            <div>
                                <h2>Approval Decision</h2>
                                <p>Choose how to proceed</p>
                            </div>
                        </div>
                    </header>

                    <div class="ba-panel__body">
                        <div class="ba-action-intro">
                            <i class="fas fa-info-circle"></i>
                            <span>Review the proposal carefully before accepting or rejecting it.</span>
                        </div>

                        <form action="{{ route('employer.freelancer.bids.approve', $bid->id) }}"
                              method="POST" enctype="multipart/form-data" id="approvalForm">
                            @csrf
                            @method('PUT')

                            <div class="ba-field">
                                <label for="approver_name">Approver Name <span>*</span></label>
                                <input type="text" id="approver_name" name="approver_name"
                                       value="{{ old('approver_name', Auth::user()->name ?? '') }}"
                                       readonly required>
                                @error('approver_name')
                                    <span class="ba-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ba-field">
                                <label for="contract">
                                    Contract Document
                                    <span class="ba-required-label">Required to accept</span>
                                </label>

                                <div class="ba-upload">
                                    <span class="ba-upload__icon"><i class="fas fa-cloud-upload-alt"></i></span>
                                    <strong>Upload contract document</strong>
                                    <small>PDF, DOC or DOCX · Maximum 5 MB</small>
                                    <input type="file" id="contract" name="contract" accept=".pdf,.doc,.docx">
                                </div>

                                <span id="contractFileName" class="ba-file-name">No file selected</span>

                                @error('contract')
                                    <span class="ba-error">{{ $message }}</span>
                                @enderror

                                <small class="ba-field-help">
                                    The contract will be sent to the freelancer according to your approval workflow.
                                </small>
                            </div>

                            <div class="ba-field">
                                <label for="comments">Comments / Notes</label>
                                <textarea id="comments" name="comments" rows="5"
                                          placeholder="Write your feedback or decision notes...">{{ old('comments', 'Your proposal looks good, and your skills match our project requirements. We would like to proceed with your bid. We will contact you shortly to discuss the next steps.') }}</textarea>
                                @error('comments')
                                    <span class="ba-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="ba-action-divider"></div>

                            <button type="submit" name="action" value="accepted" class="ba-btn ba-btn--success ba-btn--block">
                                <i class="fas fa-check-circle"></i> Accept Bid
                            </button>

                            <button type="submit" name="action" value="rejected" class="ba-btn ba-btn--danger ba-btn--block">
                                <i class="fas fa-times-circle"></i> Reject Bid
                            </button>

                            <p class="ba-action-footnote">
                                <i class="fas fa-shield-alt"></i>
                                Verify the bid details before submitting your decision.
                            </p>
                        </form>
                    </div>
                </section>
            @endif

            {{-- Signed contract --}}
            @if ($bid->signed_contract_document)
                <section class="ba-panel ba-sidebar-card">
                    <div class="ba-panel__body">
                        <div class="ba-signed-contract">
                            <span class="ba-signed-contract__icon"><i class="fas fa-file-signature"></i></span>
                            <div>
                                <strong>Signed Contract</strong>
                                <p>A signed contract is available for this bid.</p>
                            </div>
                        </div>

                        <a href="{{ route('employer.freelancer.bids.signed-contract', $bid->id) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="ba-btn ba-btn--primary ba-btn--block">
                            <i class="fas fa-file-pdf"></i> View Signed Contract
                        </a>
                    </div>
                </section>
            @endif

        </aside>
    </div>
</div>

@push('styles')
<style>
    /* =====================================================
       BID APPROVAL UI
       Balanced borders, consistent cards and readable text
    ===================================================== */

    .ba-page {
        --ba-ink: #263449;
        --ba-text: #3e4b60;
        --ba-muted: #657287;
        --ba-line: #d9e0e9;
        --ba-line-strong: #cbd5e1;
        --ba-soft: #f7f9fc;
        --ba-blue: #356fd6;
        --ba-blue-light: #edf4ff;
        --ba-green: #138765;
        --ba-red: #c94b4b;

        max-width: 1380px;
        margin: 0 auto;
        padding: 24px;
        color: var(--ba-text);
        font-size: 14px;
    }

    .ba-page *,
    .ba-page *::before,
    .ba-page *::after {
        box-sizing: border-box;
    }

    .ba-page h1,
    .ba-page h2,
    .ba-page h3,
    .ba-page p,
    .ba-page dl,
    .ba-page dd,
    .ba-page ul {
        margin: 0;
        padding: 0;
    }

    .ba-page ul { list-style: none; }

    .ba-page a { text-decoration: none; }

    /* Back */
    .ba-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        min-height: 39px;
        margin-bottom: 20px;
        padding: 9px 14px;
        border: 1px solid var(--ba-line-strong);
        border-radius: 9px;
        background: #fff;
        color: #3b4b62;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .ba-back:hover {
        border-color: #91b4ed;
        background: #f3f7ff;
        color: #285bb0;
    }

    /* Hero */
    .ba-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 225px;
        overflow: hidden;
        padding: 30px 34px;
        margin-bottom: 20px;
        border: 1px solid #315c9a;
        border-radius: 14px;
        background: linear-gradient(115deg, #234779 0%, #2d5b9a 60%, #3d70b9 100%);
        color: #fff;
    }

    .ba-hero__content {
        position: relative;
        z-index: 1;
        max-width: 760px;
    }

    .ba-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 13px;
        color: #e0eafa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .ba-eyebrow__dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #9ed9f0;
    }

    .ba-hero h1 {
        margin-bottom: 10px;
        color: #fff;
        font-size: clamp(25px, 3vw, 32px);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -.5px;
    }

    .ba-hero__content > p {
        max-width: 630px;
        color: #e6edf8;
        font-size: 13px;
        line-height: 1.8;
    }

    .ba-hero__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 22px;
        margin-top: 20px;
    }

    .ba-hero__meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #f0f5fc;
        font-size: 11px;
        font-weight: 600;
    }

    .ba-hero__meta i { color: #b8d4fa; }

    .ba-hero__right {
        position: relative;
        z-index: 1;
        display: flex;
        flex-shrink: 0;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        min-width: 145px;
    }

    .ba-hero__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 16px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 27px;
    }

    .ba-hero__right > small {
        color: #e2ebf9;
        font-size: 10px;
    }

    .ba-hero__status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.27);
        border-radius: 20px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ba-hero__status > span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #f4d277;
    }

    .ba-hero__status--approved > span { background: #8be0bc; }
    .ba-hero__status--rejected > span { background: #ffaaaa; }

    /* Notices */
    .ba-notice {
        display: flex;
        align-items: center;
        gap: 13px;
        min-height: 76px;
        padding: 14px 17px;
        margin-bottom: 20px;
        border: 1px solid;
        border-radius: 11px;
    }

    .ba-notice__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        font-size: 17px;
    }

    .ba-notice strong {
        display: block;
        margin-bottom: 4px;
        font-size: 13px;
        font-weight: 800;
    }

    .ba-notice p {
        font-size: 11px;
        line-height: 1.7;
    }

    .ba-notice--warning {
        border-color: #e7d5a1;
        background: #fffaf0;
        color: #80601e;
    }

    .ba-notice--warning .ba-notice__icon { background: #f8edcf; }

    .ba-notice--success {
        border-color: #b8ddcf;
        background: #f0faf5;
        color: #21694f;
    }

    .ba-notice--success .ba-notice__icon { background: #d8efe5; }

    .ba-notice--danger {
        border-color: #ebc5c5;
        background: #fff5f5;
        color: #963d3d;
    }

    .ba-notice--danger .ba-notice__icon { background: #f8dddd; }

    /* Summary cards: same height and balanced borders */
    .ba-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .ba-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        min-height: 124px;
        padding: 18px;
        border: 1px solid var(--ba-line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(35, 53, 80, .035);
    }

    .ba-stat__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 45px;
        height: 45px;
        border: 1px solid;
        border-radius: 11px;
        font-size: 18px;
    }

    .ba-stat__icon--blue {
        border-color: #d3e1f7;
        background: #edf4ff;
        color: #356ac1;
    }

    .ba-stat__icon--purple {
        border-color: #e1d9f4;
        background: #f5f1fc;
        color: #7757ae;
    }

    .ba-stat__icon--green {
        border-color: #cce7da;
        background: #eef8f2;
        color: #328363;
    }

    .ba-stat__content {
        display: flex;
        flex: 1;
        flex-direction: column;
        justify-content: center;
        gap: 6px;
        min-width: 0;
    }

    .ba-stat__label {
        color: #657287;
        font-size: 11px;
        font-weight: 700;
    }

    .ba-stat__content strong {
        color: #2c3b51;
        font-size: 18px;
        font-weight: 800;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .ba-stat__content small {
        color: #718096;
        font-size: 10px;
        line-height: 1.5;
    }

    .ba-stat:nth-child(3) .ba-stat__content strong {
        font-size: 15px;
    }

    /* Main grid */
    .ba-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(300px, .9fr);
        align-items: start;
        gap: 20px;
    }

    .ba-main,
    .ba-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

    /* All major boxes use the same border, radius and background */
    .ba-panel {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--ba-line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 9px rgba(35, 53, 80, .035);
    }

    .ba-panel--profile,
    .ba-panel--action {
        border-top: 3px solid #6b91ce;
    }

    .ba-panel__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 78px;
        padding: 16px 19px;
        border-bottom: 1px solid #dfe5ed;
        background: #fcfdff;
    }

    .ba-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .ba-heading__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border: 1px solid #d8e3f2;
        border-radius: 10px;
        background: #edf4ff;
        color: #416fae;
        font-size: 15px;
    }

    .ba-heading__icon--purple {
        border-color: #e0d9f1;
        background: #f5f1fc;
        color: #795da7;
    }

    .ba-heading__icon--green {
        border-color: #cce5d8;
        background: #eff8f3;
        color: #378363;
    }

    .ba-heading__icon--orange {
        border-color: #f0ddc6;
        background: #fff7ee;
        color: #ae7441;
    }

    .ba-heading__icon--blue {
        border-color: #d8e3f2;
        background: #edf4ff;
        color: #416fae;
    }

    .ba-heading h2 {
        color: #344258;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
    }

    .ba-heading p {
        margin-top: 4px;
        color: #758196;
        font-size: 10px;
        line-height: 1.5;
    }

    .ba-panel__body {
        padding: 20px;
    }

    /* Status badges */
    .ba-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border: 1px solid;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .35px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ba-badge--pending {
        border-color: #ead8a8;
        background: #fff8e8;
        color: #876725;
    }

    .ba-badge--approved {
        border-color: #bfe0d0;
        background: #edf8f2;
        color: #287452;
    }

    .ba-badge--rejected {
        border-color: #ebc7c7;
        background: #fff2f2;
        color: #a34545;
    }

    .ba-verified {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border: 1px solid #c9e4d7;
        border-radius: 7px;
        background: #f0f8f3;
        color: #347859;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Bid information */
    .ba-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 24px;
    }

    .ba-info__item {
        min-width: 0;
    }

    .ba-info__item--wide {
        grid-column: 1 / -1;
    }

    .ba-info dt {
        margin-bottom: 8px;
        color: #68768a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .65px;
        text-transform: uppercase;
    }

    .ba-info dd {
        min-width: 0;
        color: #3e4b60;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.75;
        overflow-wrap: anywhere;
    }

    .ba-info dd > i {
        margin-right: 6px;
        color: #738197;
    }

    .ba-highlight {
        color: #356bc2 !important;
        font-size: 15px !important;
        font-weight: 800 !important;
    }

    .ba-project-title {
        color: #344258 !important;
        font-size: 15px !important;
        font-weight: 800 !important;
    }

    .ba-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid #d3e1f3;
        border-radius: 7px;
        background: #f1f6fd;
        color: #416aab;
        font-size: 10px;
        font-weight: 700;
    }

    .ba-description {
        display: block;
        padding: 13px 15px;
        border: 1px solid #dbe2eb;
        border-left: 3px solid #7c9fd3;
        border-radius: 9px;
        background: #f8fafd;
        color: #46546a !important;
        font-weight: 500 !important;
        line-height: 1.8 !important;
    }

    .ba-person {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .ba-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 42px;
        height: 42px;
        border: 1px solid #cfdef2;
        border-radius: 11px;
        background: #eaf1fc;
        color: #3d69ab;
        font-size: 16px;
        font-weight: 800;
    }

    .ba-person__details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .ba-person__details strong {
        color: #344258;
        font-size: 12px;
        font-weight: 800;
    }

    .ba-person__details small {
        color: #69778b;
        font-size: 10px;
        font-weight: 500;
    }

    /* Expandable descriptions */
    .ba-clamp {
        position: relative;
        max-height: 100px;
        overflow: hidden;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .ba-clamp:not(.ba-expanded)::after {
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        height: 32px;
        background: linear-gradient(transparent, #f8fafd);
        content: "";
        pointer-events: none;
    }

    .ba-clamp.ba-expanded {
        max-height: none !important;
        overflow: visible !important;
    }

    .ba-clamp.ba-expanded::after {
        display: none;
    }

    .ba-more {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 8px;
        padding: 0;
        border: 0;
        background: transparent;
        color: #356bc2;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
    }

    .ba-more:hover { color: #244f91; }

    .ba-more i {
        font-size: 9px;
        transition: transform .2s;
    }

    .ba-more.is-open i { transform: rotate(180deg); }

    /* Profile */
    .ba-profile {
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 112px;
        padding-bottom: 19px;
        border-bottom: 1px solid #dfe5ed;
    }

    .ba-profile__avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 70px;
        height: 70px;
        border: 4px solid #edf3fb;
        border-radius: 17px;
        background: #dce8fa;
        color: #3c67a8;
        font-size: 27px;
        font-weight: 800;
    }

    .ba-profile__content { min-width: 0; }

    .ba-profile h3 {
        color: #344258;
        font-size: 19px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .ba-profile__role {
        margin-top: 4px !important;
        color: #69778b;
        font-size: 12px;
        font-weight: 600;
    }

    .ba-profile__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
        margin-top: 10px;
    }

    .ba-profile__meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #58677c;
        font-size: 10px;
        font-weight: 600;
    }

    .ba-profile__meta i { color: #6e8fbe; }

    /* Tabs */
    .ba-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-top: 19px;
        border-bottom: 1px solid #d9e1eb;
    }

    .ba-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-bottom: -1px;
        padding: 11px 12px;
        border: 0;
        border-bottom: 2px solid transparent;
        border-radius: 6px 6px 0 0;
        background: transparent;
        color: #68768a;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .ba-tab:hover {
        background: #f7f9fd;
        color: #356bc2;
    }

    .ba-tab.is-active {
        border-bottom-color: #5b87c7;
        background: #f4f7fc;
        color: #3565aa;
    }

    .ba-pane {
        display: none;
        min-height: 180px;
        padding-top: 20px;
    }

    .ba-pane.is-active { display: block; }

    .ba-section-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: #405067;
        font-size: 11px;
        font-weight: 800;
    }

    .ba-section-label i { color: #6588bc; }

    .ba-section-label--spaced { margin-top: 22px; }

    .ba-contact-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .ba-contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        min-height: 76px;
        padding: 12px;
        border: 1px solid #dce3ec;
        border-radius: 9px;
        background: #fafbfd;
    }

    .ba-contact-item__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border: 1px solid #d9e4f4;
        border-radius: 8px;
        background: #edf4ff;
        color: #5278b3;
    }

    .ba-contact-item > div {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .ba-contact-item small {
        color: #758196;
        font-size: 9px;
        font-weight: 600;
    }

    .ba-contact-item strong {
        color: #46546a;
        font-size: 10px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .ba-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .ba-skill {
        display: inline-flex;
        align-items: center;
        min-height: 31px;
        padding: 6px 11px;
        border: 1px solid #d3e0f0;
        border-radius: 7px;
        background: #f1f6fc;
        color: #456b9e;
        font-size: 10px;
        font-weight: 700;
    }

    /* Portfolio */
    .ba-links {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ba-resource-link {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 75px;
        padding: 12px;
        border: 1px solid #d9e1eb;
        border-radius: 9px;
        background: #fff;
        transition: .2s;
    }

    .ba-resource-link:hover {
        border-color: #a9c2e5;
        background: #f8faff;
    }

    .ba-resource-link__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border: 1px solid #d9e4f4;
        border-radius: 9px;
        background: #edf4ff;
        color: #5278b3;
        font-size: 16px;
    }

    .ba-resource-link__details {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .ba-resource-link strong {
        color: #405067;
        font-size: 11px;
        font-weight: 800;
    }

    .ba-resource-link small {
        color: #748095;
        font-size: 10px;
    }

    .ba-resource-link__arrow {
        color: #8491a3;
        font-size: 10px;
    }

    /* Resume */
    .ba-resume-card {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 13px;
        min-height: 100px;
        padding: 14px;
        border: 1px solid #d9e1eb;
        border-radius: 10px;
        background: #fafbfd;
    }

    .ba-resume-card__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 43px;
        height: 43px;
        border: 1px solid #ebd2d2;
        border-radius: 9px;
        background: #fff2f2;
        color: #bc6464;
        font-size: 18px;
    }

    .ba-resume-card__details {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 5px;
        min-width: 120px;
    }

    .ba-resume-card__details strong {
        color: #405067;
        font-size: 11px;
        font-weight: 800;
    }

    .ba-resume-card__details small {
        color: #748095;
        font-size: 10px;
        line-height: 1.6;
    }

    /* Experience */
    .ba-experience-card {
        display: flex;
        align-items: center;
        gap: 13px;
        min-height: 92px;
        padding: 15px;
        border: 1px solid #d9e1eb;
        border-radius: 10px;
        background: #fafbfd;
    }

    .ba-experience-card__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border: 1px solid #d9e4f4;
        border-radius: 9px;
        background: #edf4ff;
        color: #5278b3;
        font-size: 18px;
    }

    .ba-experience-card > div {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .ba-experience-card small {
        color: #748095;
        font-size: 10px;
    }

    .ba-experience-card strong {
        color: #405067;
        font-size: 14px;
        font-weight: 800;
    }

    /* Empty states */
    .ba-empty {
        color: #69778b;
        font-size: 11px;
        font-weight: 500;
    }

    .ba-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 180px;
        padding: 24px 16px;
        border: 1px dashed #cfd8e4;
        border-radius: 10px;
        background: #fafbfd;
        text-align: center;
    }

    .ba-empty-state > i {
        margin-bottom: 11px;
        color: #8997aa;
        font-size: 25px;
    }

    .ba-empty-state strong {
        color: #46546a;
        font-size: 12px;
        font-weight: 800;
    }

    .ba-empty-state p {
        margin-top: 6px;
        color: #748095;
        font-size: 10px;
        line-height: 1.7;
    }

    /* Cover letter */
    .ba-cover-letter {
        min-height: 210px;
        padding: 15px;
        border: 1px solid #d9e1eb;
        border-radius: 10px;
        background: #fafbfd;
    }

    .ba-cover-letter__quote {
        display: block;
        margin-bottom: 10px;
        color: #91a9ca;
        font-size: 18px;
    }

    .ba-cover-letter .ba-clamp {
        color: #46546a;
        font-size: 11px;
        line-height: 1.9;
    }

    .ba-cover-letter .ba-clamp:not(.ba-expanded)::after {
        background: linear-gradient(transparent, #fafbfd);
    }

    /* Approval form */
    .ba-action-intro {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        min-height: 66px;
        padding: 12px;
        margin-bottom: 18px;
        border: 1px solid #d3e0f1;
        border-radius: 9px;
        background: #f3f7fd;
        color: #4a6388;
        font-size: 10px;
        line-height: 1.8;
    }

    .ba-action-intro i {
        margin-top: 2px;
        color: #6385b8;
    }

    .ba-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        margin-bottom: 17px;
    }

    .ba-field > label {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        color: #46546a;
        font-size: 11px;
        font-weight: 800;
    }

    .ba-field > label > span:first-child { color: #bd5555; }

    .ba-required-label {
        padding: 4px 7px;
        border: 1px solid #ecdcc4;
        border-radius: 5px;
        background: #fff8ef;
        color: #986c3b;
        font-size: 9px;
        font-weight: 800;
    }

    .ba-field input:not([type="file"]),
    .ba-field textarea {
        display: block;
        width: 100%;
        min-width: 0;
        padding: 10px 12px;
        border: 1px solid #cfd8e4;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #405067;
        font-size: 12px;
        line-height: 1.6;
        transition: border-color .2s, box-shadow .2s;
    }

    .ba-field input[readonly] {
        background: #f6f8fb;
        color: #59687c;
    }

    .ba-field textarea {
        min-height: 125px;
        resize: vertical;
    }

    .ba-field input:focus,
    .ba-field textarea:focus {
        border-color: #85a9df;
        box-shadow: 0 0 0 3px rgba(80, 125, 190, .11);
    }

    .ba-upload {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        min-height: 170px;
        padding: 17px 12px;
        border: 1px dashed #b8c8dd;
        border-radius: 9px;
        background: #fafbfd;
        text-align: center;
        transition: .2s;
    }

    .ba-upload:hover {
        border-color: #8caad2;
        background: #f4f8fd;
    }

    .ba-upload__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border: 1px solid #d5e1f0;
        border-radius: 10px;
        background: #edf4fc;
        color: #6485b5;
        font-size: 18px;
    }

    .ba-upload strong {
        color: #465c7c;
        font-size: 11px;
        font-weight: 800;
    }

    .ba-upload small {
        color: #7b8799;
        font-size: 10px;
    }

    .ba-upload input[type="file"] {
        width: 100%;
        max-width: 100%;
        margin-top: 4px;
        color: #536176;
        font-size: 10px;
    }

    .ba-file-name {
        display: block;
        color: #68768a;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .ba-field-help {
        color: #748095;
        font-size: 10px;
        line-height: 1.7;
    }

    .ba-error {
        color: #b84949;
        font-size: 10px;
        font-weight: 700;
    }

    .ba-action-divider {
        height: 1px;
        margin: 3px 0 16px;
        background: #dfe5ed;
    }

    /* Buttons */
    .ba-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 41px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.4;
        text-align: center;
        cursor: pointer;
        transition: .2s ease;
    }

    .ba-btn:hover { transform: translateY(-1px); }

    .ba-btn--block {
        width: 100%;
        margin-bottom: 10px;
    }

    .ba-btn--primary {
        border-color: #356bc2;
        background: #477ac4;
        color: #fff !important;
    }

    .ba-btn--primary:hover {
        border-color: #2d5fa8;
        background: #3569b3;
        color: #fff !important;
    }

    .ba-btn--success {
        border-color: #2f8a6b;
        background: #398e70;
        color: #fff;
    }

    .ba-btn--success:hover {
        border-color: #267556;
        background: #2f7f62;
        color: #fff;
    }

    .ba-btn--danger {
        border-color: #dfbcbc;
        background: #fff;
        color: #b44f4f;
    }

    .ba-btn--danger:hover {
        border-color: #d39b9b;
        background: #fff6f6;
        color: #a33f3f;
    }

    .ba-action-footnote {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 9px !important;
        color: #758196;
        font-size: 10px;
        line-height: 1.7;
    }

    .ba-action-footnote i {
        margin-top: 2px;
        color: #4e9b7c;
    }

    /* Signed contract */
    .ba-signed-contract {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-height: 70px;
        margin-bottom: 14px;
    }

    .ba-signed-contract__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border: 1px solid #cce3d7;
        border-radius: 9px;
        background: #eef8f2;
        color: #398567;
        font-size: 17px;
    }

    .ba-signed-contract strong {
        display: block;
        color: #46546a;
        font-size: 12px;
        font-weight: 800;
    }

    .ba-signed-contract p {
        margin-top: 5px;
        color: #748095;
        font-size: 10px;
        line-height: 1.7;
    }

    /* Timeline */
    .ba-timeline {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .ba-timeline__item {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 13px;
    }

    .ba-timeline__item:not(:last-child)::after {
        position: absolute;
        top: 42px;
        bottom: -19px;
        left: 19px;
        width: 2px;
        background: #dce3ec;
        content: "";
    }

    .ba-timeline__dot {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 13px;
    }

    .ba-timeline__dot--approved {
        border-color: #bfe0d0;
        background: #edf8f2;
        color: #398567;
    }

    .ba-timeline__dot--rejected {
        border-color: #ebc7c7;
        background: #fff2f2;
        color: #bc5b5b;
    }

    .ba-timeline__dot--pending {
        border-color: #ead8a8;
        background: #fff8e8;
        color: #a58339;
    }

    .ba-timeline__content {
        flex: 1;
        min-width: 0;
        min-height: 62px;
        padding: 12px;
        border: 1px solid #d9e1eb;
        border-radius: 9px;
        background: #fafbfd;
    }

    .ba-timeline__top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .ba-timeline__top strong {
        color: #405067;
        font-size: 11px;
        font-weight: 800;
    }

    .ba-timeline__top small {
        margin-left: auto;
        color: #748095;
        font-size: 9px;
    }

    .ba-timeline__content > p {
        margin-top: 9px;
        padding-top: 9px;
        border-top: 1px solid #e0e6ee;
        color: #58677c;
        font-size: 11px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* Tablet */
    @media (max-width: 1050px) {
        .ba-grid {
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, .9fr);
            gap: 15px;
        }

        .ba-main,
        .ba-sidebar {
            gap: 15px;
        }

        .ba-stat {
            padding: 14px;
        }

        .ba-stat__icon {
            width: 40px;
            height: 40px;
        }
    }

    @media (max-width: 850px) {
        .ba-grid {
            grid-template-columns: 1fr;
        }

        .ba-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .ba-sidebar-card {
            height: 100%;
        }

        .ba-panel--action {
            grid-column: 1 / -1;
        }
    }

    /* Mobile */
    @media (max-width: 600px) {
        .ba-page { padding: 12px; }

        .ba-hero {
            flex-direction: column;
            align-items: flex-start;
            gap: 22px;
            padding: 23px 19px;
        }

        .ba-hero h1 { font-size: 25px; }

        .ba-hero__right {
            align-items: flex-start;
            min-width: 0;
        }

        .ba-hero__icon {
            width: 48px;
            height: 48px;
            font-size: 20px;
        }

        .ba-hero__meta {
            flex-direction: column;
            gap: 9px;
        }

        .ba-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .ba-stat {
            min-height: 100px;
            padding: 14px;
        }

        .ba-stat__content strong { font-size: 17px; }

        .ba-sidebar { display: flex; }

        .ba-panel__head {
            min-height: 70px;
            padding: 13px;
        }

        .ba-panel__body { padding: 14px; }

        .ba-info {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .ba-info__item--wide { grid-column: auto; }

        .ba-profile {
            align-items: flex-start;
            gap: 12px;
        }

        .ba-profile__avatar {
            width: 55px;
            height: 55px;
            border-radius: 13px;
            font-size: 21px;
        }

        .ba-profile h3 { font-size: 16px; }

        .ba-profile__meta {
            flex-direction: column;
            gap: 7px;
        }

        .ba-tabs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ba-tab {
            padding: 11px 5px;
            font-size: 10px;
        }

        .ba-contact-grid { grid-template-columns: 1fr; }

        .ba-resume-card .ba-btn { width: 100%; }

        .ba-timeline__top small {
            width: 100%;
            margin-left: 0;
        }

        .ba-verified { font-size: 9px; }
    }

    @media (max-width: 360px) {
        .ba-heading { gap: 8px; }
        .ba-heading__icon { width: 34px; height: 34px; }
        .ba-heading h2 { font-size: 12px; }
        .ba-heading p { font-size: 9px; }
        .ba-panel__head > .ba-badge { font-size: 8px; }
    }

    @media print {
        .ba-back,
        .ba-tabs,
        .ba-more,
        .ba-upload,
        .ba-action-divider,
        .ba-action-footnote,
        #approvalForm button {
            display: none !important;
        }

        .ba-grid { display: block; }

        .ba-panel {
            margin-bottom: 15px;
            break-inside: avoid;
            box-shadow: none;
        }

        .ba-pane { display: block !important; }

        .ba-clamp {
            max-height: none !important;
            overflow: visible !important;
        }

        .ba-clamp::after { display: none !important; }
    }
</style>
@endpush

<script>
(function () {
    // Profile tabs
    document.addEventListener('click', function (event) {
        var tab = event.target.closest('.ba-tab');

        if (!tab) return;

        var panel = tab.closest('.ba-panel--profile');

        if (!panel) return;

        panel.querySelectorAll('.ba-tab').forEach(function (item) {
            item.classList.remove('is-active');
        });

        panel.querySelectorAll('.ba-pane').forEach(function (item) {
            item.classList.remove('is-active');
        });

        tab.classList.add('is-active');

        var pane = panel.querySelector('#pane-' + tab.getAttribute('data-tab'));

        if (pane) pane.classList.add('is-active');
    });

    // Show more / less
    document.addEventListener('click', function (event) {
        var button = event.target.closest('.ba-more');

        if (!button) return;

        var target = document.getElementById(button.getAttribute('data-expand'));

        if (!target) return;

        var expanded = target.classList.toggle('ba-expanded');
        button.classList.toggle('is-open', expanded);

        var label = button.querySelector('span');

        if (label) {
            var isCover = target.id === 'coverBox';
            label.textContent = expanded
                ? (isCover ? 'Read Less' : 'Show Less')
                : (isCover ? 'Read More' : 'Show More');
        }
    });

    // Selected contract filename
    var contractInput = document.getElementById('contract');
    var fileName = document.getElementById('contractFileName');

    if (contractInput && fileName) {
        contractInput.addEventListener('change', function () {
            fileName.textContent = this.files && this.files.length
                ? this.files[0].name
                : 'No file selected';
        });
    }

    // Approval form validation
    var form = document.getElementById('approvalForm');

    if (!form) return;

    var comments = document.getElementById('comments');

    var defaults = {
        accepted: 'Your proposal looks good, and your skills match our project requirements. We would like to proceed with your bid. We will contact you shortly to discuss the next steps.',
        rejected: 'Thank you for your proposal. Unfortunately, we have decided not to proceed with your bid for this project. We appreciate your interest and wish you the best.'
    };

    form.addEventListener('submit', function (event) {
        var submitter = event.submitter;
        var action = submitter ? submitter.value : '';

        if (action !== 'accepted' && action !== 'rejected') return;

        // Contract is required only when accepting
        if (action === 'accepted') {
            var contract = document.getElementById('contract');

            if (!contract || !contract.files || !contract.files.length) {
                event.preventDefault();
                alert('Please upload the contract document before accepting this bid.');

                if (contract) contract.focus();

                return;
            }

            var file = contract.files[0];
            var extension = file.name.split('.').pop().toLowerCase();
            var allowed = ['pdf', 'doc', 'docx'];

            if (allowed.indexOf(extension) === -1) {
                event.preventDefault();
                alert('Please upload a PDF, DOC, or DOCX contract document.');
                contract.focus();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                event.preventDefault();
                alert('The contract document must not exceed 5 MB.');
                contract.focus();
                return;
            }
        }

        var message = action === 'rejected'
            ? 'Are you sure you want to reject this bid?'
            : 'Are you sure you want to accept this bid?';

        if (!window.confirm(message)) {
            event.preventDefault();
            return;
        }

        if (comments) {
            var currentText = comments.value.trim();

            if (!currentText || Object.values(defaults).indexOf(currentText) !== -1) {
                comments.value = defaults[action];
            }
        }
    });
})();
</script>
@endsection
