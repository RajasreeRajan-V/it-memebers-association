<?php

namespace App\Observers;

use App\Models\InternshipApplication;
use App\Services\EmployeeNotifier as N;

/** Employer selects / rejects / completes a student's internship application. */
class InternshipApplicationObserver
{
    public function updated(InternshipApplication $a): void
    {
        if (!$a->wasChanged('status')) {
            return;
        }

        $studentId = $a->student_id ?? $a->user_id ?? null;   // ADJUST if your column differs
        if (!$studentId) {
            return;
        }

        $internship = $a->internship;
        $title      = $internship->title ?? 'your internship';
        $company    = $internship?->startupProfile?->startup_name
            ?? $internship?->employer?->name
            ?? 'the company';

        switch ($a->status) {
            case InternshipApplication::STATUS_SELECTED:
                N::send(
                    (int) $studentId, 'internships', 'internship_selected',
                    'You have been selected!',
                    "Congratulations! {$company} selected you for the internship \"{$title}\".",
                    N::link((int) $studentId, 'internships.mine'),
                    "internship_app:{$a->id}:selected"
                );
                break;

            case InternshipApplication::STATUS_REJECTED:
                N::send(
                    (int) $studentId, 'internships', 'internship_rejected',
                    'Internship application update',
                    "Your application for \"{$title}\" at {$company} was not selected this time. Keep applying!",
                    N::link((int) $studentId, 'internships.mine'),
                    "internship_app:{$a->id}:rejected"
                );
                break;

            case InternshipApplication::STATUS_COMPLETED:
                N::send(
                    (int) $studentId, 'internships', 'internship_completed',
                    'Internship completed',
                    "{$company} marked your internship \"{$title}\" as completed.",
                    N::link((int) $studentId, 'internships.mine'),
                    "internship_app:{$a->id}:completed"
                );
                break;
        }
    }
}