<?php

namespace App\Observers;

use App\Models\TrainingEnrollment;   // ADJUST if your enrollment model has another name
use App\Services\EmployeeNotifier as N;

/** A student/employee enrolls in a mentor's training -> notify the MENTOR. */
class TrainingEnrollmentObserver
{
    public function created(TrainingEnrollment $e): void
    {
        $training = $e->training;
        if (!$training || !$training->mentor_id) {
            return;
        }

        $learnerId = $e->student_id ?? $e->user_id ?? null;   // ADJUST if your column differs
        $name      = $e->student->name ?? $e->user->name ?? 'Someone';
        $who       = N::roleOf($learnerId) === 'employee' ? 'an employee' : 'a student';

        N::send(
            (int) $training->mentor_id,
            'trainings',
            'training_enrollment',
            'New training enrollment',
            "{$name} ({$who}) enrolled in \"{$training->title}\".",
            N::link((int) $training->mentor_id, 'mentor.trainings.show', ['training' => $training->id]),
            "training_enroll:{$e->id}:created"
        );
    }
}
