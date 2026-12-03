<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResumeReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResumeReviewManagementController extends Controller
{
    public function index(Request $request)
    {
        $reviews = ResumeReview::with(['student', 'mentor'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        // Read-only list of feedback mentors have already submitted
        $submittedReviews = ResumeReview::with(['student', 'mentor'])
            ->where('status', 'completed')
            ->latest('reviewed_at')
            ->paginate(10, ['*'], 'submitted_page');

        $mentors = User::where('role', 'mentor')->orderBy('name')->get();

        return view('admin.resume-reviews.index', compact('reviews', 'submittedReviews', 'mentors'));
    }

    public function assign(Request $request, ResumeReview $review)
    {
        $data = $request->validate([
            'mentor_id' => ['required', 'exists:users,id'],
        ]);

        $review->update([
            'mentor_id'   => $data['mentor_id'],
            'assigned_by' => Auth::guard('admin')->id(),
            'status'      => 'assigned',
        ]);

        return back()->with('success', 'Resume assigned to mentor.');
    }
}