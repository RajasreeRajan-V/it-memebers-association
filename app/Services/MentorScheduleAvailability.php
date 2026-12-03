<?php

namespace App\Services;

use App\Models\MentorshipSession;
use App\Models\MockInterview;
use Carbon\Carbon;

class MentorScheduleAvailability
{
    /**
     * Find any scheduled mentorship session or mock interview that overlaps
     * the requested time. The current booking can be excluded while rescheduling.
     */
    public static function findConflict(
        int $mentorId,
        Carbon $startsAt,
        Carbon $endsAt,
        ?int $ignoreSessionId = null,
        ?int $ignoreMockInterviewId = null
    ): ?array {
        $session = MentorshipSession::query()
            ->with('student')
            ->overlappingForMentor($mentorId, $startsAt, $endsAt, $ignoreSessionId)
            ->first();

        if ($session) {
            return [
                'type' => 'mentorship session',
                'booking' => $session,
                'starts_at' => $session->starts_at,
                'ends_at' => $session->ends_at,
                'student_name' => $session->student->name ?? 'another student',
            ];
        }

        $interview = MockInterview::query()
            ->with('student')
            ->where('mentor_id', $mentorId)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->when(
                $ignoreMockInterviewId,
                fn ($query) => $query->where('id', '!=', $ignoreMockInterviewId)
            )
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<', $endsAt)
            ->whereRaw(
                'DATE_ADD(scheduled_at, INTERVAL COALESCE(duration_minutes, 60) MINUTE) > ?',
                [$startsAt->format('Y-m-d H:i:s')]
            )
            ->orderBy('scheduled_at')
            ->first();

        if ($interview) {
            $interviewStart = Carbon::parse($interview->scheduled_at);
            $interviewEnd = $interviewStart->copy()->addMinutes((int) ($interview->duration_minutes ?: 60));

            return [
                'type' => 'mock interview',
                'booking' => $interview,
                'starts_at' => $interviewStart,
                'ends_at' => $interviewEnd,
                'student_name' => $interview->student->name ?? 'another student',
            ];
        }

        return null;
    }

    public static function conflictMessage(array $conflict): string
    {
        return sprintf(
            'You already have a %s with %s from %s to %s. Please choose another time.',
            $conflict['type'],
            $conflict['student_name'],
            $conflict['starts_at']->format('d M Y, h:i A'),
            $conflict['ends_at']->format('h:i A')
        );
    }
}
