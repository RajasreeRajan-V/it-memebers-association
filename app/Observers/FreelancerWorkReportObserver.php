<?php

namespace App\Observers;

use App\Models\FreelancerWorkReport;
use App\Services\EmployerProjectNotifier as E;

/** Freelancer submits / updates a daily work report -> notify the EMPLOYER. */
class FreelancerWorkReportObserver
{
    private function employerId(FreelancerWorkReport $r): ?int
    {
        $bid = $r->freelancerBid;

        return $bid?->employer_id ?? $bid?->project?->employer_id;
    }

    private function text(FreelancerWorkReport $r, string $verb): string
    {
        $bid     = $r->freelancerBid;
        $who     = E::freelancerName($bid?->freelancer);
        $project = $bid?->project?->title ?? 'your project';
        $date    = optional($r->report_date)->format('d M');

        return "{$who} {$verb} the work report for {$date} on \"{$project}\" ({$r->progress_percentage}% complete).";
    }

    public function created(FreelancerWorkReport $r): void
    {
        E::send(
            $this->employerId($r),
            'work_report',
            'Work report submitted',
            $this->text($r, 'submitted'),
            'reports',
            $r->id,
            'work_report_new'
        );
    }

    public function updated(FreelancerWorkReport $r): void
    {
        if (!$r->wasChanged(['title', 'work_description', 'progress_percentage', 'challenges', 'next_steps', 'attachment_path'])) {
            return;
        }

        E::send(
            $this->employerId($r),
            'work_report',
            'Work report updated',
            $this->text($r, 'updated'),
            'reports',
            $r->id,
            'work_report_updated',
            30      // at most one "updated" notice per 30 minutes per report
        );
    }
}
