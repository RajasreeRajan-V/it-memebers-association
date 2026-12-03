<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employee\Concerns\SyncsCompletedSessions;
use App\Models\MentorshipSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    use SyncsCompletedSessions;

    // GET /employee/sessions/upcoming
    public function upcoming()
    {
        $this->syncCompletedSessions(Auth::id());

        $sessions = MentorshipSession::where('student_id', Auth::id())
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->with('mentor')
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();

        $totalUpcoming  = $sessions->count();
        $confirmedCount = $sessions->where('status', 'confirmed')->count();
        $scheduledCount = $sessions->where('status', 'scheduled')->count();

        return view('employees.sessions.upcoming', compact(
            'sessions',
            'totalUpcoming',
            'confirmedCount',
            'scheduledCount'
        ));
    }

    // GET /employee/sessions/completed
    public function completed()
    {
        $this->syncCompletedSessions(Auth::id());

        $base = MentorshipSession::where('student_id', Auth::id())
            ->where('status', 'completed');

        $sessions = (clone $base)
            ->with(['mentor', 'feedback'])
            ->latest('session_date')
            ->paginate(10);

        $all = (clone $base)->with('feedback')->get();

        $totalSessions = $all->count();
        $rated         = $all->filter(fn ($s) => $s->feedback);
        $ratedSessions = $rated->count();
        $averageRating = $ratedSessions > 0
            ? $rated->avg(fn ($s) => $s->feedback->rating)
            : null;

        return view('employees.sessions.completed', compact(
            'sessions',
            'totalSessions',
            'ratedSessions',
            'averageRating'
        ));
    }

    // GET /employee/sessions/{session}
    public function show(MentorshipSession $session)
    {
        abort_unless($session->student_id === Auth::id(), 403);

        $this->syncCompletedSessions(Auth::id());
        $session->refresh()->load(['mentor', 'feedback']);

        return view('employees.sessions.show', compact('session'));
    }

    // POST /employee/sessions/{session}/confirm
    public function confirm(MentorshipSession $session)
    {
        abort_unless($session->student_id === Auth::id(), 403);
        abort_unless($session->status === 'scheduled', 422);

        $session->update(['status' => 'confirmed']);

        return back()->with('success', 'Attendance confirmed.');
    }

    // POST /employee/sessions/{session}/feedback
    public function storeFeedback(Request $request, MentorshipSession $session)
    {
        abort_unless($session->student_id === Auth::id(), 403);
        abort_unless($session->status === 'completed', 422);

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $session->feedback()->updateOrCreate([], $data);

        return back()->with('success', 'Thanks for your feedback.');
    }
}
