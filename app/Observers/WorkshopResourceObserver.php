<?php

namespace App\Observers;

use App\Models\WorkshopRegistration;
use App\Models\WorkshopResource;
use App\Services\EmployeeNotifier as N;

/** Mentor adds a resource -> notify registered participants. */
class WorkshopResourceObserver
{
    public function created(WorkshopResource $r): void
    {
        $w = $r->workshop;
        if (!$w) {
            return;
        }

        $ids = WorkshopRegistration::where('workshop_id', $w->id)->pluck('member_id')->filter()->unique();

        foreach ($ids as $uid) {
            N::send((int) $uid, 'workshops', 'workshop_resource',
                'New workshop resource',
                "A new resource \"{$r->title}\" was added to \"{$w->title}\".",
                N::link((int) $uid, 'workshops.show', ['workshop' => $w->id]),
                "workshop_res:{$r->id}:created");
        }
    }
}
