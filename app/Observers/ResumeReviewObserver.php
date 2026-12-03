<?php

namespace App\Observers;

use App\Models\ResumeReview;
use App\Services\EmployeeNotifier as N;

/** Resume review progress (students, employees and the mentor). */
class ResumeReviewObserver
{
    /** A review created with a mentor already set -> notify the MENTOR. */
    public function created(ResumeReview $r): void
    {
        $this->notifyMentorOfAssignment($r);
    }

    public function updated(ResumeReview $r): void
    {
        // Admin assigns the resume to a mentor -> notify the MENTOR
        if ($r->wasChanged('mentor_id')) {
            $this->notifyMentorOfAssignment($r);
        }

        if (!$r->wasChanged('status') || !$r->student_id) {
            return;
        }

        $url = N::link($r->student_id, 'resume-reviews.index');

        match ($r->status) {
            'in_review' => N::send($r->student_id, 'resume', 'resume_accepted', 'Resume review accepted',
                'A mentor accepted your resume review request.', $url, "resume:{$r->id}:accepted"),

            'declined', 'rejected' => N::send($r->student_id, 'resume', 'resume_declined', 'Resume review declined',
                'A mentor declined your resume review request. You can request another mentor.', $url, "resume:{$r->id}:declined"),

            // 'completed' is set only AFTER admin approval
            'completed' => N::send($r->student_id, 'resume', 'resume_completed', 'Resume review complete',
                "Your resume review is complete. View your mentor's feedback.", $url, "resume:{$r->id}:completed"),

            default => null,
        };
    }

    private function notifyMentorOfAssignment(ResumeReview $r): void
    {
        if (!$r->mentor_id) {
            return;
        }

        $name = $r->student->name ?? 'Someone';
        $who  = N::roleOf($r->student_id) === 'employee' ? 'an employee' : 'a student';

        N::send(
            (int) $r->mentor_id,
            'resume',
            'resume_request_received',
            'New resume review request',
            "{$name} ({$who}) has a resume waiting for your review.",
            N::link((int) $r->mentor_id, 'mentor.resume-review.show', ['review' => $r->id]),
            // mentor id in the key: reassigning to another mentor notifies that mentor too
            "resume:{$r->id}:received:{$r->mentor_id}"
        );
    }
}
