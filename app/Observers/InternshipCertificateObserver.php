<?php

namespace App\Observers;

use App\Models\InternshipApplication;
use App\Models\InternshipCertificate;
use App\Services\EmployeeNotifier as N;

/** Certificate generated when the employer completes the internship. */
class InternshipCertificateObserver
{
    public function created(InternshipCertificate $c): void
    {
        $application = InternshipApplication::with('internship')->find($c->internship_application_id);
        if (!$application) {
            return;
        }

        $studentId = $application->student_id ?? $application->user_id ?? null;   // ADJUST if needed
        if (!$studentId) {
            return;
        }

        $title = $application->internship->title ?? 'your internship';

        N::send(
            (int) $studentId, 'internships', 'internship_certificate',
            'Your certificate is ready',
            "Your internship certificate for \"{$title}\" has been issued. View and download it now.",
            N::link((int) $studentId, 'internships.certificate', ['application' => $application->id]),
            "internship_cert:{$c->id}:issued"
        );
    }
}