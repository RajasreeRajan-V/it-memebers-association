<?php

namespace App\Observers;

use App\Models\Workshop;
use App\Models\WorkshopQuestion;
use App\Services\EmployeeNotifier as N;

/**
 *  - Participant asks a question  -> notify the MENTOR
 *  - Mentor answers               -> notify the PARTICIPANT
 */
class WorkshopQuestionObserver
{
    public function created(WorkshopQuestion $q): void
    {
        $w = Workshop::find($q->workshop_id);
        if (!$w || !$w->mentor_id) {
            return;
        }

        $name = $q->member->name ?? 'A participant';

        N::send((int) $w->mentor_id, 'workshops', 'workshop_question',
            'New workshop question',
            "{$name} asked a question in \"{$w->title}\".",
            N::link((int) $w->mentor_id, 'mentor.workshop.show', ['workshop' => $w->id]),
            "workshop_q:{$q->id}:created");
    }

    public function updated(WorkshopQuestion $q): void
    {
        if (!$q->wasChanged('answered_at') || !$q->answer || !$q->member_id) {
            return;
        }

        $w = Workshop::find($q->workshop_id);
        if (!$w) {
            return;
        }

        N::send((int) $q->member_id, 'workshops', 'workshop_answer',
            'Your question was answered',
            "The mentor answered your question in \"{$w->title}\".",
            N::link((int) $q->member_id, 'workshops.show', ['workshop' => $w->id]),
            "workshop_q:{$q->id}:answered:" . optional($q->answered_at)->timestamp);
    }
}
