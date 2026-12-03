<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\MockInterview;
use App\Services\MentorScheduleAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class MockInterviewController extends Controller
{
    public function index(Request $request)
    {
        $query = MockInterview::forMentor(Auth::id())->with('student')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $interviews = $query->paginate(4)->withQueryString();

        return view('mentor.mock-interviews.index', compact('interviews'));
    }

    public function show(MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);

        $mockInterview->load('student');

        return view('mentor.mock-interviews.show', compact('mockInterview'));
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'scheduled_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'in:15,30,45,60,90,120'],
            'meeting_link' => ['required', 'url', 'max:255'],
        ]);
    }

    private function ensureAvailable(
        int $mentorId,
        string $scheduledAt,
        int $durationMinutes,
        ?int $ignoreMockInterviewId = null
    ): Carbon {
        $startsAt = Carbon::parse($scheduledAt);
        $endsAt = $startsAt->copy()->addMinutes($durationMinutes);

        $conflict = MentorScheduleAvailability::findConflict(
            $mentorId,
            $startsAt,
            $endsAt,
            ignoreMockInterviewId: $ignoreMockInterviewId
        );

        if ($conflict) {
            throw ValidationException::withMessages([
                'scheduled_at' => MentorScheduleAvailability::conflictMessage($conflict),
            ]);
        }

        return $endsAt;
    }

    public function schedule(Request $request, MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);
        abort_unless($mockInterview->status === 'pending', 422, 'Only pending requests can be scheduled.');

        $validated = $this->validateSchedule($request);

        $this->ensureAvailable(
            Auth::id(),
            $validated['scheduled_at'],
            (int) $validated['duration_minutes']
        );

        $mockInterview->update([
            'scheduled_at' => $validated['scheduled_at'],
            'duration_minutes' => $validated['duration_minutes'],
            'meeting_link' => $validated['meeting_link'],
            'status' => 'scheduled',
        ]);

        return redirect()
            ->route('mentor.mock-interviews.show', $mockInterview)
            ->with('success', 'Mock interview scheduled and confirmed with the student.');
    }

    public function complete(MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);
        abort_unless($mockInterview->status === 'scheduled', 422, 'Only scheduled interviews can be marked complete.');

        $mockInterview->update(['status' => 'completed']);

        return back()->with('success', 'Marked as completed. You can now leave feedback.');
    }

    public function cancel(MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);
        abort_if($mockInterview->status === 'completed', 422, 'Completed interviews cannot be cancelled.');

        $mockInterview->update(['status' => 'cancelled']);

        return back()->with('success', 'Mock interview cancelled.');
    }

    public function storeFeedback(Request $request, MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);
        abort_unless($mockInterview->status === 'completed', 422, 'You can only give feedback after the interview is completed.');

        $validated = $request->validate([
            'mentor_feedback' => ['required', 'string', 'max:2000'],
            'mentor_rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $mockInterview->update($validated);

        return back()->with('success', 'Feedback submitted for the student.');
    }

    public function updateFeedback(Request $request, MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);
        abort_unless($mockInterview->status === 'completed', 422, 'Feedback can only be edited for completed interviews.');
        abort_unless($mockInterview->mentor_feedback, 422, 'No feedback to edit yet.');

        $validated = $request->validate([
            'mentor_feedback' => ['required', 'string', 'max:2000'],
            'mentor_rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $mockInterview->update($validated);

        return redirect()
            ->route('mentor.mock-interviews.show', $mockInterview)
            ->with('success', 'Your feedback has been updated.');
    }

    public function reschedule(Request $request, MockInterview $mockInterview)
    {
        abort_unless($mockInterview->mentor_id === Auth::id(), 403);
        abort_unless($mockInterview->status === 'scheduled', 422, 'Only scheduled interviews can be rescheduled.');

        $validated = $this->validateSchedule($request);

        $this->ensureAvailable(
            Auth::id(),
            $validated['scheduled_at'],
            (int) $validated['duration_minutes'],
            $mockInterview->id
        );

        $mockInterview->update([
            'scheduled_at' => $validated['scheduled_at'],
            'duration_minutes' => $validated['duration_minutes'],
            'meeting_link' => $validated['meeting_link'],
            'status' => 'scheduled',
        ]);

        return redirect()
            ->route('mentor.mock-interviews.show', $mockInterview)
            ->with('success', 'Mock interview successfully rescheduled.');
    }
}
