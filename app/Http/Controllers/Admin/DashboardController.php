<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\LegalRequest;
use App\Models\Mentorship;
use App\Models\MentorshipRequest;
use App\Models\MentorshipSession;
use App\Models\ResumeReview;
use App\Models\StartupProfile;
use App\Models\Training;
use App\Models\User;
use App\Models\Webinar;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /** Rows per page for the paginated lists. */
    private const PER_PAGE = 3;

    /**
     * Run a query safely: if a table/column/model is missing the dashboard
     * still loads and that widget simply shows the default value.
     */
    private function safe(callable $callback, $default = 0)
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            report($e);
            return $default;
        }
    }

    private function emptyPage(): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, self::PER_PAGE);
    }

    public function index()
    {
        $roles = ['employer', 'employee', 'student', 'freelancer', 'mentor', 'investor'];

        /*
        |--------------------------------------------------------------------------
        | Overview tiles
        |--------------------------------------------------------------------------
        */
        $stats = [
            'members'     => $this->safe(fn () => User::whereIn('role', $roles)->count()),
            'active'      => $this->safe(fn () => User::whereIn('role', $roles)->where('status', 'active')->count()),
            'pending'     => $this->safe(fn () => User::where('verification_status', 'pending')->where('role', '!=', 'admin')->count()),
            'articles'    => $this->safe(fn () => Article::count()),
            'legal'       => $this->safe(fn () => LegalRequest::count()),
            'mentorships' => $this->safe(fn () => Mentorship::where('status', 'active')->count()),
            'messages'    => $this->safe(function () {
                if (! class_exists(\App\Models\ContactMessage::class) || ! Schema::hasTable('contact_messages')) {
                    return 0;
                }
                return \App\Models\ContactMessage::where('is_read', false)->count();
            }),
        ];

        $newThisMonth = $this->safe(
            fn () => User::whereIn('role', $roles)->where('created_at', '>=', now()->startOfMonth())->count()
        );

        /*
        |--------------------------------------------------------------------------
        | Waiting for action (same rules as the sidebar badges)
        |--------------------------------------------------------------------------
        */
        $queue = [
            [
                'label' => 'Registrations',
                'icon'  => 'fa-user-check',
                'color' => '#3376f2',
                'count' => $stats['pending'],
                'route' => 'admin.registrations.index',
            ],
            [
                'label' => 'Articles',
                'icon'  => 'fa-newspaper',
                'color' => '#8b5cf6',
                'count' => $this->safe(fn () => Article::where('status', 'pending')->count()),
                'route' => 'admin.articles.index',
            ],
            [
                'label' => 'Legal Help',
                'icon'  => 'fa-scale-balanced',
                'color' => '#f59e0b',
                'count' => $this->safe(fn () => LegalRequest::where('status', 'submitted')->count()),
                'route' => 'admin.legal-help.index',
            ],
            [
                'label' => 'Startups',
                'icon'  => 'fa-rocket',
                'color' => '#ec4899',
                'count' => $this->safe(fn () => StartupProfile::where('status', 'pending')->count()),
                'route' => 'admin.startups.index',
            ],
            [
                'label' => 'Mentorship Verification',
                'icon'  => 'fa-user-tie',
                'color' => '#10b981',
                'count' => $this->safe(fn () => MentorshipRequest::where('status', 'admin_verification')->count()),
                'route' => 'admin.mentorship.pending',
            ],
            [
                'label' => 'Resume Reviews',
                'icon'  => 'fa-file-lines',
                'color' => '#06b6d4',
                'count' => $this->safe(fn () => ResumeReview::where('status', 'pending')->count()),
                'route' => 'admin.resume-reviews.index',
            ],
            [
                'label' => 'Webinars',
                'icon'  => 'fa-video',
                'color' => '#f97316',
                'count' => $this->safe(fn () => Webinar::where('status', 'pending')->count()),
                'route' => 'admin.webinars.index',
            ],
            [
                'label' => 'Trainings',
                'icon'  => 'fa-chalkboard-user',
                'color' => '#6366f1',
                'count' => $this->safe(fn () => Training::where('status', Training::STATUS_PENDING_APPROVAL)->count()),
                'route' => 'admin.trainings.index',
            ],
        ];

        $queueTotal = collect($queue)->sum('count');
        $queueMax   = max(1, collect($queue)->max('count'));

        /*
        |--------------------------------------------------------------------------
        | Pie chart: members by role
        |--------------------------------------------------------------------------
        */
        $roleCounts = $this->safe(
            fn () => User::selectRaw('role, COUNT(*) as total')
                ->whereIn('role', $roles)
                ->groupBy('role')
                ->pluck('total', 'role')
                ->toArray(),
            []
        );

        $roleChart = [
            'labels' => array_map('ucfirst', $roles),
            'data'   => array_map(fn ($r) => (int) ($roleCounts[$r] ?? 0), $roles),
        ];

        /*
        |--------------------------------------------------------------------------
        | Bar chart: new members, last 6 months
        |--------------------------------------------------------------------------
        */
        $growthLabels = [];
        $growthData   = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);

            $growthLabels[] = $month->format('M Y');
            $growthData[]   = $this->safe(
                fn () => User::whereIn('role', $roles)
                    ->whereBetween('created_at', [
                        $month->copy()->startOfMonth(),
                        $month->copy()->endOfMonth(),
                    ])
                    ->count()
            );
        }

        $growthChart = ['labels' => $growthLabels, 'data' => $growthData];

        /*
        |--------------------------------------------------------------------------
        | Doughnut: legal requests by status, Bars: articles by status
        |--------------------------------------------------------------------------
        */
        $legalStatus = $this->safe(
            fn () => LegalRequest::selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
            []
        );

        $articleStatus = $this->safe(
            fn () => Article::selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
            []
        );

        /*
        |--------------------------------------------------------------------------
        | Latest activity (paginated, each list has its own page parameter)
        |--------------------------------------------------------------------------
        */
        $latestMembers = $this->safe(
            fn () => User::whereIn('role', $roles)
                ->latest('id')
                ->paginate(self::PER_PAGE, ['*'], 'members_page')
                ->fragment('members-card')
                ->withQueryString(),
            $this->emptyPage()
        );

        $latestArticles = $this->safe(
            fn () => Article::with('author')
                ->latest()
                ->paginate(self::PER_PAGE, ['*'], 'articles_page')
                ->fragment('articles-card')
                ->withQueryString(),
            $this->emptyPage()
        );

        $latestLegal = $this->safe(
            fn () => LegalRequest::with('employee')
                ->latest()
                ->paginate(self::PER_PAGE, ['*'], 'legal_page')
                ->fragment('legal-card')
                ->withQueryString(),
            $this->emptyPage()
        );

        $upcoming = $this->safe(
            fn () => MentorshipSession::where('scheduled_at', '>=', now())
                ->orderBy('scheduled_at')
                ->paginate(self::PER_PAGE, ['*'], 'sessions_page')
                ->fragment('sessions-card')
                ->withQueryString(),
            $this->emptyPage()
        );

        /*
        |--------------------------------------------------------------------------
        | Calendar events (mentorship sessions)
        |--------------------------------------------------------------------------
        */
        $calendarEvents = $this->safe(function () {
            return MentorshipSession::whereBetween('scheduled_at', [
                    now()->subMonths(2)->startOfMonth(),
                    now()->addMonths(4)->endOfMonth(),
                ])
                ->orderBy('scheduled_at')
                ->get()
                ->map(fn ($s) => [
                    'date'  => $s->scheduled_at->format('Y-m-d'),
                    'time'  => $s->scheduled_at->format('h:i A'),
                    'title' => 'Mentorship session',
                ])
                ->values()
                ->toArray();
        }, []);

        $admin = Auth::guard('admin')->user();

        return view('admin.dashboard', compact(
            'admin',
            'stats',
            'newThisMonth',
            'queue',
            'queueTotal',
            'queueMax',
            'roleChart',
            'growthChart',
            'legalStatus',
            'articleStatus',
            'latestMembers',
            'latestArticles',
            'latestLegal',
            'calendarEvents',
            'upcoming'
        ));
    }
}