<?php

namespace App\Observers;

use App\Models\Interview;
use App\Services\EmployeeNotifier as N;
use Carbon\Carbon;

class InterviewObserver
{
    private function url(): string
    {
        return N::url('employee.jobs.interviews', [], '/jobs/interviews');
    }

    public function created(Interview $i): void
    {
        $this->scheduled($i);
    }

    public function updated(Interview $i): void
    {
        $userId = $i->application->user_id ?? null;
        if (!$userId) return;

        // Cancelled
        if ($i->wasChanged('status') && $i->status === Interview::STATUS_CANCELLED) {
            N::send($userId, 'interviews', 'interview_cancelled', 'Interview cancelled',
                'Your interview has been cancelled. View the interview details for more information.',
                $this->url(), "interview:{$i->id}:cancelled:" . now()->timestamp,
                ['interview_id' => $i->id]);
            return;
        }

        // Scheduled again after a cancel
        if ($i->wasChanged('status') && $i->status === Interview::STATUS_SCHEDULED) {
            $this->scheduled($i);
            return;
        }

        // Rescheduled (time changed while still scheduled)
        if ($i->wasChanged('scheduled_at') && $i->status === Interview::STATUS_SCHEDULED) {
            N::send($userId, 'interviews', 'interview_rescheduled', 'Interview rescheduled',
                'Your interview has been rescheduled. Check your updated schedule.',
                $this->url(), "interview:{$i->id}:rescheduled:" . Carbon::parse($i->scheduled_at)->timestamp,
                ['interview_id' => $i->id]);
        }
    }

    private function scheduled(Interview $i): void
    {
        $userId = $i->application->user_id ?? null;
        if (!$userId || !$i->scheduled_at) return;

        $at = Carbon::parse($i->scheduled_at);

        N::send($userId, 'interviews', 'interview_scheduled', 'Interview scheduled',
            'Your interview has been scheduled for ' . $at->format('d M Y') . ' at ' . $at->format('h:i A') . '.',
            $this->url(), "interview:{$i->id}:scheduled:" . $at->timestamp,
            ['interview_id' => $i->id]);
    }
}