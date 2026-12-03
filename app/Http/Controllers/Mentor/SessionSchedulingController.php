<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Mentorship;
use App\Models\MentorshipSession;
use App\Services\MentorScheduleAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionSchedulingController extends Controller
{
    private function sessionRules(): array
    {
        return [
            'topic' => ['required', 'string', 'max:255'],
            'session_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'in:30,60,90'],
            'meeting_type' => ['required', 'in:online,offline'],
            'meeting_link' => ['nullable', 'url', 'max:2048'],
            'location' => ['nullable', 'string', 'max:500'],
            'agenda' => ['nullable', 'string', 'max:2000'],
        ];
    }

    private function assertModeFields(array $data): void
    {
        if ($data['meeting_type'] === 'online' && empty($data['meeting_link'])) {
            throw ValidationException::withMessages([
                'meeting_link' => 'Please add a meeting link for the online session.',
            ]);
        }

        if ($data['meeting_type'] === 'offline' && empty(trim((string) ($data['location'] ?? '')))) {
            throw ValidationException::withMessages([
                'location' => 'Please add the location for the in-person session.',
            ]);
        }
    }

    private function ensureAvailable(
        int $mentorId,
        Carbon $startsAt,
        Carbon $endsAt,
        ?int $ignoreSessionId = null
    ): void {
        $conflict = MentorScheduleAvailability::findConflict(
            $mentorId,
            $startsAt,
            $endsAt,
            ignoreSessionId: $ignoreSessionId
        );

        if ($conflict) {
            throw ValidationException::withMessages([
                'slot' => MentorScheduleAvailability::conflictMessage($conflict),
            ]);
        }
    }

    public function create(Mentorship $mentee)
    {
        abort_unless($mentee->mentor_id === Auth::id(), 403);
        abort_unless($mentee->status === 'active', 422, 'Mentorship is not active.');

        $mentee->load('student');

        return view('mentor.sessions.create', [
            'mentorship' => $mentee,
        ]);
    }

    public function store(Request $request, Mentorship $mentee)
    {
        abort_unless($mentee->mentor_id === Auth::id(), 403);
        abort_unless($mentee->status === 'active', 422, 'Mentorship is not active.');

        $data = $request->validate($this->sessionRules());
        $this->assertModeFields($data);

        $startsAt = Carbon::parse($data['session_date'] . ' ' . $data['start_time']);
        $endsAt = $startsAt->copy()->addMinutes((int) $data['duration_minutes']);

        $this->ensureAvailable(Auth::id(), $startsAt, $endsAt);

        $isOnline = $data['meeting_type'] === 'online';

        MentorshipSession::create([
            'mentorship_id' => $mentee->id,
            'mentor_id' => $mentee->mentor_id,
            'student_id' => $mentee->student_id,
            'topic' => $data['topic'],
            'session_date' => $data['session_date'],
            'start_time' => $data['start_time'],
            'duration_minutes' => $data['duration_minutes'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'meeting_type' => $data['meeting_type'],
            'meeting_link' => $isOnline ? $data['meeting_link'] : null,
            'location' => $isOnline ? null : trim($data['location']),
            'agenda' => $data['agenda'] ?? null,
            'status' => 'scheduled',
        ]);

        return redirect()
            ->route('mentor.mentees.show', $mentee)
            ->with('success', 'Session scheduled for ' . $startsAt->format('d M Y, h:i A') . '.');
    }

    public function reschedule(Request $request, MentorshipSession $session)
    {
        abort_unless($session->mentor_id === Auth::id(), 403);
        abort_unless(in_array($session->status, ['scheduled', 'confirmed']), 422, 'Session cannot be rescheduled.');

        $data = $request->validate([
            'session_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
        ]);

        $startsAt = Carbon::parse($data['session_date'] . ' ' . $data['start_time']);
        $endsAt = $startsAt->copy()->addMinutes($session->duration_minutes);

        $this->ensureAvailable(Auth::id(), $startsAt, $endsAt, $session->id);

        $session->update([
            'session_date' => $data['session_date'],
            'start_time' => $data['start_time'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => 'scheduled',
        ]);

        return back()->with('success', 'Session rescheduled.');
    }

    public function edit(MentorshipSession $session)
    {
        abort_unless($session->mentor_id === Auth::id(), 403);
        abort_unless(in_array($session->status, ['scheduled', 'confirmed']), 422, 'Only upcoming sessions can be edited.');

        $session->load('mentorship.student');

        return view('mentor.sessions.edit', [
            'session' => $session,
            'mentorship' => $session->mentorship,
        ]);
    }

    public function update(Request $request, MentorshipSession $session)
    {
        abort_unless($session->mentor_id === Auth::id(), 403);
        abort_unless(in_array($session->status, ['scheduled', 'confirmed']), 422, 'Only upcoming sessions can be edited.');

        $data = $request->validate($this->sessionRules());
        $this->assertModeFields($data);

        $startsAt = Carbon::parse($data['session_date'] . ' ' . $data['start_time']);
        $endsAt = $startsAt->copy()->addMinutes((int) $data['duration_minutes']);

        $this->ensureAvailable(Auth::id(), $startsAt, $endsAt, $session->id);

        $timeChanged = ! $session->starts_at->equalTo($startsAt)
            || (int) $session->duration_minutes !== (int) $data['duration_minutes'];

        $isOnline = $data['meeting_type'] === 'online';

        $session->update([
            'topic' => $data['topic'],
            'session_date' => $data['session_date'],
            'start_time' => $data['start_time'],
            'duration_minutes' => $data['duration_minutes'],
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'meeting_type' => $data['meeting_type'],
            'meeting_link' => $isOnline ? $data['meeting_link'] : null,
            'location' => $isOnline ? null : trim($data['location']),
            'agenda' => $data['agenda'] ?? null,
            'status' => $timeChanged ? 'scheduled' : $session->status,
        ]);

        return redirect()
            ->route('mentor.mentees.show', $session->mentorship_id)
            ->with('success', 'Session updated.');
    }

    public function cancel(MentorshipSession $session)
    {
        abort_unless(
            $session->mentor_id === Auth::id() || $session->student_id === Auth::id(),
            403
        );

        abort_unless(in_array($session->status, ['scheduled', 'confirmed']), 422);

        $session->update(['status' => 'cancelled']);

        return back()->with('success', 'Session cancelled. This slot is now free.');
    }
}
