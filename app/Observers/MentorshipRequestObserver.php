<?php

namespace App\Observers;

use App\Models\MentorshipRequest;
use App\Services\EmployeeNotifier as N;

class MentorshipRequestObserver
{
    /** NEW: a student or employee asks a mentor for mentorship -> notify the MENTOR. */
    public function created(MentorshipRequest $r): void
    {
        if (!$r->mentor_id) {
            return;
        }

        $menteeId = $r->student_id ?? $r->mentee_id ?? null;
        $name     = $r->student->name ?? 'Someone';
        $who      = N::roleOf($menteeId) === 'employee' ? 'an employee' : 'a student';

        N::send(
            (int) $r->mentor_id,
            'mentorship',
            'mentorship_request_received',
            'New mentorship request',
            "{$name} ({$who}) sent you a mentorship request.",
            N::link((int) $r->mentor_id, 'mentor.mentees'),
            "mentorship_request:{$r->id}:received"
        );
    }

    public function updated(MentorshipRequest $r): void
    {
        // The UI filters use "declined"; accept both spellings.
        $acceptedStatuses = ['accepted'];
        $declinedStatuses = ['rejected', 'declined'];

        if (
            !$r->wasChanged('status')
            || !in_array($r->status, array_merge($acceptedStatuses, $declinedStatuses), true)
        ) {
            return;
        }

        // The person who should be notified is the student/mentee who made the request.
        $recipientId = $r->student_id
            ?? $r->student?->id
            ?? $r->mentee_id;

        if (!$recipientId) {
            logger()->warning('MentorshipRequest notification skipped: no recipient id', [
                'mentorship_request_id' => $r->id,
                'status'                => $r->status,
            ]);
            return;
        }

        $mentor   = $r->mentor->name ?? $r->mentor->user->name ?? 'Your mentor';
        $accepted = in_array($r->status, $acceptedStatuses, true);

        N::send(
            (int) $recipientId,
            'mentorship',
            $accepted ? 'mentorship_accepted' : 'mentorship_declined',
            $accepted ? 'Mentorship request accepted' : 'Mentorship request declined',
            $accepted
                ? "{$mentor} accepted your mentorship request."
                : "{$mentor} declined your mentorship request.",
            N::link((int) $recipientId, 'mentorship.index'),
            "mentorship_request:{$r->id}:" . ($accepted ? 'accepted' : 'declined')
        );
    }
}
