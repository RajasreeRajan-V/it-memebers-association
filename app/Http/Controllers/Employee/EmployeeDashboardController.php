<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\JobApplication;
use App\Models\JobInvitation;
use App\Models\JobPost;
use App\Models\LegalRequest;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\Training;
use App\Models\Webinar;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'employee') {
            abort(403, 'Unauthorized');
        }

        $userId = $user->id;

        /* ---------- Hero stats ---------- */
        $applicationsCount = JobApplication::where('user_id', $userId)->count();
        $interviewsCount   = JobApplication::where('user_id', $userId)->interview()->count();
        $hiredCount        = JobApplication::where('user_id', $userId)->hired()->count();
        $proposalsCount    = ProjectApplication::where('user_id', $userId)->count();

        /* ---------- Profile completion ---------- */
        $profileCompletion = app(\App\Services\ProfileService::class)->profileStrengthFor($user);

        /* ---------- Quick action counts ---------- */
        $webinarsCount = Webinar::where('status', 'published')
            ->where('scheduled_date', '>=', now()->toDateString())
            ->count();

        $trainingsCount = Training::where('status', Training::STATUS_PUBLISHED)->count();

        /* ---------- Upcoming interviews (latest 3) ---------- */
        $interviewApps = JobApplication::with('interview')
            ->where('user_id', $userId)
            ->interview()
            ->latest()
            ->take(3)
            ->get();

        $hiredApps = JobApplication::where('user_id', $userId)
            ->hired()
            ->latest()
            ->take(3)
            ->get();

        // Load job posts for both sets in one query (no relation name needed).
        $jobPosts = JobPost::with('employer')
            ->whereIn('id', $interviewApps->pluck('job_post_id')->merge($hiredApps->pluck('job_post_id')))
            ->get()
            ->keyBy('id');

        $upcomingInterviews = $interviewApps->map(function ($app) use ($jobPosts) {
            $job = $jobPosts->get($app->job_post_id);
            $when = $this->interviewDate($app->interview);

            return (object) [
                'title'   => $job->title ?? 'Job removed',
                'company' => $job?->employer?->displayCompanyName('Employer') ?? 'Employer',
                'when'    => $when?->format('d M ¡¤ h:i A'),
            ];
        });

        $nextInterviewLabel = $interviewApps
            ->map(fn ($a) => $this->interviewDate($a->interview))
            ->filter()
            ->sort()
            ->first()?->format('d M, Y ¡¤ h:i A');

        $hiredJobs = $hiredApps->map(function ($app) use ($jobPosts) {
            $job = $jobPosts->get($app->job_post_id);

            return (object) [
                'title'   => $job->title ?? 'Job removed',
                'company' => $job?->employer?->displayCompanyName('Employer') ?? 'Employer',
            ];
        });

        /* ---------- Employer invitations (latest 3) ---------- */
        $invitations = JobInvitation::with(['job', 'employer'])
            ->where('candidate_id', $userId)
            ->latest('sent_at')
            ->take(3)
            ->get();

        // Job IDs this employee has already applied to.
        $appliedJobIds = JobApplication::where('user_id', $userId)
            ->pluck('job_post_id')
            ->all();

        // If the employee applied to the invited job, show "applied" instead of "pending".
        // (Display only - the invitation row in the database is not modified.)
        $invitations->each(function ($inv) use ($appliedJobIds) {
            $jobId = $inv->job_post_id ?? $inv->job_id ?? $inv->job?->id;

            $inv->display_status = ($jobId && in_array($jobId, $appliedJobIds))
                ? 'applied'
                : $inv->status;
        });

        /* ---------- Latest projects (3) ---------- */
        $latestProjects = Project::with('employer.employerRegistration')
            ->where('status', 'active')
            ->where('visibility', 'employee')
            ->latest()
            ->take(3)
            ->get();

        /* ---------- Latest articles (3, approved only) ---------- */
        $latestArticles = Article::approved()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        /* ---------- Legal help (latest 3 of mine) ---------- */
        $legalHelps = LegalRequest::where('employee_id', $userId)
            ->latest('updated_at')
            ->take(3)
            ->get();

        return view('dashboard-layouts.partials.employee', compact(
            'user',
            'applicationsCount',
            'interviewsCount',
            'hiredCount',
            'proposalsCount',
            'profileCompletion',
            'webinarsCount',
            'trainingsCount',
            'upcomingInterviews',
            'nextInterviewLabel',
            'hiredJobs',
            'invitations',
            'latestProjects',
            'latestArticles',
            'legalHelps'
        ));
    }

    /**
     * Read the interview date from whichever column your table uses.
     */
    private function interviewDate($interview): ?Carbon
    {
        if (!$interview) {
            return null;
        }

        foreach (['scheduled_at', 'interview_at', 'interview_date', 'scheduled_date', 'date'] as $col) {
            if (!empty($interview->{$col})) {
                try {
                    return Carbon::parse($interview->{$col});
                } catch (\Throwable $e) {
                    return null;
                }
            }
        }

        return null;
    }
}