<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\WebinarFeedback;
use Illuminate\Support\Facades\Auth;

class WebinarFeedbackController extends Controller
{
    /** Ratings & reviews students gave for this mentor's webinar (only after it ends). */
    public function index(Webinar $webinar)
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);

        if (! $webinar->hasEnded()) {
            return redirect()
                ->route('mentor.webinars.registrations.index', $webinar)
                ->with('error', 'Student feedback opens after the webinar ends at '
                    . optional($webinar->ends_at)->format('h:i A') . '.');
        }

        $feedbacks = WebinarFeedback::where('webinar_id', $webinar->id)->latest()->get();

        // student names come from registrations (relation already used elsewhere)
        $students = $webinar->registrations()->with('student')->get()->keyBy('student_id');

        $count   = $feedbacks->count();
        $average = $count ? round($feedbacks->avg('rating'), 1) : 0;
        $spread  = collect([5, 4, 3, 2, 1])->mapWithKeys(
            fn ($star) => [$star => $feedbacks->where('rating', $star)->count()]
        );

        return view('mentor.webinars.feedback', compact('webinar', 'feedbacks', 'students', 'count', 'average', 'spread'));
    }
}