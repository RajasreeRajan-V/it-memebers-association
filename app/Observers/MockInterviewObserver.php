<?php

namespace App\Observers;

use App\Models\MockInterview;
use App\Services\EmployeeNotifier as N;
use Carbon\Carbon;

/** Mock interviews run by mentors: new request (mentor) + scheduled / rescheduled / cancelled / completed / feedback (student). */
class MockInterviewObserver
{
    private function link(MockInterview $m): string
    {
        return N::link($m->student_id, 'mock-interviews.index');
    }

    /** NEW: student requests a mock interview -> notify the MENTOR. */
    public function created(MockInterview $m): void
    {
        if (!$m->mentor_id) {
            return;
        }

        $name = $m->student->name ?? 'A student';

        N::send(
            (int) $m->mentor_id,
            'mock_interviews',
            'mock_request_received',
            'New mock interview request',
            "{$name} requested a mock interview with you.",
            N::link((int) $m->mentor_id, 'mentor.mock-interview.show', ['mockInterview' => $m->id]),
            "mock:{$m->id}:received"
        );
    }

    public function updated(MockInterview $m): void
    {
        if (!$m->student_id) return;

        // Cancelled
        if ($m->wasChanged('status') && $m->status === 'cancelled') {
            N::send($m->student_id, 'mock_interviews', 'mock_cancelled', 'Mock interview cancelled',
                'Your mock interview has been cancelled.', $this->link($m), "mock:{$m->id}:cancelled");
            return;
        }

        // Completed
        if ($m->wasChanged('status') && $m->status === 'completed') {
            N::send($m->student_id, 'mock_interviews', 'mock_completed', 'Mock interview completed',
                'Your mock interview is complete. Your mentor will share feedback soon.',
                $this->link($m), "mock:{$m->id}:completed");
            return;
        }

        // Scheduled (pending -> scheduled)
        if ($m->wasChanged('status') && $m->status === 'scheduled' && $m->scheduled_at) {
            $at = Carbon::parse($m->scheduled_at);
            N::send($m->student_id, 'mock_interviews', 'mock_scheduled', 'Mock interview scheduled',
                'Your mock interview is scheduled for ' . $at->format('d M Y') . ' at ' . $at->format('h:i A') . '.',
                $this->link($m), "mock:{$m->id}:scheduled:" . $at->timestamp);
            return;
        }

        // Rescheduled
        if ($m->wasChanged('scheduled_at') && $m->status === 'scheduled' && $m->scheduled_at) {
            $at = Carbon::parse($m->scheduled_at);
            N::send($m->student_id, 'mock_interviews', 'mock_rescheduled', 'Mock interview rescheduled',
                'Your mock interview moved to ' . $at->format('d M Y') . ' at ' . $at->format('h:i A') . '.',
                $this->link($m), "mock:{$m->id}:rescheduled:" . $at->timestamp);
            return;
        }

        // Feedback shared
        if ($m->wasChanged('mentor_feedback') && !empty($m->mentor_feedback)) {
            N::send($m->student_id, 'mock_interviews', 'mock_feedback', 'Mock interview feedback',
                'Your mentor shared feedback on your mock interview.',
                $this->link($m), "mock:{$m->id}:feedback");
        }
    }
}
