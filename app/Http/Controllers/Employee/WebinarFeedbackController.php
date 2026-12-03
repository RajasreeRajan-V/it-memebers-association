<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebinarFeedbackController extends Controller
{
    public function store(Request $request, Webinar $webinar)
    {
        // Feedback opens only after the webinar's end time.
        if (! $webinar->hasEnded()) {
            return back()->with('error', 'Feedback opens after the webinar ends at '
                . optional($webinar->ends_at)->format('h:i A') . '.');
        }

        $registration = $webinar->registrations()
            ->where('student_id', Auth::id())
            ->first();

        // Only participants the mentor marked as attended can review.
        abort_unless($registration && $registration->attendance_status === 'attended', 403,
            'Only participants who attended can leave feedback.');

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'review'  => ['nullable', 'string', 'max:1000'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        // The student form posts "review"; older code used "comment". Accept both.
        $text = $data['review'] ?? $data['comment'] ?? null;

        // One feedback per participant per webinar.
        $webinar->feedback()->updateOrCreate(
            ['student_id' => Auth::id()],
            ['rating' => $data['rating'], 'review' => $text]
        );

        return back()->with('success', 'Thank you for your feedback!');
    }
}