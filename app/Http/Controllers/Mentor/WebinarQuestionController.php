<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\WebinarQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Mentor side of Q&A: list, answer, hide/unhide. */
class WebinarQuestionController extends Controller
{
    public function index(Webinar $webinar)
    {
        $this->authorizeOwner($webinar);

        $questions = $webinar->questions()->with('user')->latest()->get();

        return view('mentor.webinars.questions', compact('webinar', 'questions'));
    }

    public function answer(Request $request, Webinar $webinar, WebinarQuestion $question)
    {
        $this->authorizeOwner($webinar);
        abort_unless($question->webinar_id === $webinar->id, 404);

        $data = $request->validate(['answer' => ['required', 'string', 'max:2000']]);

        $question->update(['answer' => $data['answer'], 'answered_at' => now()]);

        return back()->with('success', 'Answer posted.');
    }

    public function toggleHidden(Webinar $webinar, WebinarQuestion $question)
    {
        $this->authorizeOwner($webinar);
        abort_unless($question->webinar_id === $webinar->id, 404);

        $question->update(['is_hidden' => ! $question->is_hidden]);

        return back()->with('success', $question->is_hidden ? 'Question hidden.' : 'Question visible again.');
    }

    private function authorizeOwner(Webinar $webinar): void
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);
        abort_unless($webinar->qa_enabled, 404);
    }
}
