<?php

namespace App\Observers;

use App\Models\Workshop;
use App\Models\WorkshopRegistration;
use App\Services\EmployeeNotifier as N;

/**
 *  - Someone registers          -> notify the MENTOR
 *  - Certificate issued         -> notify the PARTICIPANT
 */
class WorkshopRegistrationObserver
{
    public function created(WorkshopRegistration $r): void
    {
        $w = Workshop::find($r->workshop_id);
        if (!$w || !$w->mentor_id) {
            return;
        }

        $name = $r->member->name ?? 'Someone';
        $who  = N::roleOf((int) $r->member_id) === 'employee' ? 'an employee' : 'a student';

        N::send((int) $w->mentor_id, 'workshops', 'workshop_registration',
            'New workshop registration',
            "{$name} ({$who}) registered for \"{$w->title}\".",
            N::link((int) $w->mentor_id, 'mentor.workshop.participants', ['workshop' => $w->id]),
            "workshop_reg:{$r->id}:created");
    }

    public function updated(WorkshopRegistration $r): void
    {
        if (!$r->wasChanged('certificate_issued_at') || !$r->certificate_issued_at || !$r->member_id) {
            return;
        }

        $w = Workshop::find($r->workshop_id);
        if (!$w) {
            return;
        }

        N::send((int) $r->member_id, 'workshops', 'workshop_certificate',
            'Workshop certificate issued',
            "Your certificate for \"{$w->title}\" is ready.",
            N::link((int) $r->member_id, 'workshops.show', ['workshop' => $w->id]),
            "workshop_cert:{$r->id}:" . $r->certificate_issued_at->timestamp);
    }
}
