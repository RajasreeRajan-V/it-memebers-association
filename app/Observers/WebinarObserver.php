<?php

namespace App\Observers;

use App\Models\Webinar;
use App\Services\EmployeeNotifier as N;
use Carbon\Carbon;

/**
 * Webinar/workshop posted by a mentor.
 *  - Admin approves / rejects / publishes  -> notify the MENTOR
 *  - Approved / published                  -> notify students + employees
 */
class WebinarObserver
{
    public function saved(Webinar $w): void
    {
        $this->notifyMentor($w);
        $this->notifyLearners($w);
    }

    /** Mentor hears about every admin decision. */
    private function notifyMentor(Webinar $w): void
    {
        if (!$w->mentor_id || !$w->wasChanged('status')) {
            return;
        }

        $url = N::link((int) $w->mentor_id, 'mentor.webinars.index');
        // updated_at in the key: a webinar can be rejected, resubmitted and rejected again
        $key = "webinar:{$w->id}:mentor:{$w->status}:" . optional($w->updated_at)->timestamp;

        match ($w->status) {
            'approved' => N::send((int) $w->mentor_id, 'webinars', 'webinar_approved',
                'Webinar approved',
                "Your {$w->type} \"{$w->title}\" was approved by the admin.", $url, $key),

            'rejected' => N::send((int) $w->mentor_id, 'webinars', 'webinar_rejected',
                'Webinar rejected',
                "Your {$w->type} \"{$w->title}\" was rejected." .
                ($w->admin_remarks ? " Reason: {$w->admin_remarks}" : ''), $url, $key),

            'published' => N::send((int) $w->mentor_id, 'webinars', 'webinar_published_mentor',
                'Webinar published',
                "Your {$w->type} \"{$w->title}\" is now live. Students can register.", $url, $key),

            default => null,   // 'pending' = the mentor's own submit/resubmit
        };
    }

    /** Students + employees (unchanged behaviour). */
    private function notifyLearners(Webinar $w): void
    {
        if (!in_array($w->status, ['approved', 'published'], true)) {
            return;
        }

        $when = Carbon::parse($w->scheduled_date->format('Y-m-d') . ' ' . $w->scheduled_time)
            ->format('d M Y, h:i A');

        N::broadcast(
            ['employee', 'student'],
            'webinars',
            'webinar_published',
            'New ' . $w->type,
            "New {$w->type}: {$w->title} on {$when}.",
            'webinars.show',
            ['webinar' => $w->id],
            "webinar:{$w->id}:published",
            ['webinar_id' => $w->id]
        );
    }
}
