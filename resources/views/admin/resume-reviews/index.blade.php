@extends('admin.layout.app')

@section('title', 'Resume Review Management')
@section('page-title', 'Resume Review')
@section('content')

<style>
    .rr-page { width:100%; max-width:1400px; margin:0 auto; padding:28px 24px; color:#1e293b; font-family:inherit; }
    .rr-page * { box-sizing:border-box; }

    .rr-header { margin-bottom:28px; text-align:center; }
    .rr-heading { margin:0; color:#0f172a; font-size:24px; font-weight:600; line-height:1.4; letter-spacing:-0.5px; }
    .rr-subtitle { max-width:640px; margin:6px auto 0; color:#64748b; font-size:13px; line-height:1.6; }

    .rr-alert { display:flex; align-items:flex-start; gap:10px; padding:13px 15px; margin-bottom:20px; border:1px solid #bbf7d0; border-radius:8px; background:#f0fdf4; color:#166534; font-size:13px; line-height:1.6; }
    .rr-alert i { margin-top:3px; }
    .rr-alert-error { border-color:#fecaca; background:#fef2f2; color:#b91c1c; }

    .rr-card { overflow:hidden; margin-bottom:24px; border:1px solid #e2e8f0; border-radius:10px; background:#fff; }
    .rr-card-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:18px 20px; border-bottom:1px solid #f1f5f9; }
    .rr-card-title { display:flex; align-items:center; gap:9px; margin:0; color:#0f172a; font-size:15px; font-weight:600; }
    .rr-card-title i { color:#3376f2; font-size:14px; }
    .rr-card-sub { margin:4px 0 0; color:#64748b; font-size:12.5px; line-height:1.5; }
    .rr-card-body { padding:20px; }

    .rr-count { display:inline-flex; align-items:center; gap:8px; padding:6px 12px; border:1px solid #bbf7d0; border-radius:7px; background:#f0fdf4; color:#166534; font-size:12.5px; font-weight:500; white-space:nowrap; }

    .rr-table-wrapper { width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
    .rr-table { width:100%; min-width:820px; border-collapse:collapse; text-align:left; font-size:13px; }
    .rr-table thead { background:#f8fafc; }
    .rr-table th { padding:14px 18px; border-bottom:1px solid #e2e8f0; color:#64748b; font-size:11px; font-weight:600; letter-spacing:.5px; text-transform:uppercase; white-space:nowrap; }
    .rr-table td { padding:15px 18px; border-bottom:1px solid #f1f5f9; color:#475569; vertical-align:middle; }
    .rr-table tbody tr { transition:background .15s ease; }
    .rr-table tbody tr:hover { background:#fbfdff; }
    .rr-table tbody tr:last-child td { border-bottom:none; }

    .rr-person { display:flex; align-items:center; gap:10px; min-width:150px; }
    .rr-avatar { display:inline-flex; flex-shrink:0; align-items:center; justify-content:center; width:32px; height:32px; border:1px solid #dbeafe; border-radius:50%; background:#eff6ff; color:#2563eb; font-size:12px; font-weight:600; text-transform:uppercase; }
    .rr-person-name { color:#1e293b; font-weight:500; overflow-wrap:anywhere; }
    .rr-muted { color:#94a3b8; }
    .rr-score { display:inline-flex; align-items:center; justify-content:center; min-width:38px; padding:4px 9px; border:1px solid #dbeafe; border-radius:6px; background:#eff6ff; color:#1d4ed8; font-size:12px; font-weight:600; }

    .rr-status { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:6px 9px; border:1px solid transparent; border-radius:6px; font-size:12px; font-weight:500; white-space:nowrap; }
    .rr-status-warning { border-color:#fde68a; background:#fffbeb; color:#92400e; }
    .rr-status-info    { border-color:#bfdbfe; background:#eff6ff; color:#1d4ed8; }
    .rr-status-success { border-color:#bbf7d0; background:#f0fdf4; color:#166534; }
    .rr-status-gray    { border-color:#e2e8f0; background:#f8fafc; color:#475569; }

    .rr-assign-form { display:flex; align-items:center; gap:8px; margin:0; }
    .rr-select { display:block; width:100%; min-width:170px; min-height:36px; padding:8px 11px; border:1px solid #e2e8f0; border-radius:6px; background:#fff; color:#334155; font-family:inherit; font-size:13px; outline:none; transition:border-color .15s ease, box-shadow .15s ease; }
    .rr-select:focus { border-color:#3376f2; box-shadow:0 0 0 3px rgba(51,118,242,.12); }

    .rr-btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:36px; padding:7px 13px; border:1px solid transparent; border-radius:6px; background:#fff; font-family:inherit; font-size:12.5px; font-weight:500; line-height:1.4; text-decoration:none; white-space:nowrap; cursor:pointer; transition:background .15s ease, border-color .15s ease, color .15s ease; }
    .rr-btn-primary { border-color:#3376f2; background:#3376f2; color:#fff; }
    .rr-btn-primary:hover { border-color:#2563eb; background:#2563eb; }
    .rr-btn-outline { border-color:#e2e8f0; color:#475569; }
    .rr-btn-outline:hover { border-color:#3376f2; background:#eef4ff; color:#2563eb; }

    .rr-confirm-list { display:flex; flex-direction:column; gap:16px; }
    .rr-confirm { padding:20px; border:1px solid #e2e8f0; border-radius:10px; background:#fff; }
    .rr-confirm-top { display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:18px; }
    .rr-confirm-student { display:flex; align-items:center; gap:12px; }
    .rr-confirm-student .rr-avatar { width:40px; height:40px; font-size:14px; }
    .rr-confirm-name { margin:0; color:#0f172a; font-size:14.5px; font-weight:600; line-height:1.4; }
    .rr-confirm-mentor { margin:2px 0 0; color:#64748b; font-size:12.5px; }
    .rr-confirm-mentor strong { color:#334155; font-weight:500; }

    .rr-ratings { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:16px; }
    .rr-rating { padding:12px 14px; border:1px solid #f1f5f9; border-radius:8px; background:#f8fafc; }
    .rr-rating-label { display:block; color:#94a3b8; font-size:10.5px; font-weight:600; letter-spacing:.5px; text-transform:uppercase; }
    .rr-rating-value { margin-top:4px; color:#0f172a; font-size:18px; font-weight:600; }
    .rr-rating-value small { color:#94a3b8; font-size:12px; font-weight:500; }

    .rr-note { padding:12px 14px; margin-bottom:10px; border:1px solid transparent; border-left-width:3px; border-radius:8px; }
    .rr-note-title { display:flex; align-items:center; gap:7px; margin:0 0 4px; font-size:12px; font-weight:600; }
    .rr-note p { margin:0; color:#475569; font-size:13px; line-height:1.7; overflow-wrap:anywhere; white-space:pre-line; }
    .rr-note-green { border-color:#bbf7d0; background:#f0fdf4; } .rr-note-green .rr-note-title { color:#15803d; }
    .rr-note-red   { border-color:#fecaca; background:#fef2f2; } .rr-note-red .rr-note-title   { color:#b91c1c; }
    .rr-note-blue  { border-color:#bfdbfe; background:#eff6ff; } .rr-note-blue .rr-note-title  { color:#1d4ed8; }

    .rr-confirm-actions { display:flex; align-items:center; justify-content:flex-end; flex-wrap:wrap; gap:8px; padding-top:16px; margin-top:6px; border-top:1px solid #f1f5f9; }

    .rr-empty { padding:50px 20px; text-align:center; }
    .rr-empty-icon { display:flex; align-items:center; justify-content:center; width:52px; height:52px; margin:0 auto 16px; border:1px solid #e2e8f0; border-radius:50%; background:#f8fafc; color:#94a3b8; font-size:20px; }
    .rr-empty-title { margin:0 0 6px; color:#334155; font-size:15px; font-weight:600; }
    .rr-empty-text { margin:0; color:#64748b; font-size:13px; }

    .rr-pagination { padding:16px 20px; border-top:1px solid #f1f5f9; }
    .rr-pagination svg { width:16px; height:16px; }
    .rr-card-body .rr-pagination { padding:16px 0 0; border-top:0; }

    .aa-pg { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .aa-pg-info { margin:0; color:#64748b; font-size:13px; }
    .aa-pg-list { display:flex; align-items:center; gap:6px; margin:0; padding:0; list-style:none; }
    .aa-pg-list li a, .aa-pg-list li span { display:inline-flex; align-items:center; justify-content:center; min-width:34px; height:34px; padding:0 10px; border:1px solid #e2e8f0; border-radius:7px; background:#fff; color:#475569; font-size:13px; font-weight:500; text-decoration:none; transition:background .15s, color .15s, border-color .15s; }
    .aa-pg-list li a:hover { border-color:#3376f2; background:#eef4ff; color:#2563eb; }
    .aa-pg-list li.active span { border-color:#3376f2; background:#3376f2; color:#fff; }
    .aa-pg-list li.disabled span { background:#f8fafc; color:#cbd5e1; cursor:not-allowed; }
    .aa-pg-list i { font-size:11px; }

    @media (max-width:992px) { .rr-ratings { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:768px) {
        .rr-page { padding:20px 14px; }
        .rr-heading { font-size:21px; }
        .rr-card-body { padding:14px; }
        .rr-confirm { padding:16px; }
        .rr-confirm-actions { justify-content:stretch; }
        .rr-confirm-actions .rr-btn { flex:1; }
        .aa-pg { flex-direction:column; justify-content:center; }
    }
    @media (max-width:480px) {
        .rr-page { padding:16px 10px; }
        .rr-heading { font-size:19px; }
    }
</style>

<div class="rr-page">

    {{-- Header --}}
    <div class="rr-header">
        <h1 class="rr-heading">Resume Review Management</h1>
        <p class="rr-subtitle">
            Assign uploaded resumes to mentors and view the feedback mentors have submitted.
            Reviews are visible to students and employees as soon as the mentor submits them.
        </p>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="rr-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="rr-alert rr-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- =========================================================
         SECTION 1: RESUME ASSIGNMENTS
    ========================================================= --}}
    <div class="rr-card">

        <div class="rr-card-head">
            <div>
                <h3 class="rr-card-title"><i class="fa-regular fa-file-lines"></i> Resume Assignments</h3>
                <p class="rr-card-sub">Assign uploaded resumes to mentors.</p>
            </div>
        </div>

        <div class="rr-table-wrapper">
            <table class="rr-table">
                <thead>
                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Mentor</th>
                        <th scope="col">Status</th>
                        <th scope="col">ATS Score</th>
                        <th scope="col">Assign Mentor</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reviews as $review)

                        @php
                            $studentName = $review->student->name ?? null;
                            $mentorName  = $review->mentor->name ?? null;
                        @endphp

                        <tr>
                            {{-- Student --}}
                            <td>
                                @if($studentName)
                                    <div class="rr-person">
                                        <span class="rr-avatar">{{ strtoupper(substr($studentName, 0, 1)) }}</span>
                                        <span class="rr-person-name">{{ $studentName }}</span>
                                    </div>
                                @else
                                    <span class="rr-muted">-</span>
                                @endif
                            </td>

                            {{-- Mentor --}}
                            <td>
                                @if($mentorName)
                                    {{ $mentorName }}
                                @else
                                    <span class="rr-muted">Unassigned</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($review->status === 'in_review')
                                    <span class="rr-status rr-status-info">
                                        <i class="fa-solid fa-magnifying-glass"></i> In Review
                                    </span>
                                @elseif($review->status === 'completed')
                                    <span class="rr-status rr-status-success">
                                        <i class="fa-solid fa-circle-check"></i> Reviewed
                                    </span>
                                @elseif($review->status === 'assigned')
                                    <span class="rr-status rr-status-warning">
                                        <i class="fa-regular fa-clock"></i> Assigned
                                    </span>
                                @elseif($review->status === 'pending')
                                    <span class="rr-status rr-status-gray">Pending</span>
                                @else
                                    <span class="rr-status rr-status-gray">
                                        {{ ucfirst(str_replace('_', ' ', $review->status)) }}
                                    </span>
                                @endif
                            </td>

                            {{-- ATS Score --}}
                            <td>
                                @if(!is_null($review->ats_score))
                                    <span class="rr-score">{{ $review->ats_score }}</span>
                                @else
                                    <span class="rr-muted">-</span>
                                @endif
                            </td>

                            {{-- Assign --}}
                            <td>
                                <form method="POST"
                                      action="{{ route('admin.resume-reviews.assign', $review) }}"
                                      class="rr-assign-form">
                                    @csrf

                                    <select name="mentor_id" required class="rr-select">
                                        <option value="">Select mentor</option>
                                        @foreach($mentors as $mentor)
                                            <option value="{{ $mentor->id }}" @selected($review->mentor_id == $mentor->id)>
                                                {{ $mentor->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit" class="rr-btn rr-btn-primary">Assign</button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="rr-empty">
                                    <div class="rr-empty-icon"><i class="fa-regular fa-file-lines"></i></div>
                                    <h4 class="rr-empty-title">No resumes submitted yet</h4>
                                    <p class="rr-empty-text">Uploaded resumes will appear here.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reviews->hasPages())
            <div class="rr-pagination">
                {{ $reviews->links('vendor.pagination.admin') }}
            </div>
        @endif

    </div>

    {{-- =========================================================
         SECTION 2: SUBMITTED MENTOR REVIEWS (VIEW ONLY)
    ========================================================= --}}
    <div class="rr-card">

        <div class="rr-card-head">
            <div>
                <h3 class="rr-card-title"><i class="fa-solid fa-clipboard-check"></i> Submitted Mentor Reviews</h3>
                <p class="rr-card-sub">Feedback submitted by mentors. Already visible to students and employees.</p>
            </div>

            <span class="rr-count">
                <i class="fa-solid fa-circle-check"></i>
                {{ $submittedReviews->total() }} Reviewed
            </span>
        </div>

        <div class="rr-card-body">

            <div class="rr-confirm-list">

                @forelse($submittedReviews as $review)

                    @php
                        $studentName = $review->student->name ?? 'Unknown Student';
                        $mentorName  = $review->mentor->name ?? 'Unknown Mentor';
                    @endphp

                    <div class="rr-confirm">

                        {{-- Top --}}
                        <div class="rr-confirm-top">
                            <div class="rr-confirm-student">
                                <span class="rr-avatar">{{ strtoupper(substr($studentName, 0, 1)) }}</span>
                                <div>
                                    <h4 class="rr-confirm-name">{{ $studentName }}</h4>
                                    <p class="rr-confirm-mentor">Mentor: <strong>{{ $mentorName }}</strong></p>
                                </div>
                            </div>

                            <span class="rr-status rr-status-success">
                                <i class="fa-solid fa-circle-check"></i>
                                Reviewed{{ $review->reviewed_at ? ' · ' . $review->reviewed_at->format('d M Y') : '' }}
                            </span>
                        </div>

                        {{-- Ratings --}}
                        <div class="rr-ratings">
                            <div class="rr-rating">
                                <span class="rr-rating-label">Overall Rating</span>
                                <div class="rr-rating-value">{{ $review->overall_rating ?? '-' }}<small>/5</small></div>
                            </div>
                            <div class="rr-rating">
                                <span class="rr-rating-label">Resume Quality</span>
                                <div class="rr-rating-value">{{ $review->resume_quality ?? '-' }}<small>/5</small></div>
                            </div>
                            <div class="rr-rating">
                                <span class="rr-rating-label">Relevance</span>
                                <div class="rr-rating-value">{{ $review->relevance ?? '-' }}<small>/5</small></div>
                            </div>
                            <div class="rr-rating">
                                <span class="rr-rating-label">Presentation</span>
                                <div class="rr-rating-value">{{ $review->presentation ?? '-' }}<small>/5</small></div>
                            </div>
                        </div>

                        @if($review->strengths)
                            <div class="rr-note rr-note-green">
                                <h5 class="rr-note-title"><i class="fa-solid fa-circle-check"></i> Strengths</h5>
                                <p>{{ $review->strengths }}</p>
                            </div>
                        @endif

                        @if($review->areas_to_improve)
                            <div class="rr-note rr-note-red">
                                <h5 class="rr-note-title"><i class="fa-solid fa-triangle-exclamation"></i> Areas to Improve</h5>
                                <p>{{ $review->areas_to_improve }}</p>
                            </div>
                        @endif

                        @if($review->additional_comments)
                            <div class="rr-note rr-note-blue">
                                <h5 class="rr-note-title"><i class="fa-regular fa-comment-dots"></i> Additional Comments</h5>
                                <p>{{ $review->additional_comments }}</p>
                            </div>
                        @endif

                        @if($review->resume_url)
                            <div class="rr-confirm-actions">
                                <a href="{{ $review->resume_url }}" target="_blank" rel="noopener" class="rr-btn rr-btn-outline">
                                    <i class="fa-regular fa-eye"></i> View Resume
                                </a>
                            </div>
                        @endif

                    </div>

                @empty

                    <div class="rr-empty">
                        <div class="rr-empty-icon"><i class="fa-regular fa-clipboard"></i></div>
                        <h4 class="rr-empty-title">No Submitted Reviews Yet</h4>
                        <p class="rr-empty-text">Mentor feedback will appear here once it is submitted.</p>
                    </div>

                @endforelse

            </div>

            @if($submittedReviews->hasPages())
                <div class="rr-pagination">
                    {{ $submittedReviews->links('vendor.pagination.admin') }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection