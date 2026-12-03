<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    /**
     * List every training mentors have created (drafts stay private to the mentor).
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = Training::with('mentor')
            ->where('status', '!=', Training::STATUS_DRAFT)
            ->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $trainings = $query->paginate(10)->withQueryString();

        return view('admin.trainings.index', compact('trainings', 'status'));
    }

    /**
     * Show full training details (view only).
     */
    public function show(Training $training)
    {
        $training->load(['mentor', 'outcomes', 'requirements', 'modules.sessions', 'resources']);

        return view('admin.trainings.show', compact('training'));
    }

    /**
     * Optional moderation: take a published training off the student catalogue.
     * Remove this method and its route if admins should have no control at all.
     */
    public function unpublish(Training $training)
    {
        abort_unless($training->status === Training::STATUS_PUBLISHED, 422, 'Only published trainings can be unpublished.');

        $training->update([
            'status'       => Training::STATUS_DRAFT,
            'published_at' => null,
        ]);

        return back()->with('success', 'Training unpublished and returned to the mentor as a draft.');
    }
}