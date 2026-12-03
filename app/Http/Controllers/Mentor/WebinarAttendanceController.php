<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\WebinarResource;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WebinarAttendanceController extends Controller
{
    private const STATUSES = ['registered', 'joined', 'attended', 'absent'];

    /**
     * Attendance sheet + resource manager.
     */
    public function edit(Webinar $webinar)
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);

        $registrations = $webinar->registrations()
            ->with('student')
            ->where('status', 'approved')   // waitlisted students are not on the sheet
            ->orderBy('id')
            ->get();

        $resources = $webinar->resources()->latest()->get();

        return view('mentor.webinars.attendance', [
            'webinar'       => $webinar,
            'registrations' => $registrations,
            'resources'     => $resources,
            'canMark'       => $webinar->hasEnded(),   // only after the end time
        ]);
    }

    /**
     * Save attendance (only after the webinar has ended).
     * Students saved as "attended" can download their certificate and leave feedback.
     */
    public function updateAttendance(Request $request, Webinar $webinar)
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);

        if (! $webinar->hasEnded()) {
            return back()->with('error',
                'Attendance can be marked only after the webinar ends at '
                . optional($webinar->ends_at)->format('h:i A') . '.');
        }

        $data = $request->validate([
            'attendance'                   => ['required', 'array'],
            'attendance.*.status'          => ['required', Rule::in(self::STATUSES)],
            'attendance.*.joined_at_time'  => ['nullable', 'date_format:H:i'],
            'attendance.*.left_at_time'    => ['nullable', 'date_format:H:i'],
            'attendance.*.mentor_feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        $date = $webinar->scheduled_date->format('Y-m-d');

        foreach ($data['attendance'] as $registrationId => $row) {
            $registration = $webinar->registrations()
                ->where('id', $registrationId)
                ->where('status', 'approved')
                ->first();

            if (! $registration) {
                continue;
            }

            $registration->attendance_status = $row['status'];

            // Only change joined/left times when the form actually sends them,
            // so saving never wipes times that already exist.
            if (array_key_exists('joined_at_time', $row) || array_key_exists('left_at_time', $row)) {
                $joined = ! empty($row['joined_at_time'])
                    ? Carbon::createFromFormat('Y-m-d H:i', "{$date} {$row['joined_at_time']}")
                    : null;

                $left = ! empty($row['left_at_time'])
                    ? Carbon::createFromFormat('Y-m-d H:i', "{$date} {$row['left_at_time']}")
                    : null;

                if ($joined && $left && $left->lt($joined)) {
                    $left = $left->addDay(); // session ran past midnight
                }

                $registration->joined_at = $joined;
                $registration->left_at   = $left;
            }

            $registration->mentor_feedback = filled($row['mentor_feedback'] ?? null)
                ? trim($row['mentor_feedback'])
                : null;

            $registration->save();
        }

        return back()->with('success', 'Attendance saved. Students marked "Attended" can now download their certificate and leave feedback.');
    }

    /**
     * Add a resource: recording link or uploaded file.
     */
    public function storeResource(Request $request, Webinar $webinar)
    {
abort_unless($webinar->recording_enabled, 403, "Recording and resources are not enabled for this webinar.");
        abort_unless($webinar->mentor_id === Auth::id(), 403);

        $data = $request->validate([
            'type'  => ['required', 'in:recording,pdf,ppt,code,other'],
            'title' => ['required', 'string', 'max:255'],
            'url'   => ['nullable', 'url'],
            'file'  => ['nullable', 'file', 'max:51200'], // 50MB
        ]);

        if (empty($data['url']) && ! $request->hasFile('file')) {
            return back()->with('error', 'Provide either a link or a file.');
        }

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('webinars/resources', 'public')
            : null;

        WebinarResource::create([
            'webinar_id' => $webinar->id,
            'type'       => $data['type'],
            'title'      => $data['title'],
            'url'        => $data['url'] ?? null,
            'file_path'  => $filePath,
        ]);

        return back()->with('success', 'Resource added.');
    }

    public function destroyResource(WebinarResource $resource)
    {
        abort_unless($resource->webinar->mentor_id === Auth::id(), 403);

        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return back()->with('success', 'Resource removed.');
    }
}