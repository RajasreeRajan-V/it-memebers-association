<?php

namespace App\Observers;

use App\Models\Training;
use App\Services\EmployeeNotifier as N;

/**
 * Training posted by a mentor.
 *  - Admin approves / rejects / publishes / unpublishes -> notify the MENTOR
 *  - Approved / published                               -> notify students + employees
 */
class TrainingObserver
{
    public function saved(Training $t): void
    {
        $this->notifyMentor($t);
        $this->notifyLearners($t);
    }

    private function notifyMentor(Training $t): void
    {
        if (!$t->mentor_id || !$t->wasChanged('status')) {
            return;
        }

        $url = N::link((int) $t->mentor_id, 'mentor.trainings.show', ['training' => $t->id]);
        $key = "training:{$t->id}:mentor:{$t->status}:" . optional($t->updated_at)->timestamp;

        // Unpublish = published -> approved, and the controller clears published_at.
        $unpublished = $t->status === Training::STATUS_APPROVED
            && $t->wasChanged('published_at')
            && $t->published_at === null;

        if ($unpublished) {
            N::send((int) $t->mentor_id, 'trainings', 'training_unpublished',
                'Training unpublished',
                "Your training \"{$t->title}\" was taken off the student catalogue by the admin.", $url, $key);
            return;
        }

        match ($t->status) {
            Training::STATUS_APPROVED => N::send((int) $t->mentor_id, 'trainings', 'training_approved',
                'Training approved',
                "Your training \"{$t->title}\" was approved. The admin will publish it soon.", $url, $key),

            Training::STATUS_REJECTED => N::send((int) $t->mentor_id, 'trainings', 'training_rejected',
                'Training rejected',
                "Your training \"{$t->title}\" was rejected." .
                ($t->rejection_reason ? " Reason: {$t->rejection_reason}" : ''), $url, $key),

            Training::STATUS_PUBLISHED => N::send((int) $t->mentor_id, 'trainings', 'training_published_mentor',
                'Training published',
                "Your training \"{$t->title}\" is now live for students.", $url, $key),

            default => null,   // draft / pending = the mentor's own actions
        };
    }

    private function notifyLearners(Training $t): void
    {
        if (!in_array($t->status, [Training::STATUS_APPROVED, Training::STATUS_PUBLISHED], true)) {
            return;
        }

        N::broadcast(
            ['employee', 'student'],
            'trainings',
            'training_published',
            'New training available',
            "New training: {$t->title}.",
            'trainings.show',
            ['training' => $t->id],
            "training:{$t->id}:published",
            ['training_id' => $t->id]
        );
    }
}
