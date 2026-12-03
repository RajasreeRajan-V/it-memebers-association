<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\WebinarFeedback;
use App\Models\WebinarRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebinarFeedbackController extends Controller
{
    public function store(Request $request, Webinar $webinar)
    {
        $userId = Auth::id();

        $registration = WebinarRegistration::where('webinar_id', $webinar->id)
            ->where('student_id', $userId)
            ->first();

        abort_unless($registration, 404);
        abort_unless(
            $registration->attendance_status === 'attended',
            403,
            'You can only review a webinar you attended.'
        );

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        WebinarFeedback::updateOrCreate(
            ['webinar_id' => $webinar->id, 'student_id' => $userId],
            ['rating' => $data['rating'], 'review' => $data['review'] ?? null]
        );

        return back()->with('success', 'Thanks for your feedback!');
    }
}
