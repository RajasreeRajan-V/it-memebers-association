<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use App\Models\WebinarRegistration;
use Illuminate\Http\Request;

class WebinarCertificateController extends Controller
{
    /**
     * View (print-ready) or download (?download=1, needs barryvdh/laravel-dompdf)
     * the certificate. Only available once the mentor marked the user "attended".
     */
    public function show(Request $request, Webinar $webinar)
    {
        $user = $request->user();
abort_unless($webinar->certificate_enabled, 404, "Certificates are not enabled for this webinar.");

        $registration = WebinarRegistration::where('webinar_id', $webinar->id)
            ->where('student_id', $user->id)
            ->firstOrFail();

        abort_unless(
            $registration->attendance_status === 'attended',
            403,
            'Certificate is available only after the mentor marks your attendance.'
        );

        $webinar->loadMissing('mentor');

        $data = [
            'webinar'       => $webinar,
            'registration'  => $registration,
            'studentName'   => $user->name,
            'mentorName'    => $webinar->mentor->name ?? 'Mentor',
            'appName'       => config('app.name'),
            'certificateNo' => 'WBN-' . str_pad($webinar->id, 4, '0', STR_PAD_LEFT)
                             . '-' . str_pad($registration->id, 5, '0', STR_PAD_LEFT),
            'isPdf'         => false,
        ];

        if ($request->boolean('download') && class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $data['isPdf'] = true;

            return \Barryvdh\DomPDF\Facade\Pdf::loadView('webinars.certificate', $data)
                ->setPaper('a4', 'landscape')
                ->download('certificate-' . str($webinar->title)->slug() . '.pdf');
        }

        return view('webinars.certificate', $data);
    }
}
