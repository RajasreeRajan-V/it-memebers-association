<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Support\Facades\Auth;

class WebinarRegistrationController extends Controller
{
    public function index(Webinar $webinar)
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);

        $registrations = $webinar->registrations()
            ->with('student')
            ->orderByDesc('registered_at')
            ->paginate(5);

        return view('mentor.webinars.registrations', [
            'webinar'       => $webinar,
            'registrations' => $registrations,
        ]);
    }

    /** CSV export: registrations + attendance. */
    public function export(Webinar $webinar)
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);

        $registrations = $webinar->registrations()->with('student')->get();
        $filename = 'registrations-' . str($webinar->title)->slug() . '.csv';

        return response()->streamDownload(function () use ($registrations) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Status', 'Attendance', 'Joined At', 'Left At', 'Registered At']);

            foreach ($registrations as $r) {
                fputcsv($handle, [
                    $r->student->name ?? '—',
                    $r->student->email ?? '—',
                    ucfirst($r->status),
                    ucfirst($r->attendance_status ?? 'registered'),
                    optional($r->joined_at)->format('h:i A'),
                    optional($r->left_at)->format('h:i A'),
                    optional($r->registered_at)->format('d M Y, h:i A'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
