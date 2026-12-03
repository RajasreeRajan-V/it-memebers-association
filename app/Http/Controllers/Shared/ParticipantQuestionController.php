<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Students and employees ask questions here. */
class ParticipantQuestionController extends Controller
{
    public function store(Request $request, Webinar $webinar)
    {
        abort_unless($webinar->qa_enabled, 404);

        $isApproved = $webinar->registrations()
            ->where('student_id', Auth::id())
            ->where('status', 'approved')
            ->exists();

        abort_unless($isApproved, 403, 'Only registered participants can ask questions.');

        $data = $request->validate([
            'question' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $webinar->questions()->create([
            'user_id'  => Auth::id(),
            'question' => trim($data['question']),
        ]);

        return back()->with('success', 'Your question was sent to the mentor.');
    }
}