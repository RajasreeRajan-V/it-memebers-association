<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Employee\Concerns\SyncsCompletedSessions;
use App\Models\Mentorship;
use App\Models\MentorshipRequest;
use App\Models\MentorshipSession;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    use SyncsCompletedSessions;

    // GET /employee/mentorship — "My Mentorship" dashboard
    public function index()
    {
        $userId = Auth::id();

        $this->syncCompletedSessions($userId);

        $requests = MentorshipRequest::where('student_id', $userId)
            ->with('mentor')
            ->latest()
            ->get();

        $activeMentorship = Mentorship::where('student_id', $userId)
            ->where('status', 'active')
            ->with('mentor.mentorRegistration')
            ->latest()
            ->first();

        $upcomingSession   = null;
        $sessionHistory    = collect();

        if ($activeMentorship) {
            $upcomingSession = MentorshipSession::where('student_id', $userId)
                ->where('mentor_id', $activeMentorship->mentor_id)
                ->whereIn('status', ['scheduled', 'confirmed'])
                ->whereDate('session_date', '>=', today())
                ->orderBy('session_date')
                ->orderBy('start_time')
                ->first();

            $sessionHistory = MentorshipSession::where('student_id', $userId)
                ->where('mentor_id', $activeMentorship->mentor_id)
                ->latest('session_date')
                ->limit(10)
                ->get();
        }

        return view('employees.mentorship.index', compact(
            'requests',
            'activeMentorship',
            'upcomingSession',
            'sessionHistory'
        ));
    }

    // GET /employee/mentorship/pending
    public function pending()
    {
        return redirect()->to(route('employee.mentorship.index') . '#request-history');
    }

    // GET /employee/requests/accepted
    public function accepted()
    {
        return redirect()->to(route('employee.mentorship.index') . '#request-history');
    }

    // POST /employee/mentorship/requests/{mentorshipRequest}/accept-suggestion
    public function acceptSuggestion(MentorshipRequest $mentorshipRequest)
    {
        abort_unless($mentorshipRequest->student_id === Auth::id(), 403);
        abort_unless($mentorshipRequest->status === 'time_suggested', 422);

        $mentorshipRequest->update(['status' => 'accepted']);

        return back()->with('success', 'Suggested time accepted.');
    }

    // DELETE /employee/mentorship/requests/{mentorshipRequest}
    public function cancel(MentorshipRequest $mentorshipRequest)
    {
        abort_unless($mentorshipRequest->student_id === Auth::id(), 403);
        abort_unless($mentorshipRequest->status === 'pending', 422);

        $mentorshipRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Mentorship request cancelled.');
    }
}
