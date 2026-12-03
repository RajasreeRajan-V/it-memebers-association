<?php

namespace App\Observers;

use App\Models\AdminConfirmation;
use App\Models\ResumeReview;
use App\Services\EmployeeNotifier as N;

/**
 * Admin approves / rejects a resume review the mentor submitted
 * -> notify the MENTOR who requested the confirmation.
 */
class AdminConfirmationObserver
{
    public function updated(AdminConfirmation $c): void
    {
        if (!$c->wasChanged('status')
            || $c->confirmable_type !== ResumeReview::class
            || !in_array($c->status, ['approved', 'rejected'], true)
            || !$c->requested_by) {
            return;
        }

        $review = ResumeReview::with('student')->find($c->confirmable_id);
        $student = $review?->student?->name ?? 'the student';

        // ADJUST: whichever column your table uses for the admin's note
        $note = $c->admin_notes ?? $c->notes ?? $c->remarks ?? $c->reason ?? null;

        $url = N::link((int) $c->requested_by, 'mentor.resume-review.show', ['review' => $c->confirmable_id]);
        $key = "resume_confirmation:{$c->id}:{$c->status}";

        if ($c->status === 'approved') {
            N::send((int) $c->requested_by, 'resume', 'resume_review_approved',
                'Resume review approved',
                "The admin approved your review for {$student}. It is now visible to the student.", $url, $key);
        } else {
            N::send((int) $c->requested_by, 'resume', 'resume_review_rejected',
                'Resume review rejected',
                "The admin rejected your review for {$student}." . ($note ? " Note: {$note}" : ''), $url, $key);
        }
    }
}
