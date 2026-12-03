<?php

namespace App\Observers;

use App\Models\Workshop;
use App\Models\WorkshopSubmission;
use App\Services\EmployeeNotifier as N;

/**
 *  - Participant submits work   -> notify the MENTOR
 *  - Mentor evaluates           -> notify the PARTICIPANT
 */
class WorkshopSubmissionObserver
{
    public function created(WorkshopSubmission $s): void
    {
        $w = Workshop::find($s->workshop_id);
        if (!$w || !$w->mentor_id) {
            return;
        }

        $name = $this->member($s)?->name ?? 'A participant';

        N::send((int) $w->mentor_id, 'workshops', 'workshop_submission',
            'New workshop submission',
            "{$name} submitted work for \"{$w->title}\".",
            N::link((int) $w->mentor_id, 'mentor.workshop.participants', ['workshop' => $w->id]),
            "workshop_sub:{$s->id}:created");
    }

    public function updated(WorkshopSubmission $s): void
    {
        if (!$s->wasChanged('reviewed_at') || !in_array($s->status, ['reviewed', 'needs_changes'], true)) {
            return;
        }

        $uid = $this->memberId($s);
        $w   = Workshop::find($s->workshop_id);
        if (!$uid || !$w) {
            return;
        }

        $stamp = optional($s->reviewed_at)->timestamp;
        $url   = N::link($uid, 'workshops.show', ['workshop' => $w->id]);

        if ($s->status === 'reviewed') {
            N::send($uid, 'workshops', 'workshop_reviewed', 'Submission reviewed',
                "Your submission for \"{$w->title}\" was reviewed" .
                ($s->score !== null ? " (score {$s->score}/100)" : '') . '.' .
                ($s->mentor_remarks ? " Remarks: {$s->mentor_remarks}" : ''),
                $url, "workshop_sub:{$s->id}:reviewed:{$stamp}");
            return;
        }

        N::send($uid, 'workshops', 'workshop_changes', 'Changes requested',
            "The mentor asked for changes on your submission for \"{$w->title}\"." .
            ($s->mentor_remarks ? " Remarks: {$s->mentor_remarks}" : ''),
            $url, "workshop_sub:{$s->id}:changes:{$stamp}");
    }

    private function memberId(WorkshopSubmission $s): ?int
    {
        $id = $s->member_id ?? $s->registration->member_id ?? null;
        return $id ? (int) $id : null;
    }

    private function member(WorkshopSubmission $s)
    {
        return $s->member ?? $s->registration->member ?? null;
    }
}
