@extends('layouts.app')

@section('content')

<style>
/* =========================================================
   RESUME REVIEW DETAILS - RESPONSIVE ONLY
   Existing Laravel/Blade content and logic unchanged.
   ========================================================= */

.mentor-card {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    margin: 0 auto 20px;
    padding: 24px;
    border-radius: 14px;
    overflow: hidden;
}

.mentor-card *,
.mentor-card *::before,
.mentor-card *::after {
    box-sizing: border-box;
}

.mentor-card h3,
.mentor-card h4,
.mentor-card p {
    overflow-wrap: anywhere;
    word-break: break-word;
}

.mentor-card .btn {
    max-width: 100%;
    white-space: normal;
    overflow-wrap: anywhere;
}

.mentor-card form {
    width: 100%;
    max-width: 100%;
}

.mentor-card .form-group {
    width: 100%;
    margin-bottom: 18px;
}

.mentor-card label {
    display: block;
    width: 100%;
    margin-bottom: 8px;
    line-height: 1.4;
}

.mentor-card input[type="number"],
.mentor-card textarea {
    display: block;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    font-size: 16px;
    line-height: 1.5;
    padding: 11px 13px;
    border-radius: 8px;
    box-sizing: border-box;
}

.mentor-card textarea {
    min-height: 120px;
    resize: vertical;
}

.mentor-card button[type="submit"] {
    max-width: 100%;
}

/* Tablet */
@media (max-width: 991px) {
    .mentor-card {
        padding: 20px;
        margin-bottom: 16px;
    }
}

/* Mobile */
@media (max-width: 767px) {
    .mentor-card {
        width: 100%;
        margin-bottom: 14px;
        padding: 18px 16px;
        border-radius: 12px;
    }

    .mentor-card h3 {
        font-size: 22px;
        line-height: 1.3;
        margin-bottom: 12px;
    }

    .mentor-card h4 {
        font-size: 19px;
        line-height: 1.35;
        margin-bottom: 16px;
    }

    .mentor-card p {
        margin-bottom: 0;
    }

    .mentor-card .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 44px;
        padding: 10px 14px;
        text-align: center;
    }

    .mentor-card form {
        width: 100%;
    }

    .mentor-card .form-group {
        margin-bottom: 15px;
    }

    .mentor-card input[type="number"],
    .mentor-card textarea {
        width: 100%;
        font-size: 16px;
    }

    .mentor-card textarea {
        min-height: 130px;
    }

    .mentor-card button[type="submit"] {
        width: 100%;
        min-height: 44px;
        padding: 10px 16px;
    }
}

/* Small phones */
@media (max-width: 480px) {
    .mentor-card {
        padding: 15px 13px;
        border-radius: 10px;
    }

    .mentor-card h3 {
        font-size: 20px;
    }

    .mentor-card h4 {
        font-size: 18px;
    }

    .mentor-card .btn,
    .mentor-card button[type="submit"] {
        width: 100%;
    }
}

/* Very small phones */
@media (max-width: 360px) {
    .mentor-card {
        padding: 13px 11px;
    }

    .mentor-card h3 {
        font-size: 19px;
    }

    .mentor-card h4 {
        font-size: 17px;
    }
}

/* iPhone Safari: prevent automatic zoom when focusing form controls. */
@supports (-webkit-touch-callout: none) {
    .mentor-card input,
    .mentor-card textarea,
    .mentor-card select {
        font-size: 16px !important;
    }
}

/* iPhone Safari: keep search fields at 16px so focusing does not auto-zoom. */
@media screen and (max-width: 767px) {
    input[type="search"],
    input[name="q"],
    .rr-search input,
    .form-control[type="search"],
    .form-control[name="q"] {
        font-size: 16px !important;
    }
}

@supports (-webkit-touch-callout: none) {
    input[type="search"],
    input[name="q"],
    .rr-search input,
    .form-control[type="search"],
    .form-control[name="q"] {
        font-size: 16px !important;
        -webkit-text-size-adjust: 100%;
    }
}

</style>

<div class="mentor-card">
    <h3>{{ $review->student->name }}</h3>
    <p><a class="btn btn-outline" href="{{ asset('storage/' . $review->resume_path) }}" target="_blank">
        <i class="fa-solid fa-file-pdf"></i> View Resume
    </a></p>
</div>

<div class="mentor-card">
    <h4>Submit Feedback</h4>
    <form method="POST" action="{{ route('mentor.resume-reviews.submit', $review) }}">
        @csrf
        <div class="form-group">
            <label>ATS Score (0-100)</label>
            <input type="number" name="ats_score" min="0" max="100" value="{{ $review->ats_score }}" required>
        </div>
        <div class="form-group">
            <label>Comments</label>
            <textarea name="comments" rows="5" required>{{ $review->comments }}</textarea>
        </div>
        <button class="btn btn-primary" type="submit">Submit Review</button>
    </form>
</div>
@endsection
