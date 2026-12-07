<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class NotificationController extends Controller
{
    public const CATEGORIES = [
        'jobs'         => 'Jobs',
        'applications' => 'Applications',
        'interviews'   => 'Interviews',
        'articles'     => 'Articles',
        'trainings'    => 'Trainings',
        'webinars'     => 'Webinars',
        'workshops'    => 'Workshops',
        'mentorship'   => 'Mentorship',
        'sessions'     => 'Sessions',
        'resume'       => 'Resume Reviews',
        'support'      => 'Workplace Support',
        'events'       => 'Events',
    ];

    public function index(Request $request)
    {
        $category = $request->query('category');
        $status   = $request->query('status'); // 'unread' | 'read' | null

        $query = EmployeeNotification::where('user_id', $request->user()->id)->latest();

        if ($category) {
            $query->where('category', $category);
        }

        if ($status === 'unread' || $request->query('unread')) {
            $query->whereNull('read_at');
            $status = 'unread';
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        $notifications = $query->paginate(15)->withQueryString();

        $baseCountQuery = EmployeeNotification::where('user_id', $request->user()->id);
        $totalCount     = (clone $baseCountQuery)->count();
        $readCount      = (clone $baseCountQuery)->whereNotNull('read_at')->count();
        $unreadCount    = (clone $baseCountQuery)->whereNull('read_at')->count();

        return view('employees.notifications.index', [
            'notifications'  => $notifications,
            'categories'     => self::CATEGORIES,
            'category'       => $category,
            'activeCategory' => $category,
            'status'         => $status,
            'totalCount'     => $totalCount,
            'readCount'      => $readCount,
            'unreadCount'    => $unreadCount,
        ]);
    }

    /** Click on a notification: mark read, then go to its specific destination page. */
    public function open(Request $request, EmployeeNotification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        if ($notification->isUnread()) {
            $notification->update(['read_at' => now()]);
        }

        $targetUrl = $this->resolveTargetUrl($notification);

        try {
            app('router')->getRoutes()->match(\Illuminate\Http\Request::create($targetUrl, 'GET'));
            return redirect($targetUrl);
        } catch (\Throwable $e) {
            return redirect()->route('employee.notifications.index');
        }
    }

    /**
     * Resolve the authentic destination URL for an employee notification.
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

            // Strip subfolder deployment prefixes if present
            $path = preg_replace('#^/it-memebers-association/public#i', '', $path);
            $path = preg_replace('#^/it-memebers-association#i', '', $path);

            // If it had a /student/ or /mentor/ path stored for an employee, rewrite where applicable
            if (str_starts_with($path, '/student/')) {
                $employeePath = preg_replace('#^/student/#', '/employee/', $path);
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($employeePath . $query);
            }

            if (str_starts_with($path, '/employee/')) {
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($path . $query);
            }

            // If it's an internal relative path starting with / and not root
            if (str_starts_with($rawUrl, '/') && !str_starts_with($rawUrl, '//')) {
                return url($rawUrl);
            }
        }

        // 2. Map dynamically by category, type, and data to the exact employee page
        return match ($category) {
            'jobs', 'job' =>
                (!empty($data['job_id'] ?? $data['id'] ?? null) && Route::has('employee.jobs.show'))
                    ? route('employee.jobs.show', $data['job_id'] ?? $data['id'])
                    : (str_contains($type, 'interview')
                        ? route('employee.jobs.interviews')
                        : (str_contains($type, 'applied') || str_contains($type, 'application')
                            ? route('employee.jobs.applied')
                            : (str_contains($type, 'saved')
                                ? route('employee.jobs.saved')
                                : (str_contains($type, 'hired')
                                    ? route('employee.jobs.hired')
                                    : route('employee.jobs.index'))))),

            'interviews', 'interview' =>
                route('employee.jobs.interviews'),

            'applications', 'application' =>
                route('employee.jobs.applied'),

            'freelance', 'freelance_job', 'freelance_jobs', 'projects', 'project' =>
                str_contains($type, 'applied')
                    ? route('employee.freelance-job.applied')
                    : (str_contains($type, 'proposal')
                        ? route('employee.freelance-job.proposals')
                        : (str_contains($type, 'hired')
                            ? route('employee.freelance-job.hired')
                            : (str_contains($type, 'in-progress')
                                ? route('employee.freelance-job.in-progress')
                                : route('employee.freelance-jobs.index')))),

            'trainings', 'training' =>
                (!empty($data['training_id'] ?? $data['id'] ?? null) && Route::has('employee.trainings.show'))
                    ? route('employee.trainings.show', $data['training_id'] ?? $data['id'])
                    : (str_contains($type, 'complete') || str_contains($type, 'certificate') || str_contains($type, 'my')
                        ? route('employee.trainings.my-trainings')
                        : route('employee.trainings.index')),

            'webinars', 'webinar' =>
                (!empty($data['webinar_id'] ?? $data['id'] ?? null) && Route::has('employee.webinars.show'))
                    ? route('employee.webinars.show', $data['webinar_id'] ?? $data['id'])
                    : (str_contains($type, 'registered') || str_contains($type, 'my')
                        ? route('employee.webinars.my')
                        : route('employee.webinars')),

            'workshops', 'workshop' =>
                (!empty($data['workshop_id'] ?? $data['id'] ?? null) && Route::has('employee.workshops.show'))
                    ? route('employee.workshops.show', $data['workshop_id'] ?? $data['id'])
                    : (str_contains($type, 'my') || str_contains($type, 'certificate')
                        ? route('employee.workshops.my')
                        : route('employee.workshops.index')),

            'articles', 'article' =>
                (!empty($data['article_id'] ?? $data['id'] ?? null) && Route::has('employee.articles.show'))
                    ? route('employee.articles.show', $data['article_id'] ?? $data['id'])
                    : route('employee.articles.index'),

            'resume', 'resume_review', 'resume_reviews', 'review' =>
                (!empty($data['resume_review_id'] ?? $data['review_id'] ?? $data['id'] ?? null) && Route::has('employee.resume-reviews.show'))
                    ? route('employee.resume-reviews.show', $data['resume_review_id'] ?? $data['review_id'] ?? $data['id'])
                    : route('employee.resume-reviews.index'),

            'sessions', 'session' =>
                (!empty($data['session_id']) && Route::has('employee.sessions.show'))
                    ? route('employee.sessions.show', $data['session_id'])
                    : (str_contains($type, 'completed')
                        ? route('employee.sessions.completed')
                        : route('employee.sessions.upcoming')),

            'mentorship', 'mentors', 'mentor', 'requests', 'request' =>
                str_contains($type, 'pending') || str_contains($type, 'request')
                    ? route('employee.requests.pending')
                    : (str_contains($type, 'accepted')
                        ? route('employee.requests.accepted')
                        : route('employee.mentorship.index')),

            'legal_help', 'legal', 'support' =>
                (!empty($data['legal_request_id'] ?? $data['id'] ?? null) && Route::has('employee.legal-help.show'))
                    ? route('employee.legal-help.show', $data['legal_request_id'] ?? $data['id'])
                    : route('employee.legal-help.index'),

            'events', 'event' =>
                route('employee.events.index'),

            'investments', 'investment', 'opportunities', 'opportunity' =>
                (!empty($data['opportunity_id'] ?? $data['id'] ?? null) && Route::has('employee.investments.show'))
                    ? route('employee.investments.show', $data['opportunity_id'] ?? $data['id'])
                    : route('employee.investments.index'),

            default =>
                route('employee.notifications.index'),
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

    public function markRead(Request $request, EmployeeNotification $notification)
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->update(['read_at' => now()]);

        return back();
    }

    public function markAllRead(Request $request)
    {
        EmployeeNotification::where('user_id', $request->user()->id)
            ->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /** Optional: for polling the bell badge via JS. */
    public function count(Request $request)
    {
        return response()->json([
            'unread' => EmployeeNotification::where('user_id', $request->user()->id)->whereNull('read_at')->count(),
        ]);
    }
}
