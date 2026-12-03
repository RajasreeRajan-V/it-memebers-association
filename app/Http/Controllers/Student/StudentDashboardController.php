<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Mentorship;
use App\Models\MentorshipSession;
use App\Models\MentorshipRequest;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\SavedJob;
use App\Models\InternshipApplication;
use App\Models\Enrollment;
use App\Models\WebinarRegistration;
use App\Models\MockInterview;
use App\Models\ResumeReview;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StudentDashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'student') {
            abort(403, 'Unauthorized');
        }

        $studentId = Auth::id();

        /* ---------------- Active mentorship ---------------- */

        $activeMentorship = Mentorship::where('student_id', $studentId)
            ->where('status', 'active')
            ->with('mentor.mentorRegistration')
            ->latest()
            ->first();

        /* ---------------- Stats ---------------- */

        $stats = [
            'upcoming_sessions'  => MentorshipSession::where('student_id', $studentId)
                ->whereIn('status', ['scheduled', 'confirmed'])->count(),
            'completed_sessions' => MentorshipSession::where('student_id', $studentId)
                ->where('status', 'completed')->count(),
            'active_mentors'     => Mentorship::where('student_id', $studentId)
                ->where('status', 'active')->count(),
            'saved_jobs'         => SavedJob::where('user_id', $studentId)->count(),
            'applied_jobs'       => JobApplication::where('user_id', $studentId)->count(),
            'interviews'         => JobApplication::where('user_id', $studentId)->interview()->count(),
            'internships'        => InternshipApplication::where('student_id', $studentId)->count(),
            'trainings'          => Enrollment::where('student_id', $studentId)->count(),
            'webinars'           => WebinarRegistration::where('student_id', $studentId)->count(),
            'mock_interviews'    => MockInterview::forStudent($studentId)->count(),
        ];

        /* ---------------- Sessions ---------------- */

        $upcomingSession = $activeMentorship?->upcomingSession();

        // Next few upcoming sessions for the "My upcoming sessions" section
        $upcomingSessions = $this->safe(fn () => MentorshipSession::with('mentor')
            ->where('student_id', $studentId)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->take(3)
            ->get());

        $sessionHistory = $activeMentorship
            ? $activeMentorship->sessions()->orderByDesc('starts_at')->limit(5)->get()
            : collect();

        /* ---------------- Student's own recent activity ---------------- */

        $recentMentorshipRequests = MentorshipRequest::with('mentor')
            ->where('student_id', $studentId)->latest()->take(3)->get();

        $recentJobApplications = JobApplication::where('user_id', $studentId)
            ->latest('status_updated_at')->take(3)->get();

        $recentJobPosts = JobPost::with('employer')
            ->whereIn('id', $recentJobApplications->pluck('job_post_id'))
            ->get()->keyBy('id');

        $recentInternshipApplications = InternshipApplication::with(['internship.employer', 'internship.startupProfile'])
            ->where('student_id', $studentId)->latest()->take(3)->get();

        $recentEnrollments = Enrollment::with('training.mentor')
            ->where('student_id', $studentId)->latest('enrolled_at')->take(3)->get();

        $recentWebinarRegistrations = WebinarRegistration::with('webinar.mentor')
            ->where('student_id', $studentId)->latest('registered_at')->take(3)->get();

        $recentMockInterviews = MockInterview::forStudent($studentId)
            ->with('mentor')->latest()->take(3)->get();

        $recentResumeReviews = ResumeReview::with('mentor')
            ->where('student_id', $studentId)->latest()->take(3)->get();

        /* ---------------- Platform-wide "latest" content ----------------
         | These feed the dashboard sections (webinars, trainings, articles,
         | jobs, internships) so they show what's available to the student,
         | not only what the student has already joined.
         | Each block is wrapped in safe() so a missing model/column never
         | breaks the whole dashboard.
         */

        $latestWebinars = $this->safe(fn () => \App\Models\Webinar::with('mentor')
            ->orderByDesc('created_at')->orderByDesc('id')->limit(3)->get());

        $latestTrainings = $this->safe(fn () => \App\Models\Training::with('mentor')
            ->orderByDesc('created_at')->orderByDesc('id')->limit(3)->get());

        $latestArticles = $this->safe(fn () => \App\Models\Article::with(['author'])
            ->where('status', 'approved')->latest()->take(4)->get());

        $latestJobs = $this->safe(fn () => JobPost::with('employer')
            ->latest()->take(3)->get());

        $latestInternships = $this->safe(fn () => \App\Models\Internship::with('employer')
            ->latest()->take(3)->get());

        return view('students.dashboard', compact(
            'activeMentorship',
            'stats',
            'upcomingSession',
            'upcomingSessions',
            'sessionHistory',
            'recentMentorshipRequests',
            'recentJobApplications',
            'recentJobPosts',
            'recentInternshipApplications',
            'recentEnrollments',
            'recentWebinarRegistrations',
            'recentMockInterviews',
            'recentResumeReviews',
            'latestWebinars',
            'latestTrainings',
            'latestArticles',
            'latestJobs',
            'latestInternships'
        ));
    }

    /**
     * Run a query; on any failure (missing model, column, relation) log it
     * and return an empty collection so the view falls back gracefully.
     */
    private function safe(callable $query): Collection
    {
        try {
            return $query();
        } catch (\Throwable $e) {
            Log::warning('Student dashboard query skipped: ' . $e->getMessage());
            return collect();
        }
    }
}