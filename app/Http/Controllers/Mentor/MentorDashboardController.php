<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\MockInterview;
use App\Models\Mentorship;
use App\Models\MentorshipRequest;
use App\Models\MentorshipSession;
use App\Models\ResumeReview;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class MentorDashboardController extends Controller
{
    // GET /mentor/dashboard
    public function index()
    {
        $mentor = Auth::user();

        if ($mentor->role !== 'mentor') {
            abort(403, 'Unauthorized');
        }

        $mentorId = $mentor->id;
        $today    = now()->toDateString();

        // Reusable query builders (always scoped to this mentor)
        $registrationsQuery = fn () => WebinarRegistration::whereHas(
            'webinar',
            fn ($q) => $q->where('mentor_id', $mentorId)
        );

        $upcomingSessionsQuery = fn () => MentorshipSession::whereHas(
            'mentorship',
            fn ($q) => $q->where('mentor_id', $mentorId)->where('status', 'active')
        )->where('starts_at', '>=', now());

        // Quick action counters
        $counts = [
            'mentees'              => Mentorship::where('mentor_id', $mentorId)->where('status', 'active')->count(),
            'mentor_requests'      => MentorshipRequest::where('mentor_id', $mentorId)->where('status', 'pending')->count(),
            'upcoming_sessions'    => $upcomingSessionsQuery()->count(),
            'pending_reviews'      => ResumeReview::where('mentor_id', $mentorId)->pending()->count(),
            'upcoming_webinars'    => Webinar::where('mentor_id', $mentorId)->where('scheduled_date', '>=', $today)->count(),
            'registrations'        => $registrationsQuery()->count(),
            'trainings'            => $mentor->trainings()->count(),
            'scheduled_interviews' => MockInterview::forMentor($mentorId)->where('status', 'scheduled')->count(),
            'pending_interviews'   => MockInterview::forMentor($mentorId)->where('status', 'pending')->count(),
            'articles'             => Schema::hasTable('articles') ? Article::approved()->count() : 0,
        ];

        // Pending mentorship requests
        $mentorRequests = MentorshipRequest::with('student')
            ->where('mentor_id', $mentorId)
            ->where('status', 'pending')
            ->latest()
            ->take(4)
            ->get();

        // Upcoming mentee sessions
        $upcomingSessions = $upcomingSessionsQuery()
            ->with('mentorship.student')
            ->orderBy('starts_at')
            ->take(4)
            ->get();

        // Upcoming mock interviews
        $upcomingInterviews = MockInterview::forMentor($mentorId)
            ->with('student')
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->take(4)
            ->get();

        // Pending resume reviews
        $pendingReviews = ResumeReview::with('student')
            ->where('mentor_id', $mentorId)
            ->pending()
            ->latest()
            ->take(4)
            ->get();

        // Upcoming webinars + latest registered applicants
        $upcomingWebinars = Webinar::where('mentor_id', $mentorId)
            ->withCount('registrations')
            ->where('scheduled_date', '>=', $today)
            ->orderBy('scheduled_date')
            ->take(4)
            ->get();

        $webinarRegistrations = $registrationsQuery()
            ->with(['student', 'webinar'])
            ->latest('registered_at')
            ->take(5)
            ->get();

        return view('dashboard-layouts.partials.mentor', compact(
            'mentor',
            'counts',
            'mentorRequests',
            'upcomingSessions',
            'upcomingInterviews',
            'pendingReviews',
            'upcomingWebinars',
            'webinarRegistrations'
        ));
    }
}