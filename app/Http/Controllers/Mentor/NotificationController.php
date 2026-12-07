<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\EmployeeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class NotificationController extends Controller
{
    /** Notification centre with category + read filters. */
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

        $categories = [
            'mentorship'      => 'Mentor requests',
            'sessions'        => 'Sessions',
            'resume'          => 'Resume reviews',
            'trainings'       => 'Trainings',
            'webinars'        => 'Webinars',
            'mock_interviews' => 'Mock interviews',
            'articles'        => 'Articles',
        ];

        $baseCountQuery = EmployeeNotification::where('user_id', auth()->id());

        return view('mentor.notifications.index', [
            'notifications' => $query->paginate(15)->withQueryString(),
            'categories'    => $categories,
            'category'      => $category,
            'status'        => $status,
            'totalCount'    => (clone $baseCountQuery)->count(),
            'readCount'     => (clone $baseCountQuery)->whereNotNull('read_at')->count(),
            'unreadCount'   => (clone $baseCountQuery)->whereNull('read_at')->count(),
        ]);
    }

    /** Mark one as read, then go to its authentic mentor page. */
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
            return redirect()->route('mentor.notifications.index');
        }
    }

    /**
     * Resolve the authentic destination URL for a mentor notification.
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

            // If it had an /employee/ or /student/ path stored for a mentor, translate it to /mentor/
            if (str_starts_with($path, '/employee/')) {
                $mentorPath = preg_replace('#^/employee/#', '/mentor/', $path);
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($mentorPath . $query);
            }

            if (str_starts_with($path, '/student/')) {
                $mentorPath = preg_replace('#^/student/#', '/mentor/', $path);
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($mentorPath . $query);
            }

            // If it's a mentor route path, return absolute url for current host
            if (str_starts_with($path, '/mentor/')) {
                $query = !empty($parsed['query']) ? '?' . $parsed['query'] : '';
                return url($path . $query);
            }

            // If it's an internal relative path starting with /
            if (str_starts_with($rawUrl, '/') && !str_starts_with($rawUrl, '//')) {
                return url($rawUrl);
            }
        }

        // 2. Map dynamically by category and type to the exact mentor page
        return match ($category) {
            'mock_interview', 'mock_interviews', 'interviews' =>
                (!empty($data['mock_interview_id'] ?? $data['id'] ?? null) && Route::has('mentor.mock-interviews.show'))
                    ? route('mentor.mock-interviews.show', $data['mock_interview_id'] ?? $data['id'])
                    : route('mentor.mock-interviews.index'),

            'trainings', 'training' =>
                (!empty($data['training_id'] ?? $data['id'] ?? null) && Route::has('mentor.trainings.show'))
                    ? route('mentor.trainings.show', $data['training_id'] ?? $data['id'])
                    : route('mentor.trainings.index'),

            'webinars', 'webinar' =>
                (!empty($data['webinar_id'] ?? $data['id'] ?? null) && Route::has('mentor.webinars.show'))
                    ? route('mentor.webinars.show', $data['webinar_id'] ?? $data['id'])
                    : route('mentor.webinars.index'),

            'workshops', 'workshop' =>
                (!empty($data['workshop_id'] ?? $data['id'] ?? null) && Route::has('mentor.workshops.show'))
                    ? route('mentor.workshops.show', $data['workshop_id'] ?? $data['id'])
                    : route('mentor.workshops.index'),

            'resume', 'resume_review', 'resume_reviews' =>
                (!empty($data['resume_review_id'] ?? $data['review_id'] ?? $data['id'] ?? null) && Route::has('mentor.resume-reviews.show'))
                    ? route('mentor.resume-reviews.show', $data['resume_review_id'] ?? $data['review_id'] ?? $data['id'])
                    : route('mentor.resume-reviews.index'),

            'sessions', 'session' =>
                (!empty($data['session_id']) && Route::has('mentor.sessions.edit'))
                    ? route('mentor.sessions.edit', $data['session_id'])
                    : route('mentor.mentees.index'),

            'mentorship', 'mentee', 'mentees', 'mentor_requests', 'requests', 'mentor' =>
                (!empty($data['mentee_id'] ?? $data['mentee'] ?? null) && Route::has('mentor.mentees.show'))
                    ? route('mentor.mentees.show', $data['mentee_id'] ?? $data['mentee'])
                    : route('mentor.mentees.index'),

            'articles', 'article' =>
                (!empty($data['article_id'] ?? $data['id'] ?? null) && Route::has('mentor.articles.show'))
                    ? route('mentor.articles.show', $data['article_id'] ?? $data['id'])
                    : route('mentor.articles.index'),

            'events', 'event' =>
                Route::has('mentor.events.index')
                    ? route('mentor.events.index')
                    : route('events.portal'),

            default =>
                route('mentor.notifications.index'),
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
