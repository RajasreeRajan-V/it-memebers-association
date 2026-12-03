<?php

namespace App\Observers;

use App\Models\WebinarRegistration;   // ADJUST if your registration model has another name
use App\Services\EmployeeNotifier as N;

/** A student/employee registers for a mentor's webinar -> notify the MENTOR. */
class WebinarRegistrationObserver
{
    public function created(WebinarRegistration $r): void
    {
        $webinar = $r->webinar;
        if (!$webinar || !$webinar->mentor_id) {
            return;
        }

        $name = $r->student->name ?? 'Someone';
        $who  = N::roleOf($r->student_id) === 'employee' ? 'an employee' : 'a student';
        $wait = ($r->status ?? 'approved') !== 'approved' ? ' (waitlist)' : '';

        N::send(
            (int) $webinar->mentor_id,
            'webinars',
            'webinar_registration',
            'New webinar registration',
            "{$name} ({$who}) registered for \"{$webinar->title}\"{$wait}.",
            N::link((int) $webinar->mentor_id, 'mentor.webinar.registrations', ['webinar' => $webinar->id]),
            "webinar_reg:{$r->id}:created"
        );
    }
}
