<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\ResumeReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResumeReviewController extends Controller
{
    /**
     * Tab => statuses that belong in it.
     * Student/admin set "assigned"; "pending" is kept for older rows.
     */
    private const TABS = [
        'pending'     => ['pending', 'assigned'],
        'in_progress' => ['in_review'],
        'reviewed'    => ['completed'],
        'all'         => null, // no status filter
    ];

    // List of this mentor's resume reviews + the selected one (first on the page by default)
    public function index(Request $request)
    {
        return $this->render($request, null);
    }

    // Open a specific review (same screen, that review selected)
    public function show(Request $request, ResumeReview $review)
    {
        $this->authorizeMentor($review);

        // Opening a fresh request moves it to "In Progress"
        if (in_array($review->status, ['pending', 'assigned'], true)) {
            $review->update(['status' => 'in_review']);
        }

        return $this->render($request, $review);
    }

    // Mentor submits feedback. It goes straight to the student/employee, no admin approval.
    public function submit(Request $request, ResumeReview $review)
    {
        $this->authorizeMentor($review);

        $data = $request->validate([
            'overall_rating'      => ['required', 'integer', 'between:1,5'],
            'resume_quality'      => ['required', 'integer', 'between:1,5'],
            'relevance'           => ['required', 'integer', 'between:1,5'],
            'presentation'        => ['required', 'integer', 'between:1,5'],
            'strengths'           => ['required', 'string'],
            'areas_to_improve'    => ['required', 'string'],
            'additional_comments' => ['nullable', 'string'],
        ]);

        $review->update($data + [
            'status'      => 'completed',
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('mentor.resume-reviews.show', [
                'review' => $review,
                'tab'    => $request->input('tab', 'reviewed'),
                'q'      => $request->input('q'),
            ])
            ->with('success', 'Review submitted. The student can now see it.');
    }

    /* ---------------------------------------------------------
       Helpers
    --------------------------------------------------------- */

    private function authorizeMentor(ResumeReview $review): void
    {
        abort_unless((int) $review->mentor_id === (int) Auth::id(), 403);
    }

    private function render(Request $request, ?ResumeReview $selected)
    {
        $tab    = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'pending';
        $search = trim((string) $request->query('q', ''));

        $base = ResumeReview::where('mentor_id', Auth::id());

        // Tab counts (shown on the tabs and the hero)
        $counts = [];
        foreach (self::TABS as $key => $statuses) {
            $counts[$key] = (clone $base)
                ->when($statuses, fn ($q) => $q->whereIn('status', $statuses))
                ->count();
        }

        // Review list for the active tab (+ search by student name, review type, goal or focus/skills)
        $reviews = (clone $base)
            ->with(['student.studentRegistration'])
            ->when(self::TABS[$tab], fn ($q, $statuses) => $q->whereIn('status', $statuses))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->whereHas('student', fn ($s) => $s->where('name', 'like', "%{$search}%"))
                      ->orWhere('review_type', 'like', "%{$search}%")
                      ->orWhere('goal', 'like', "%{$search}%")
                      ->orWhere('feedback_focus', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Selected review: the one requested, otherwise the first on this page
        if (!$selected) {
            $selected = $reviews->first();
        }

        if ($selected) {
            $selected->loadMissing(['student.studentRegistration']);
        }

        // Earlier completed reviews this mentor wrote for the same student
        $reviewHistory = $selected
            ? ResumeReview::where('mentor_id', Auth::id())
                ->where('student_id', $selected->student_id)
                ->where('id', '!=', $selected->id)
                ->where('status', 'completed')
                ->latest('reviewed_at')
                ->limit(5)
                ->get()
            : collect();

        return view('mentor.resume-reviews.index', compact(
            'reviews',
            'selected',
            'reviewHistory',
            'counts',
            'tab',
            'search'
        ));
    }
}