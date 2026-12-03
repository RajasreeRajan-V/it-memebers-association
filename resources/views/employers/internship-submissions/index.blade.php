@extends('layouts.app')

@section('title', $task->title . ' - Submissions')

@section('content')

<style>
    :root {
        --blue: #3376F2;
        --blue-dark: #245ed1;
        --navy: #0f172a;
        --text: #172033;
        --muted: #64748b;
        --border: #e2e8f0;
        --bg: #f8fafc;
        --green: #16a34a;
        --orange: #d97706;
        --red: #dc2626;
    }

    .submission-page {
        min-height: 100vh;
        background: var(--bg);
        padding: 30px 0 60px;
    }

    .submission-container {
        max-width: 1100px;
        margin: auto;
        padding: 0 20px;
    }

    /* =========================================================
       DEBUG BOX
    ========================================================= */
    .debug-box {
        background: #fff7ed;
        border: 1px solid #fdba74;
        color: #9a3412;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.7;
    }

    .debug-box strong {
        color: #7c2d12;
    }

    /* =========================================================
       HEADER
    ========================================================= */
    .header {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 20px;
    }

    .back {
        color: var(--blue);
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .back:hover {
        text-decoration: underline;
    }

    .header h1 {
        margin: 14px 0 7px;
        color: var(--navy);
        font-size: 25px;
    }

    .header p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    /* =========================================================
       ALERTS
    ========================================================= */
    .success {
        background: #ecfdf3;
        border: 1px solid #bbf7d0;
        color: #166534;
        padding: 13px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .error-box {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #be123c;
        padding: 13px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    /* =========================================================
       SUBMISSION CARD
    ========================================================= */
    .submission-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 15px;
    }

    .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .avatar {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 50%;
        background: #eef4ff;
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        overflow: hidden;
    }

    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .student-info h3 {
        margin: 0 0 3px;
        color: var(--navy);
        font-size: 16px;
    }

    .student-info span {
        color: var(--muted);
        font-size: 12px;
    }

    /* =========================================================
       STATUS
    ========================================================= */
    .status {
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-submitted {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-completed {
        background: #ecfdf3;
        color: #15803d;
    }

    .status-changes_requested {
        background: #fff1f2;
        color: #be123c;
    }

    /* =========================================================
       CONTENT
    ========================================================= */
    .submission-content {
        margin-top: 20px;
        border-top: 1px solid var(--border);
        padding-top: 18px;
    }

    .label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .content-box {
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 13px;
        color: var(--text);
        font-size: 14px;
        line-height: 1.6;
        white-space: pre-wrap;
        margin-bottom: 15px;
    }

    .submission-link {
        color: var(--blue);
        font-weight: 600;
        text-decoration: none;
        word-break: break-all;
    }

    .submission-link:hover {
        text-decoration: underline;
    }

    /* =========================================================
       FILE
    ========================================================= */
    .file-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 15px;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .file-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 10px;
        background: #eef4ff;
        color: var(--blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .file-name {
        color: var(--text);
        font-size: 13px;
        font-weight: 600;
        word-break: break-all;
    }

    .file-path {
        color: var(--muted);
        font-size: 11px;
        margin-top: 3px;
        word-break: break-all;
    }

    .file-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .file-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 12px;
        border-radius: 8px;
        background: var(--blue);
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .file-btn:hover {
        background: var(--blue-dark);
        color: #fff;
    }

    .file-btn.secondary {
        background: #fff;
        color: var(--blue);
        border: 1px solid #cbd5e1;
    }

    .file-btn.secondary:hover {
        background: #eef4ff;
    }

    .file-missing {
        color: var(--red);
        font-size: 12px;
        font-weight: 600;
    }

    /* =========================================================
       FEEDBACK
    ========================================================= */
    .feedback {
        background: #fffaf0;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 12px;
        color: #92400e;
        font-size: 13px;
        margin-bottom: 15px;
    }

    /* =========================================================
       ACTIONS
    ========================================================= */
    .actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 15px;
    }

    .btn {
        border: 0;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-success {
        background: #16a34a;
        color: white;
    }

    .btn-success:hover {
        background: #15803d;
    }

    .btn-warning {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .btn-warning:hover {
        background: #ffedd5;
    }

    /* =========================================================
       EMPTY
    ========================================================= */
    .empty {
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 15px;
        padding: 55px;
        text-align: center;
        color: var(--muted);
    }

    .empty h3 {
        color: var(--navy);
        margin-bottom: 8px;
    }

    /* =========================================================
       REVIEW
    ========================================================= */
    .review-box {
        display: none;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid var(--border);
    }

    .review-box.show {
        display: block;
    }

    textarea {
        width: 100%;
        box-sizing: border-box;
        min-height: 90px;
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 11px;
        resize: vertical;
        font-size: 13px;
        font-family: inherit;
    }

    textarea:focus {
        outline: none;
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.08);
    }

    .review-buttons {
        display: flex;
        gap: 8px;
        margin-top: 9px;
    }

    /* =========================================================
       MOBILE
    ========================================================= */
    @media (max-width: 700px) {

        .submission-page {
            padding: 20px 0 40px;
        }

        .submission-container {
            padding: 0 12px;
        }

        .student-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .file-box {
            align-items: flex-start;
            flex-direction: column;
        }

        .file-actions {
            width: 100%;
        }

        .file-btn {
            flex: 1;
        }

        .debug-box {
            font-size: 12px;
        }
    }
</style>


<div class="submission-page">

    <div class="submission-container">

        {{-- =====================================================
             DEBUG INFORMATION
        ====================================================== --}}

        <div class="debug-box">

            <strong>DEBUG INFORMATION</strong>

            <br>

            Internship ID:
            <strong>{{ $internship->id }}</strong>

            &nbsp; | &nbsp;

            Task ID:
            <strong>{{ $task->id }}</strong>

            &nbsp; | &nbsp;

            Submission Count:
            <strong>{{ $submissions->count() }}</strong>

        </div>


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <div class="header">

            <a href="{{ route('employer.internships.modules.tasks.index', [$internship, $module]) }}"
               class="back">

                ← Back to Tasks

            </a>

            <h1>
                {{ $task->title }}
            </h1>

            <p>

                {{ $module->title }}

                ·

                {{ $internship->title }}

            </p>

        </div>


        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}

        @if(session('success'))

            <div class="success">

                {{ session('success') }}

            </div>

        @endif


        {{-- =====================================================
             VALIDATION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="error-box">

                @foreach($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif


        {{-- =====================================================
             SUBMISSIONS
        ====================================================== --}}

        @forelse($submissions as $submission)

            <div class="submission-card">

                {{-- =================================================
                     STUDENT HEADER
                ================================================== --}}

                <div class="student-header">

                    <div class="student-info">

                        <div class="avatar">

                            {{ strtoupper(substr($submission->student->name ?? 'S', 0, 1)) }}

                        </div>

                        <div>

                            <h3>

                                {{ $submission->student->name ?? 'Student' }}

                            </h3>

                            <span>

                                Submitted

                                @if($submission->submitted_at)

                                    {{ $submission->submitted_at->format('d M Y, h:i A') }}

                                @else

                                    recently

                                @endif

                            </span>

                        </div>

                    </div>


                    {{-- STATUS --}}

                    <span class="status status-{{ $submission->status }}">

                        {{ ucwords(str_replace('_', ' ', $submission->status)) }}

                    </span>

                </div>


                {{-- =================================================
                     SUBMISSION CONTENT
                ================================================== --}}

                <div class="submission-content">


                    {{-- =================================================
                         TEXT RESPONSE
                    ================================================== --}}

                    @if(!empty($submission->submission_text))

                        <div class="label">
                            Student Response
                        </div>

                        <div class="content-box">

                            {{ $submission->submission_text }}

                        </div>

                    @endif


                    {{-- =================================================
                         SUBMITTED URL
                    ================================================== --}}

                    @if(!empty($submission->submission_url))

                        <div class="label">
                            Submitted Link
                        </div>

                        <div class="content-box">

                            <a href="{{ $submission->submission_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="submission-link">

                                {{ $submission->submission_url }}

                            </a>

                        </div>

                    @endif


                    {{-- =================================================
                         UPLOADED FILE
                    ================================================== --}}

                    @if(!empty($submission->file_path))

                        @php

                            $filePath = $submission->file_path;

                            $publicDisk = \Illuminate\Support\Facades\Storage::disk('public');

                            $fileExists = $publicDisk->exists($filePath);

                            $fileUrl = $publicDisk->url($filePath);

                            $fileName = basename($filePath);

                        @endphp


                        <div class="label">

                            Uploaded File

                        </div>


                        <div class="file-box">

                            <div class="file-info">

                                <div class="file-icon">

                                    📄

                                </div>

                                <div>

                                    <div class="file-name">

                                        {{ $fileName }}

                                    </div>

                                    <div class="file-path">

                                        {{ $filePath }}

                                    </div>

                                </div>

                            </div>


                            @if($fileExists)

                                <div class="file-actions">

                                    {{-- VIEW FILE --}}

                                    <a href="{{ $fileUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="file-btn">

                                        View File

                                    </a>


                                    {{-- DOWNLOAD FILE --}}

                                    <a href="{{ $fileUrl }}"
                                       download
                                       class="file-btn secondary">

                                        Download

                                    </a>

                                </div>

                            @else

                                <div class="file-missing">

                                    File not found on server

                                </div>

                            @endif

                        </div>

                    @endif


                    {{-- =================================================
                         NO CONTENT FALLBACK
                    ================================================== --}}

                    @if(
                        empty($submission->submission_text) &&
                        empty($submission->submission_url) &&
                        empty($submission->file_path)
                    )

                        <div class="content-box">

                            No submission content was provided.

                        </div>

                    @endif


                    {{-- =================================================
                         EMPLOYER FEEDBACK
                    ================================================== --}}

                    @if(!empty($submission->employer_feedback))

                        <div class="feedback">

                            <strong>
                                Employer Feedback:
                            </strong>

                            <br>

                            {{ $submission->employer_feedback }}

                        </div>

                    @endif


                    {{-- =================================================
                         REVIEW ACTIONS
                    ================================================== --}}

                    @if($submission->status !== 'completed')

                        <div class="actions">

                            <button
                                type="button"
                                class="btn btn-success"
                                onclick="showReview({{ $submission->id }}, 'complete')">

                                ✓ Mark Completed

                            </button>


                            <button
                                type="button"
                                class="btn btn-warning"
                                onclick="showReview({{ $submission->id }}, 'request_changes')">

                                Request Changes

                            </button>

                        </div>


                        {{-- =================================================
                             REVIEW FORM
                        ================================================== --}}

                        <div
                            class="review-box"
                            id="review{{ $submission->id }}">

                            <form
                                method="POST"
                                action="{{ route('employer.submissions.review', $submission) }}">

                                @csrf

                                @method('PATCH')


                                <input
                                    type="hidden"
                                    name="action"
                                    id="action{{ $submission->id }}"
                                    value="complete">


                                <div class="label">

                                    Feedback

                                </div>


                                <textarea
                                    name="feedback"
                                    placeholder="Write feedback for the student..."></textarea>


                                <div class="review-buttons">

                                    <button
                                        type="submit"
                                        class="btn btn-success"
                                        id="submitReview{{ $submission->id }}">

                                        Mark Completed

                                    </button>


                                    <button
                                        type="button"
                                        class="btn btn-warning"
                                        onclick="hideReview({{ $submission->id }})">

                                        Cancel

                                    </button>

                                </div>

                            </form>

                        </div>

                    @endif

                </div>

            </div>

        @empty

            {{-- =====================================================
                 NO SUBMISSIONS
            ====================================================== --}}

            <div class="empty">

                <h3>
                    No submissions yet
                </h3>

                <p>
                    Students have not submitted this task yet.
                </p>

            </div>

        @endforelse

    </div>

</div>


<script>

function showReview(id, action)
{
    const box = document.getElementById('review' + id);
    const actionInput = document.getElementById('action' + id);
    const button = document.getElementById('submitReview' + id);

    if (!box || !actionInput || !button) {
        return;
    }

    actionInput.value = action;

    if (action === 'complete') {

        button.textContent = 'Mark Completed';

        button.className = 'btn btn-success';

    } else {

        button.textContent = 'Request Changes';

        button.className = 'btn btn-warning';

    }

    box.classList.add('show');

    box.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}


function hideReview(id)
{
    const box = document.getElementById('review' + id);

    if (!box) {
        return;
    }

    box.classList.remove('show');
}

</script>

@endsection