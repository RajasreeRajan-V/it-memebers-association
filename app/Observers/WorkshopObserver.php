<?php

namespace App\Observers;

use App\Models\Workshop;
use App\Models\WorkshopRegistration;
use App\Services\EmployeeNotifier as N;
use Carbon\Carbon;

/**
 * Workshop created by a mentor.
 *  - Published (created)           -> all students / employees (by target audience)
 *  - Date / time / place / link    -> registered participants
 *  - Completed, recording added    -> registered participants
 *  - Deleted                       -> registered participants (cancelled)
 */
class WorkshopObserver
{
    public function saved(Workshop $w): void
    {
        $this->announce($w);
        $this->notifyChanges($w);
    }

    public function deleting(Workshop $w): void
    {
        $title = $w->title;
        foreach ($this->registrantIds($w) as $uid) {
            N::send($uid, 'workshops', 'workshop_cancelled', 'Workshop cancelled',
                "The workshop \"{$title}\" was cancelled by the mentor.",
                N::link($uid, 'workshops.index'),
                "workshop:{$w->id}:cancelled");
        }
    }

    /** New workshop -> everyone in the target audience. */
    private function announce(Workshop $w): void
    {
        if ($w->status !== 'published' || !($w->wasRecentlyCreated || $w->wasChanged('status'))) {
            return;
        }

        $roles = match ($w->target_audience ?? 'both') {
            'students'  => ['student'],
            'employees' => ['employee'],
            default     => ['student', 'employee'],
        };

        N::broadcast(
            $roles, 'workshops', 'workshop_published',
            'New workshop',
            "New workshop: {$w->title} on " . $this->when($w) . '. Register now!',
            'workshops.show', ['workshop' => $w->id],
            "workshop:{$w->id}:published",
            ['workshop_id' => $w->id]
        );
    }

    /** Registered participants hear about changes. */
    private function notifyChanges(Workshop $w): void
    {
        if ($w->wasRecentlyCreated) {
            return;
        }

        $stamp = optional($w->updated_at)->timestamp;

        // Schedule / place / link changed
        $changed = [];
        if ($w->wasChanged(['workshop_date', 'start_time', 'end_time'])) $changed[] = 'schedule';
        if ($w->wasChanged(['venue', 'mode']))                            $changed[] = 'venue';
        if ($w->wasChanged(['meeting_link', 'platform']))                 $changed[] = 'meeting link';

        if ($changed) {
            $what = implode(', ', $changed);
            $this->toRegistrants($w, 'workshop_updated', 'Workshop updated',
                "The {$what} of \"{$w->title}\" was updated. It is now " . $this->when($w) . '.',
                "workshop:{$w->id}:updated:{$stamp}");
        }

        if ($w->wasChanged('recording_url') && $w->recording_url) {
            $this->toRegistrants($w, 'workshop_recording', 'Recording available',
                "The recording of \"{$w->title}\" is now available.",
                "workshop:{$w->id}:recording:{$stamp}");
        }

        if ($w->wasChanged('status') && $w->status === 'completed') {
            $this->toRegistrants($w, 'workshop_completed', 'Workshop completed',
                "\"{$w->title}\" is completed. Check the workshop page for materials and next steps.",
                "workshop:{$w->id}:completed");
        }
    }

    private function toRegistrants(Workshop $w, string $type, string $title, string $msg, string $key): void
    {
        foreach ($this->registrantIds($w) as $uid) {
            N::send($uid, 'workshops', $type, $title, $msg,
                N::link($uid, 'workshops.show', ['workshop' => $w->id]), $key);
        }
    }

    private function registrantIds(Workshop $w): array
    {
        return WorkshopRegistration::where('workshop_id', $w->id)->pluck('member_id')->filter()->unique()->all();
    }

    private function when(Workshop $w): string
    {
        try {
            return Carbon::parse(Carbon::parse($w->workshop_date)->format('Y-m-d') . ' ' . $w->start_time)
                ->format('d M Y, h:i A');
        } catch (\Throwable $e) {
            return (string) $w->workshop_date;
        }
    }
}