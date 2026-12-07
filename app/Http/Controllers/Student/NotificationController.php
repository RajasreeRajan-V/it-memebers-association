<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\EmployeeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class NotificationController extends Controller
{
    /** Notification centre with category filter. */
    public function index(Request $request)
    {
        $category = $request->query('category');
        $status   = $request->query('status'); // unread | read | null

        $query = EmployeeNotification::where('user_id', auth()->id())->latest();

        if ($category) {
            $query->where('category', $category);
        }
        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        $notifications = $query->paginate(15)->withQueryString();

        $categories = [
            'mentorship'     => 'Mentor requests',
            'sessions'       => 'My sessions',
            'resume'         => 'Resume reviews',
            'trainings'      => 'Trainings',
            'webinars'       => 'Webinars',
            'internships'    => 'Internships',
            'jobs'           => 'Jobs',
            'articles'       => 'Articles',
            'mock_interviews'=> 'Mock interviews',
        ];

        return view('students.notifications.index', [
            'notifications' => $notifications,
            'categories'    => $categories,
            'category'      => $category,
            'status'        => $status,
            'unreadCount'   => EmployeeNotification::where('user_id', auth()->id())->whereNull('read_at')->count(),
        ]);
    }

    /** Mark one as read, then go to its respective student page. */
    public function open(EmployeeNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        if (!$notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        $targetUrl = $this->resolveTargetUrl($notification);

        try {
            app('router')->getRoutes()->match(\Illuminate\Http\Request::create($targetUrl, 'GET'));
            return redirect($targetUrl);
        } catch (\Throwable $e) {
            return redirect()->route('student.notifications.index');
        }
    }

    /**
     * Resolve the authentic destination URL for a student notification.
     * Prevents redirecting to the generic main website home page.
     */
    protected function resolveTargetUrl(EmployeeNotification $notification): string
    {
        $category = strtolower($notification->category ?? '');
        $type     = strtolower($notification->type ?? '');
        $data     = is_array($notification->data) ? $notification->data : [];
        $rawUrl   = trim($notification->url ?? '');

        // 1. If notification has a specific deep URL (not root/homepage), normalize and validate it
        if ($this->isSpecificDeepUrl($rawUrl)) {
            $parsed = parse_url($rawUrl);
            $path   = $parsed['path'] ?? '';

            // Strip subfolder prefixes if present
            $path = preg_replace('#^/it-memebers-association/public#i', '', $path);
            $path = preg_replace('#^/it-memebers-association#i', '', $path);

            // If it had an /employee/ path stored for a student, translate it to /student/
            if (str_starts_with($path, '/employee/')) {
                $studentPath = preg_replace('#^/employee/#', '/student/', $path);
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($studentPath . $query);
            }

            // If it's a student route path, return absolute url for current host
            if (str_starts_with($path, '/student/') || str_starts_with($path, '/investor/')) {
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($path . $query);
            }

            // If it's an internal relative path
            if (str_starts_with($rawUrl, '/') && !str_starts_with($rawUrl, '//')) {
                return url($rawUrl);
            }
        }

        // 2. Map dynamically by category and type to the exact student page
        return match ($category) {
            'mock_interview', 'mock_interviews', 'interviews' =>
                (!empty($data['mock_interview_id']) && Route::has('student.mock-interviews.show'))
                    ? route('student.mock-interviews.show', $data['mock_interview_id'])
                    : route('student.mock-interviews.index'),

            'trainings', 'training' =>
                (!empty($data['training_id']) && Route::has('student.trainings.show'))
                    ? route('student.trainings.show', $data['training_id'])
                    : (str_contains($type, 'completed') || str_contains($type, 'certificate')
                        ? route('student.trainings.my-trainings')
                        : route('student.trainings.index')),

            'webinars', 'webinar' =>
                (!empty($data['webinar_id']) && Route::has('student.webinars.show'))
                    ? route('student.webinars.show', $data['webinar_id'])
                    : (str_contains($type, 'registered') || str_contains($type, 'my')
                        ? route('student.webinars.my')
                        : route('student.webinars.index')),

            'workshops', 'workshop' =>
                (!empty($data['workshop_id']) && Route::has('student.workshops.show'))
                    ? route('student.workshops.show', $data['workshop_id'])
                    : (str_contains($type, 'my') || str_contains($type, 'registered')
                        ? route('student.workshops.my')
                        : route('student.workshops.index')),

            'internships', 'internship' =>
                (!empty($data['internship_id']) && Route::has('student.internships.show'))
                    ? route('student.internships.show', $data['internship_id'])
                    : (str_contains($type, 'certificate')
                        ? route('student.internships.certificates')
                        : (str_contains($type, 'application')
                            ? route('student.internships.applications')
                            : route('student.internships.index'))),

            'jobs', 'job' =>
                (!empty($data['job_id']) && Route::has('student.jobs.show'))
                    ? route('student.jobs.show', $data['job_id'])
                    : (str_contains($type, 'interview')
                        ? route('student.jobs.interviews')
                        : (str_contains($type, 'applied')
                            ? route('student.jobs.applied')
                            : route('student.jobs.index'))),

            'resume', 'resume_review', 'resume_reviews' =>
                (!empty($data['resume_review_id'] ?? $data['id'] ?? null) && Route::has('student.resume-review.show'))
                    ? route('student.resume-review.show', $data['resume_review_id'] ?? $data['id'])
                    : route('student.resume-review.index'),

            'sessions', 'session' =>
                route('student.sessions.upcoming'),

            'mentorship', 'mentors', 'mentor' =>
                (str_contains($type, 'session')
                    ? route('student.sessions.upcoming')
                    : (str_contains($type, 'request')
                        ? route('student.requests.index')
                        : (str_contains($type, 'pending') || str_contains($type, 'suggestion')
                            ? route('student.mentorship.index')
                            : route('student.mentors.index')))),

            'articles', 'article' =>
                (!empty($data['article_id'] ?? $data['id'] ?? null) && Route::has('student.articles.show'))
                    ? route('student.articles.show', $data['article_id'] ?? $data['id'])
                    : route('student.articles.index'),

            'events', 'event' =>
                route('student.events.index'),

            'opportunities', 'opportunity', 'investment', 'investments', 'documents' =>
                (!empty($data['opportunity_id']) && Route::has('student.investments.show'))
                    ? route('student.investments.show', $data['opportunity_id'])
                    : route('student.investments.index'),

            'projects', 'project', 'applications', 'application' =>
                (str_contains($type, 'applied') || str_contains($type, 'application'))
                    ? route('student.applied')
                    : route('student.projects.index'),

            'support' =>
                route('student.support'),

            default =>
                route('student.notifications.index'),
        };
    }

    /**
     * Check if a URL points to a specific deep page (not just the homepage / base URL).
     */
    protected function isSpecificDeepUrl(?string $url): bool
    {
        if (empty($url) || $url === '/' || $url === '#') {
            return false;
        }

        $parsed = parse_url($url);
        $path   = trim($parsed['path'] ?? '', '/');

        // Ignore root or base deployment subfolder paths
        $basePaths = [
            '',
            'it-memebers-association',
            'it-memebers-association/public',
            'public',
        ];

        if (in_array(strtolower($path), $basePaths, true)) {
            return false;
        }

        return true;
    }

    public function markRead(EmployeeNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        return back();
    }

    public function markAllRead()
    {
        EmployeeNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /** Lightweight JSON for live bell refresh. */
    public function count()
    {
        return response()->json([
            'count' => EmployeeNotification::where('user_id', auth()->id())->whereNull('read_at')->count(),
        ]);
    }
}
