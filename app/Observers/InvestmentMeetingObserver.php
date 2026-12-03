<?php

namespace App\Observers;

use App\Models\InvestmentMeeting;
use App\Services\EmployeeNotifier as N;
use Carbon\Carbon;

/** Owner confirms / declines a meeting request -> notify the INVESTOR. */
class InvestmentMeetingObserver
{
    public function updated(InvestmentMeeting $m): void
    {
        if (!$m->wasChanged('status') || !in_array($m->status, ['confirmed', 'declined'], true) || !$m->investor_id) {
            return;
        }

        $title = $m->opportunity->title ?? 'the project';
        $url   = N::link((int) $m->investor_id, 'investor.meetings');
        $when  = $m->proposed_at ? Carbon::parse($m->proposed_at)->format('d M Y, h:i A') : null;

        if ($m->status === 'confirmed') {
            N::send(
                (int) $m->investor_id, 'meetings', 'meeting_confirmed',
                'Meeting confirmed',
                "Your meeting for \"{$title}\"" . ($when ? " on {$when}" : '') . ' was confirmed.' .
                ($m->meeting_link ? ' A meeting link has been added.' : ''),
                $url,
                // time in the key: if the slot changes and is confirmed again, the investor hears again
                "meeting:{$m->id}:confirmed:" . ($m->proposed_at ? Carbon::parse($m->proposed_at)->timestamp : '')
            );
            return;
        }

        N::send(
            (int) $m->investor_id, 'meetings', 'meeting_declined',
            'Meeting declined',
            "Your meeting request for \"{$title}\" was declined." . ($m->owner_note ? " Note: {$m->owner_note}" : ''),
            $url, "meeting:{$m->id}:declined"
        );
    }
}
