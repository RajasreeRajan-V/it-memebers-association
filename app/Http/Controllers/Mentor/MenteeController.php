<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Mentorship;
use App\Models\MentorshipRequest;
use App\Models\MentorshipSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MenteeController extends Controller
{
    /** Rows per page for each paginated section on the dashboard. */
    private const REQUESTS_PER_PAGE  = 3;
    private const MENTEES_PER_PAGE   = 5;
    private const SESSIONS_PER_PAGE  = 5;
    private const COMPLETED_PER_PAGE = 3;

    /**
     * GET /mentor/mentees
     *
     * Mentor "My Mentees" dashboard:
     * statistics, pending requests, active mentees,
     * upcoming sessions and completed mentorships.
     *
     * Every list is paginated with its OWN page key, so changing the page in
     * one section does not reset the others:
     *   ?requests_page=2&mentees_page=2&sessions_page=3&completed_page=1
     *
     * "All Mentorship Requests" also accepts filters (kept in the pagination links):
     *   ?type=Technical&level=Student&availability=Weekend&q=laravel&sort=az
     */
    public function index(Request $request)
    {
        $mentorId = Auth::id();

        /* ------------------------------ STATISTICS ------------------------------ */

        $stats = [
            'active_count' => Mentorship::where('mentor_id', $mentorId)
                ->where('status', 'active')
                ->count(),

            'pending_count' => MentorshipRequest::where('mentor_id', $mentorId)
                ->where('status', 'pending')
                ->count(),

            'completed_count' => Mentorship::where('mentor_id', $mentorId)
                ->where('status', 'completed')
                ->count(),

            'upcoming_sessions_count' => MentorshipSession::whereHas(
                    'mentorship',
                    function ($query) use ($mentorId) {
                        $query->where('mentor_id', $mentorId)
                            ->where('status', 'active');
                    }
                )
                ->where('starts_at', '>=', now())
                ->count(),
        ];

        /* ------------------- LATEST PENDING REQUESTS (hero panel) ------------------- */

        $latestRequests = MentorshipRequest::where('mentor_id', $mentorId)
            ->where('status', 'pending')
            ->with('student')
            ->latest()
            ->take(3)
            ->get();

        /* ------------------ ALL MENTORSHIP REQUESTS (paginated + filters) ------------------ */

        $hasColumn = fn (string $column) => Schema::hasColumn('mentorship_requests', $column);

        $type         = trim((string) $request->query('type', ''));
        $level        = trim((string) $request->query('level', ''));
        $availability = trim((string) $request->query('availability', ''));
        $search       = trim((string) $request->query('q', ''));
        $sort         = (string) $request->query('sort', 'recent');

        $availabilityColumns = array_values(array_filter(
            ['availability', 'preferred_availability'],
            $hasColumn
        ));

        $requestsQuery = MentorshipRequest::where('mentor_id', $mentorId)
            ->where('status', 'pending')
            ->with('student.studentRegistration');

        if ($type !== '' && $hasColumn('request_type')) {
            $requestsQuery->where('request_type', $type);
        }

        if ($level !== '' && $hasColumn('experience_level')) {
            $requestsQuery->where('experience_level', $level);
        }

        if ($availability !== '' && ! empty($availabilityColumns)) {
            $requestsQuery->where(function ($w) use ($availabilityColumns, $availability) {
                foreach ($availabilityColumns as $column) {
                    $w->orWhere($column, $availability);
                }
            });
        }

        if ($search !== '') {
            $like = '%' . $search . '%';

            $requestsQuery->where(function ($w) use ($like, $hasColumn) {
                $w->where('career_goal', 'like', $like);

                if ($hasColumn('request_type')) {
                    $w->orWhere('request_type', 'like', $like);
                }

                $w->orWhereHas('student', function ($s) use ($like) {
                    $s->where('name', 'like', $like);
                });
            });
        }

        if ($sort === 'az' || $sort === 'za') {
            $requestsQuery
                ->withAggregate('student', 'name')
                ->orderBy('student_name', $sort === 'az' ? 'asc' : 'desc');
        } elseif ($sort === 'oldest') {
            $requestsQuery->oldest();
        } else {
            $requestsQuery->latest();
        }

        $pendingRequests = $requestsQuery
            ->paginate(self::REQUESTS_PER_PAGE, ['*'], 'requests_page')
            ->withQueryString()
            ->fragment('all-requests');

        /* ------------------------------ ACTIVE MENTEES ------------------------------ */

        $activeMentees = Mentorship::where('mentor_id', $mentorId)
            ->where('status', 'active')
            ->with([
                'student.studentRegistration',
            ])

            // Total number of sessions per mentee (used by the "Sessions" column)
            ->withCount('sessions')

            // Average rating across ALL rated sessions
            ->withAvg(
                [
                    'sessions as avg_rating' => function ($q) {
                        $q->join(
                            'mentorship_feedbacks',
                            'mentorship_feedbacks.session_id',
                            '=',
                            'mentorship_sessions.id'
                        );
                    },
                ],
                'mentorship_feedbacks.rating'
            )
            ->latest()
            ->paginate(self::MENTEES_PER_PAGE, ['*'], 'mentees_page')
            ->withQueryString()
            ->fragment('active-mentees');

        /* ----------------------------- UPCOMING SESSIONS ----------------------------- */

        $upcomingSessions = MentorshipSession::with([
                'mentorship.student.studentRegistration',
            ])
            ->whereHas('mentorship', function ($query) use ($mentorId) {
                $query->where('mentor_id', $mentorId)
                    ->where('status', 'active');
            })
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at', 'asc')
            ->paginate(self::SESSIONS_PER_PAGE, ['*'], 'sessions_page')
            ->through(function ($session) {
                return [
                    'session' => $session,
                    'mentee'  => $session->mentorship,
                ];
            })
            ->withQueryString()
            ->fragment('upcoming-sessions');

        /* --------------------------- COMPLETED MENTORSHIPS --------------------------- */

        $completed = Mentorship::where('mentor_id', $mentorId)
            ->where('status', 'completed')
            ->with('student')
            ->latest()
            ->paginate(self::COMPLETED_PER_PAGE, ['*'], 'completed_page')
            ->withQueryString()
            ->fragment('completed-mentorships');

        return view('mentor.mentees.index', compact(
            'stats',
            'latestRequests',
            'pendingRequests',
            'activeMentees',
            'upcomingSessions',
            'completed'
        ));
    }


    /**
     * GET /mentor/mentees/{mentee}
     *
     * Mentee details page.
     *
     * - $mentee->sessions (all sessions) is still loaded, because the stats,
     *   "Next Session" card and the in-progress notes cards need the full list.
     * - $historySessions is the paginated list used only by the
     *   "Session History" table.
     */
    public function show(Mentorship $mentee)
    {
        abort_unless($mentee->mentor_id === Auth::id(), 403);

        $mentee->load([
            'student.studentRegistration',

            'sessions' => function ($q) {
                $q->orderByDesc('starts_at');
            },

            'sessions.feedback',
        ]);

        $upcoming = $mentee->upcomingSession();

        $avgRating = $mentee->sessions
            ->pluck('feedback.rating')
            ->filter()
            ->avg();

        $ratedCount = $mentee->sessions
            ->pluck('feedback')
            ->filter()
            ->count();

        // Paginated Session History (4 per page).
        // - 'sessions_page' keeps its own page key in the URL
        // - fragment() jumps back to the #session-history section on page change
        $historySessions = $mentee->sessions()
            ->with('feedback')
            ->orderByDesc('starts_at')
            ->paginate(4, ['*'], 'sessions_page')
            ->withQueryString()
            ->fragment('session-history');

        return view('mentor.mentees.show', [
            'mentorship'      => $mentee,
            'upcoming'        => $upcoming,
            'avgRating'       => $avgRating,
            'ratedCount'      => $ratedCount,
            'historySessions' => $historySessions,
        ]);
    }


    /**
     * POST /mentor/mentees/{mentee}/remove
     *
     * Mentor removes an active mentee.
     * - Cancels every session that has not finished yet
     * - Marks the mentorship as "removed"
     * - Removed mentees disappear from "Active Mentees"
     *   and are NOT counted as completed.
     */
    public function remove(Request $request, Mentorship $mentee)
    {
        abort_unless($mentee->mentor_id === Auth::id(), 403);

        if ($mentee->status !== 'active') {
            return back()->with('error', 'Only active mentees can be removed.');
        }

        $data = $request->validate([
            'removal_reason' => ['required', 'string', 'max:100'],
            'removal_notes'  => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($mentee, $data) {

            // Cancel any session that has not been completed yet
            $mentee->sessions()
                ->whereIn('status', ['scheduled', 'confirmed', 'in_progress'])
                ->update(['status' => 'cancelled']);

            $mentee->update([
                'status'            => 'removed',
                'completion_reason' => $data['removal_reason'],
                'completion_notes'  => $data['removal_notes'] ?? null,
                'completed_at'      => now(),
            ]);
        });

        // TODO: notify the student (email / in-app notification)

        return redirect()
            ->route('mentor.mentees.index')
            ->with(
                'success',
                ($mentee->student->name ?? 'The mentee') . ' has been removed from your mentees.'
            );
    }


    /**
     * POST /mentor/mentees/requests/{mentorshipRequest}/accept
     */
    public function acceptRequest(MentorshipRequest $mentorshipRequest)
    {
        abort_unless($mentorshipRequest->mentor_id === Auth::id(), 403);

        abort_unless(
            $mentorshipRequest->status === 'pending',
            422,
            'Request already handled.'
        );

        $mentorshipRequest->update([
            'status'      => 'accepted',
            'accepted_at' => now(),
        ]);

        Mentorship::firstOrCreate(
            [
                'mentorship_request_id' => $mentorshipRequest->id,
            ],
            [
                'student_id'  => $mentorshipRequest->student_id,
                'mentor_id'   => $mentorshipRequest->mentor_id,
                'career_goal' => $mentorshipRequest->career_goal,
                'status'      => 'active',
                'started_at'  => now(),
            ]
        );

        return back()->with(
            'success',
            'Request accepted. ' .
            ($mentorshipRequest->student->name ?? 'The student') .
            ' is now your active mentee — schedule the first session.'
        );
    }


    /**
     * POST /mentor/mentees/requests/{mentorshipRequest}/reject
     */
    public function rejectRequest(MentorshipRequest $mentorshipRequest)
    {
        abort_unless($mentorshipRequest->mentor_id === Auth::id(), 403);

        abort_unless(
            $mentorshipRequest->status === 'pending',
            422,
            'Request already handled.'
        );

        $mentorshipRequest->update([
            'status' => 'rejected',
        ]);

        // TODO: notify student by email / notification.

        return back()->with('success', 'Request rejected.');
    }


    /**
     * POST /mentor/mentees/requests/{mentorshipRequest}/suggest-time
     */
    public function suggestTime(Request $request, MentorshipRequest $mentorshipRequest)
    {
        abort_unless($mentorshipRequest->mentor_id === Auth::id(), 403);

        abort_unless(
            $mentorshipRequest->status === 'pending',
            422,
            'Request already handled.'
        );

        $data = $request->validate([
            'suggested_date'  => ['required', 'date', 'after_or_equal:today'],
            'suggested_time'  => ['required', 'string', 'max:100'],
            'suggestion_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $mentorshipRequest->update([
            'status'          => 'time_suggested',
            'suggested_date'  => $data['suggested_date'],
            'suggested_time'  => $data['suggested_time'],
            'suggestion_note' => $data['suggestion_note'] ?? null,
        ]);

        return back()->with(
            'success',
            'Alternative time sent to the student for their response.'
        );
    }
}