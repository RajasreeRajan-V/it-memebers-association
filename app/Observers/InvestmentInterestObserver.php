<?php

namespace App\Observers;

use App\Models\InvestmentInterest;
use App\Services\EmployeeNotifier as N;

/** Owner accepts / declines an investor's interest -> notify the INVESTOR. */
class InvestmentInterestObserver
{
    public function updated(InvestmentInterest $i): void
    {
        if (!$i->wasChanged('status') || !in_array($i->status, ['accepted', 'declined'], true) || !$i->investor_id) {
            return;
        }

        $title = $i->opportunity->title ?? 'the project';

        if ($i->status === 'accepted') {
            N::send(
                (int) $i->investor_id, 'interests', 'interest_accepted',
                'Introduction approved',
                "The owner of \"{$title}\" approved your interest. You can now see their contact details.",
                N::link((int) $i->investor_id, 'investor.connections'),
                "interest:{$i->id}:accepted"
            );
            return;
        }

        N::send(
            (int) $i->investor_id, 'interests', 'interest_declined',
            'Interest declined',
            "The owner of \"{$title}\" declined your interest." . ($i->owner_response ? " Note: {$i->owner_response}" : ''),
            N::link((int) $i->investor_id, 'investor.interests'),
            "interest:{$i->id}:declined"
        );
    }
}
