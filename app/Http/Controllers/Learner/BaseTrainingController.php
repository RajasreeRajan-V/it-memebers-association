<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Training;
use App\Services\TrainingProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Shared logic for the Student and Employee training portals.
 * Subclasses only declare their portal name, view folder and audience.
 *
 * NOTE: the enrollments table still uses `student_id` for both roles (kept to avoid
 * a risky migration). See README note about renaming it to learner_id later.
 */
abstract class BaseTrainingController extends Controller
{
    /** route prefix: student | employee */
    protected string $portal;
    /** view folder: students.trainings | employees.trainings */
    protected string $viewPath;
    /** audience value that matches this portal in trainings.target_audience */
    protected string $audience;

    public function __construct(protected TrainingProgressService $progress) {}

    /* ------------------------------------------------------------ */
    /*  Catalogue                                                    */
    /* ------------------------------------------------------------ */
    public function index(Request $request)
    {
        $query = Training::published()
            ->with('mentor')
            ->whereIn('target_audience', [$this->audience, 'both'])
            ->addSelect([
                'enrolled_count' => DB::table('enrollments')
                    ->selectRaw('count(*)')->whereColumn('training_id', 'trainings.id'),
                'avg_rating' => DB::table('training_reviews')
                    ->selectRaw('avg(rating)')->whereColumn('training_id', 'trainings.id'),
            ])
            ->withCasts(['enrolled_count' => 'integer', 'avg_rating' => 'float']);

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('technology', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('skill_tags', 'like', "%{$search}%");
            });
        }

        foreach (['category', 'technology', 'level', 'training_type', 'mode', 'language'] as $field) {
            if ($value = $request->query($field)) {
                $query->where($field, $value);
            }
        }

        // Only trainings that still have seats
        if ($request->boolean('available')) {
            $query->where(function ($q) {
                $q->whereNull('max_participants')
                  ->orWhereRaw('(select count(*) from enrollments e where e.training_id = trainings.id) < trainings.max_participants');
            });
        }

        match ($request->query('sort', 'latest')) {
            'popular' => $query->orderByDesc('enrolled_count'),
            'rating'  => $query->orderByDesc('avg_rating'),
            'oldest'  => $query->oldest('published_at'),
            'title'   => $query->orderBy('title'),
            default   => $query->latest('published_at'),
        };

        $trainings = $query->paginate(6)->withQueryString();

        // dropdown sources (only from published trainings)
        $filterOptions = [
            'categories' => Training::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'languages'  => Training::published()->whereNotNull('language')->distinct()->orderBy('language')->pluck('language'),
        ];

        return view($this->viewPath . '.index', compact('trainings', 'filterOptions'));
    }

    public function show(Training $training)
    {
        $this->abortUnlessVisible($training);

        $training->load(['mentor', 'outcomes', 'requirements', 'modules.sessions', 'resources']);

        $enrollment = $this->enrollmentFor($training);

        $enrolledCount = Enrollment::where('training_id', $training->id)->count();
        $reviews = DB::table('training_reviews')
            ->join('enrollments', 'enrollments.id', '=', 'training_reviews.enrollment_id')
            ->join('users', 'users.id', '=', 'enrollments.student_id')
            ->where('training_reviews.training_id', $training->id)
            ->latest('training_reviews.created_at')
            ->limit(10)
            ->get(['training_reviews.rating', 'training_reviews.comment', 'training_reviews.created_at', 'users.name']);
        $avgRating = DB::table('training_reviews')->where('training_id', $training->id)->avg('rating');

        // Resources: "all" visible to everyone, "enrolled" only after enrolling
        $resources = $training->resources->filter(
            fn ($r) => $enrollment || ($r->visibility ?? 'enrolled') === 'all'
        )->values();

        return view($this->viewPath . '.show', compact(
            'training', 'enrollment', 'enrolledCount', 'reviews', 'avgRating', 'resources'
        ));
    }

    /* ------------------------------------------------------------ */
    /*  Enrollment                                                   */
    /* ------------------------------------------------------------ */
    public function enroll(Training $training)
    {
        $this->abortUnlessVisible($training);

        if ($training->registration_deadline && now()->startOfDay()->gt($training->registration_deadline)) {
            return back()->with('error', 'Registration for this training has closed.');
        }

        if ($training->isFull()) {
            return back()->with('error', 'This training has reached its maximum number of participants.');
        }

        Enrollment::firstOrCreate(
            ['training_id' => $training->id, 'student_id' => Auth::id()],
            ['status' => Enrollment::STATUS_ENROLLED, 'progress' => 0, 'enrolled_at' => now()]
        );

        return redirect()
            ->route($this->portal . '.trainings.my-trainings')
            ->with('success', 'You have been enrolled in "' . $training->title . '".');
    }

    public function myTrainings(Request $request)
    {
        $filter = $request->query('filter', 'all'); // all | not_started | in_progress | completed

        $enrollments = Enrollment::with(['training.mentor', 'training.modules.sessions', 'certificate'])
            ->where('student_id', Auth::id())
            ->when($filter === 'not_started', fn ($q) => $q->where('status', '!=', Enrollment::STATUS_COMPLETED)->where('progress', 0))
            ->when($filter === 'in_progress', fn ($q) => $q->where('status', '!=', Enrollment::STATUS_COMPLETED)->where('progress', '>', 0))
            ->when($filter === 'completed', fn ($q) => $q->where('status', Enrollment::STATUS_COMPLETED))
            ->latest('enrolled_at')
            ->paginate(6)
            ->withQueryString();

        $mine = Enrollment::where('student_id', Auth::id());
        $counts = [
            'all'         => (clone $mine)->count(),
            'not_started' => (clone $mine)->where('status', '!=', Enrollment::STATUS_COMPLETED)->where('progress', 0)->count(),
            'in_progress' => (clone $mine)->where('status', '!=', Enrollment::STATUS_COMPLETED)->where('progress', '>', 0)->count(),
            'completed'   => (clone $mine)->where('status', Enrollment::STATUS_COMPLETED)->count(),
        ];

        // completed-session counts per enrollment for "8 of 12 sessions completed"
        $doneCounts = DB::table('training_session_progress')
            ->whereIn('enrollment_id', $enrollments->pluck('id'))
            ->whereNotNull('completed_at')
            ->selectRaw('enrollment_id, count(*) c')
            ->groupBy('enrollment_id')
            ->pluck('c', 'enrollment_id');

        return view($this->viewPath . '.my-trainings', compact('enrollments', 'filter', 'counts', 'doneCounts'));
    }

    /* ------------------------------------------------------------ */
    /*  Learning                                                     */
    /* ------------------------------------------------------------ */
    public function learn(Training $training)
    {
        $enrollment = $this->enrollmentFor($training, true);

        $training->load(['modules.sessions', 'resources']);

        $enrollment->update([
            'status'           => $enrollment->status === Enrollment::STATUS_ENROLLED
                                    ? Enrollment::STATUS_IN_PROGRESS : $enrollment->status,
            'last_accessed_at' => now(),
        ]);

        $completedIds = $this->progress->completedSessionIds($enrollment);
        $blockers     = $enrollment->status === Enrollment::STATUS_COMPLETED
            ? [] : $this->progress->blockers($enrollment, $training);
        $enrollment->refresh();

        $review = DB::table('training_reviews')->where('enrollment_id', $enrollment->id)->first();

        return view($this->viewPath . '.learn', compact('training', 'enrollment', 'completedIds', 'blockers', 'review'));
    }

    /** Mark one session complete / incomplete. Progress is computed server-side. */
    public function toggleSession(Request $request, Training $training, int $session)
    {
        $enrollment = $this->enrollmentFor($training, true);

        $pct = $this->progress->markSession($enrollment, $training, $session, $request->boolean('completed', true));

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'progress' => $pct]);
        }

        return back()->with('success', 'Progress updated.');
    }

    /** Kept for backwards compatibility: ignores the posted number and recalculates. */
    public function updateProgress(Request $request, Training $training)
    {
        $enrollment = $this->enrollmentFor($training, true);

        return response()->json([
            'success'  => true,
            'progress' => $this->progress->recalculate($enrollment, $training),
        ]);
    }

    public function complete(Training $training)
    {
        $enrollment = $this->enrollmentFor($training, true);

        $result = $this->progress->complete($enrollment, $training);

        return redirect()
            ->route($result['ok'] ? $this->portal . '.trainings.my-trainings' : $this->portal . '.trainings.learn', $training)
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function certificate(Training $training)
    {
        $enrollment = $this->enrollmentFor($training, true);
        abort_unless($enrollment->status === Enrollment::STATUS_COMPLETED, 404);

        $certificate = $enrollment->certificate()->firstOrFail();

        return view($this->viewPath . '.certificate', compact('training', 'certificate'));
    }

    /* ------------------------------------------------------------ */
    /*  Feedback                                                     */
    /* ------------------------------------------------------------ */
    public function review(Request $request, Training $training)
    {
        $enrollment = $this->enrollmentFor($training, true);
        abort_unless($enrollment->status === Enrollment::STATUS_COMPLETED, 403);

        $data = $request->validate([
            'rating'            => 'required|integer|between:1,5',
            'content_rating'    => 'nullable|integer|between:1,5',
            'mentor_rating'     => 'nullable|integer|between:1,5',
            'usefulness_rating' => 'nullable|integer|between:1,5',
            'comment'           => 'nullable|string|max:2000',
        ]);

        DB::table('training_reviews')->updateOrInsert(
            ['enrollment_id' => $enrollment->id],
            $data + ['training_id' => $training->id, 'updated_at' => now(), 'created_at' => now()]
        );

        return back()->with('success', 'Thanks for your feedback!');
    }

    /* ------------------------------------------------------------ */
    /*  Helpers                                                      */
    /* ------------------------------------------------------------ */
    protected function enrollmentFor(Training $training, bool $orFail = false): ?Enrollment
    {
        $query = Enrollment::where('training_id', $training->id)->where('student_id', Auth::id());

        return $orFail ? $query->firstOrFail() : $query->first();
    }

    protected function abortUnlessVisible(Training $training): void
    {
        abort_unless($training->status === Training::STATUS_PUBLISHED, 404);
        abort_unless(in_array($training->target_audience ?? 'both', [$this->audience, 'both'], true), 404);
    }
}