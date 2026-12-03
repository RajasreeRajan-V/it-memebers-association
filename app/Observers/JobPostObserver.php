<?php

namespace App\Observers;

use App\Models\JobPost;
use App\Services\EmployeeNotifier as N;


class JobPostObserver
{
    public function created(JobPost $job): void
    {
        $this->notifyUsers($job);
    }

    public function updated(JobPost $job): void
    {
        if ($job->wasChanged('is_active')) {
            $this->notifyUsers($job);
        }
    }

    private function notifyUsers(JobPost $job): void
    {
        if (!$job->is_active || $job->status === 'closed') {
            return;
        }

        $company = $job->startupProfile->startup_name
            ?? $job->employer->name
            ?? 'a company';

        $type = ucwords(str_replace('-', ' ', (string) $job->employment_type));

        N::broadcast(
            ['employee', 'student'],
            'jobs',
            'job_published',
            'New job posted',
            "New job posted: {$job->title} at {$company} ({$type}).",
            'jobs.show',
            ['job' => $job->id],
            "job:{$job->id}:published",
            ['job_id' => $job->id]
        );
    }
}
