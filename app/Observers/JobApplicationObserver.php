<?php

namespace App\Observers;

use App\Models\JobApplication;
use App\Services\EmployeeNotifier as N;

class JobApplicationObserver
{
    public function updated(JobApplication $a): void
    {
        // Fire ONLY when status/sub_status truly changed
        if (!$a->wasChanged(['status', 'sub_status'])) {
            return;
        }

        $title = $a->jobPost->title ?? 'the job';

        if ($a->status === JobApplication::STATUS_HIRED) {
            $type = 'hired';
            $head = 'You have been selected';
            $msg  = "Congratulations! You've been selected for {$title}.";
            $url  = N::url('employee.jobs.hired', [], '/jobs/hired');

        } elseif ($a->status === JobApplication::STATUS_REJECTED) {
            $type = 'rejected';
            $head = 'Application update';
            $msg  = "Your application for {$title} has been updated. Unfortunately, you were not selected.";
            $url  = N::url('employee.jobs.applied', [], '/jobs/applied');

        } elseif ($a->status === JobApplication::STATUS_IN_PROGRESS
                  && $a->sub_status === JobApplication::SUB_SHORTLISTED) {
            $type = 'shortlisted';
            $head = 'You have been shortlisted';
            $msg  = "Congratulations! You've been shortlisted for {$title}.";
            $url  = N::url('employee.jobs.inProgress', [], '/jobs/in-progress');

        } else {
            return;
        }

        // Same key => repeated saves never duplicate
        N::send(
            $a->user_id,
            'applications',
            "application_{$type}",
            $head,
            $msg,
            $url,
            "application:{$a->id}:{$type}",
            ['application_id' => $a->id]
        );
    }
}