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
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    // GET /student/dashboard
    public function index()
    {
        $studentId = Auth::id();

        /* ---------------- Active Mentorship ---------------- */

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

        /* ---------------- Hired + Interviews (student's own) ---------------- */

        $hiredApplications = $this->safe(fn () => JobApplication::where('user_id', $studentId)
            ->hired()
            ->latest('status_updated_at')
            ->take(3)
            ->get());

        $interviewApplications = $this->safe(fn () => JobApplication::where('user_id', $studentId)
            ->interview()
            ->with('interview')
            ->latest('status_updated_at')
            ->take(3)
            ->get());

        $statusJobPosts = $this->safe(fn () => JobPost::with([
                'employer',
                'employer.employerRegistration',
            ])
            ->whereIn('id', $hiredApplications->pluck('job_post_id')
                ->merge($interviewApplications->pluck('job_post_id'))
                ->unique()
                ->values())
            ->get()
            ->keyBy('id'));

        /* ---------------- Platform-wide "latest" content ---------------- */

        $latestJobs = $this->safe(fn () => JobPost::with([
                'employer',
                'employer.employerRegistration',
            ])
            ->where('is_active', true)
            ->latest()
            ->take(3)
            ->get());

        $latestInternships = $this->safe(fn () => \App\Models\Internship::with([
                'employer',
                'employer.employerRegistration',
                'startupProfile',
            ])
            ->latest()
            ->take(3)
            ->get());

        /*
         * Webinars: only UPCOMING ones.
         * A webinar whose date + time has already passed is removed.
         * Soonest webinar is shown first.
         */
        $latestWebinars = $this->safe(function () {
            return \App\Models\Webinar::with('mentor')
                ->availableForPortal('Student')
                ->orderBy('scheduled_date')
                ->orderBy('scheduled_time')
                ->limit(3)
                ->get()
                ->map(function ($webinar) {
                    $webinar->starts_at_computed = $this->webinarStart($webinar);
                    return $webinar;
                });
        });

        $latestTrainings = $this->safe(fn () => \App\Models\Training::with('mentor')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get());

        // Only 3 articles
        $latestArticles = $this->safe(fn () => \App\Models\Article::with(['author'])
            ->where('status', 'approved')
            ->latest()
            ->take(3)
            ->get());

        return view('dashboard-layouts.partials.student', compact(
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
            'hiredApplications',
            'interviewApplications',
            'statusJobPosts',
            'latestJobs',
            'latestInternships',
            'latestWebinars',
            'latestTrainings',
            'latestArticles'
        ));
    }

    /**
     * Build the full start date + time of a webinar.
     * Returns null when no date can be read.
     */
    private function webinarStart($webinar): ?Carbon
    {
        try {
            $date = $webinar->scheduled_date ?? null;
            $time = $webinar->scheduled_time ?? $webinar->start_time ?? null;

            if ($date) {
                $start = Carbon::parse($date);

                if ($time) {
                    $t = Carbon::parse($time);
                    $start = $start->setTime($t->hour, $t->minute, $t->second);
                }

                return $start;
            }

            // No separate date column: the time column may hold the full date + time.
            if ($time) {
                return Carbon::parse($time);
            }
        } catch (\Throwable $e) {
            Log::warning('Webinar start time could not be read: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Run a query; if it fails (missing model, column or relation),
     * log it and return an empty collection so the page still loads.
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