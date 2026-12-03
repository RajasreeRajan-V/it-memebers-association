<?php

namespace App\Observers;

use App\Models\MentorshipSession;
use App\Services\EmployeeNotifier as N;

class MentorshipSessionObserver
{
    private function url(): string
    {
        return N::url('employee.sessions.upcoming', [], '/sessions/upcoming');
    }

    public function created(MentorshipSession $s): void
    {
        N::send($s->student_id, 'sessions', 'session_scheduled', 'Session scheduled',
            "A session \"{$s->topic}\" was scheduled for " . $s->starts_at->format('d M, h:i A') . '.',
            $this->url(), "session:{$s->id}:scheduled:" . $s->starts_at->timestamp);
    }

    public function updated(MentorshipSession $s): void
    {
        if ($s->wasChanged('status') && $s->status === 'cancelled') {
            N::send($s->student_id, 'sessions', 'session_cancelled', 'Session cancelled',
                "Your session \"{$s->topic}\" was cancelled.", $this->url(), "session:{$s->id}:cancelled");
            return;
        }

        if ($s->wasChanged('status') && $s->status === 'completed') {
            N::send($s->student_id, 'sessions', 'session_completed', 'Session completed',
                "Your session \"{$s->topic}\" is complete. Share your feedback with your mentor.",
                N::url('employee.sessions.completed', [], '/sessions/completed'), "session:{$s->id}:completed");
            return;
        }

        if ($s->wasChanged('starts_at') && in_array($s->status, ['scheduled', 'confirmed'], true)) {
            N::send($s->student_id, 'sessions', 'session_rescheduled', 'Session rescheduled',
                "Your session \"{$s->topic}\" moved to " . $s->starts_at->format('d M, h:i A') . '.',
                $this->url(), "session:{$s->id}:rescheduled:" . $s->starts_at->timestamp);
        }
    }
}