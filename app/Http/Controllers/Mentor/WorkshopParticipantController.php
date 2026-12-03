<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Concerns\ResolvesMember;
use App\Http\Controllers\Controller;
use App\Models\Workshop;
use App\Models\WorkshopResource;
use App\Models\WorkshopSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorkshopParticipantController extends Controller
{
    use ResolvesMember;

    public function index(Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $registrations = $workshop->registrations()
            ->with(['member', 'submission'])
            ->latest()
            ->get();

        return view('mentor.workshops.participants', compact('workshop', 'registrations'));
    }

    public function updateAttendance(Request $request, Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $request->validate([
            'attendance'   => 'required|array',
            'attendance.*' => 'in:pending,present,absent',
        ]);

        foreach ($request->attendance as $registrationId => $status) {
            $registration = $workshop->registrations()->find($registrationId);
            if (! $registration) {
                continue;
            }

            $registration->attendance = $status;

            // Certificate goes to participants who attended
            if ($workshop->certificate_available && $status === 'present' && ! $registration->certificate_issued_at) {
                $registration->certificate_issued_at = now();
            }
            if ($status !== 'present') {
                $registration->certificate_issued_at = null;
            }

            $registration->save();
        }

        return back()->with('success', 'Attendance saved.');
    }

    public function evaluate(Request $request, WorkshopSubmission $submission)
    {
        $workshop = $submission->workshop;
        $this->authorizeOwner($workshop);

        $data = $request->validate([
            'status'         => 'required|in:reviewed,needs_changes',
            'score'          => 'nullable|integer|min:0|max:100',
            'mentor_remarks' => 'nullable|string|max:3000',
        ]);

        $submission->update($data + ['reviewed_at' => now()]);

        return back()->with('success', 'Evaluation saved.');
    }

    public function storeResource(Request $request, Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $data = $request->validate([
            'title' => 'required|string|max:200',
            'type'  => 'required|in:link,file',
            'url'   => 'required_if:type,link|nullable|url|max:500',
            'file'  => 'required_if:type,file|nullable|file|max:20480',
        ]);

        $payload = ['title' => $data['title'], 'type' => $data['type']];

        if ($data['type'] === 'file') {
            $payload['file_path'] = $request->file('file')->store('workshops/resources', 'public');
        } else {
            $payload['url'] = $data['url'];
        }

        $workshop->resources()->create($payload);

        return back()->with('success', 'Resource added.');
    }

    public function destroyResource(WorkshopResource $resource)
    {
        $this->authorizeOwner($resource->workshop);

        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }
        $resource->delete();

        return back()->with('success', 'Resource removed.');
    }

    public function updateRecording(Request $request, Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $workshop->update($request->validate(['recording_url' => 'required|url|max:500']));

        return back()->with('success', 'Recording link saved.');
    }

    private function authorizeOwner(Workshop $workshop): void
    {
        abort_unless((int) $workshop->mentor_id === (int) $this->member()->id, 403);
    }
}