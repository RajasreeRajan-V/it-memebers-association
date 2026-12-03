<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Http\Request;

class WebinarManagementController extends Controller
{
    /** Admin can only view the webinars mentors have created. */
    public function index(Request $request)
    {
        $webinars = Webinar::with('mentor')
            // drafts are private to the mentor
            ->where('status', '!=', 'draft')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.webinars.index', compact('webinars'));
    }
}