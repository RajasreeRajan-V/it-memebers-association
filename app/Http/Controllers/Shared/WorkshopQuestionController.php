<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use App\Models\WorkshopQuestion;
use App\Models\WorkshopRegistration;
use Illuminate\Http\Request;

class WorkshopQuestionController extends Controller
{
    /** Student / employee asks a question. */
    public function store(Request $request, Workshop $workshop)
    {
        abort_unless($workshop->allow_qa, 403, 'Questions are not enabled for this workshop.');

        $registered = WorkshopRegistration::where('workshop_id', $workshop->id)
            ->where('member_id', auth()->id())
            ->exists();
        abort_unless($registered, 403, 'Register for the workshop to ask a question.');

        $data = $request->validate(['question' => 'required|string|max:1000']);

        WorkshopQuestion::create([
            'workshop_id' => $workshop->id,
            'member_id'   => auth()->id(),
            'question'    => $data['question'],
        ]);

        return back()->with('success', 'Your question was sent to the mentor.');
    }

    /** Mentor answers a question. */
    public function answer(Request $request, Workshop $workshop, WorkshopQuestion $question)
    {
        $this->authorizeMentor($workshop, $question);

        $data = $request->validate(['answer' => 'required|string|max:2000']);

        $question->update([
            'answer'      => $data['answer'],
            'answered_at' => now(),
        ]);

        return back()->with('success', 'Answer saved.');
    }

    /** Mentor hides / shows a question. */
    public function toggle(Workshop $workshop, WorkshopQuestion $question)
    {
        $this->authorizeMentor($workshop, $question);

        $question->update(['is_hidden' => ! $question->is_hidden]);

        return back()->with('success', 'Question updated.');
    }

    private function authorizeMentor(Workshop $workshop, WorkshopQuestion $question): void
    {
        abort_unless((int) $workshop->mentor_id === (int) auth()->id(), 403);
        abort_unless((int) $question->workshop_id === (int) $workshop->id, 404);
    }
}
