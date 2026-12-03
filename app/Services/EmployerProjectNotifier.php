<?php

namespace App\Services;

use App\Helpers\EmployerPortalNotificationHelper;
use App\Models\EmployerPortalNotification;
use Illuminate\Support\Facades\Route;

/**
 * Sends employer-portal notifications about freelancer activity on projects.
 * Uses the employer's OWN notification system (EmployerPortalNotificationHelper).
 *
 * Never throws: a notification problem must never break the freelancer's action.
 */
class EmployerProjectNotifier
{
    /**
     * Where each notification opens. The FIRST route name that exists is used;
     * if none exists the employer's notification page opens (never a 404).
     * ADJUST these after:  php artisan route:list --name=employer
     */
    private const LINKS = [
        'proposals' => ['employer.freelancer-bids.index', 'employer.freelancers.proposals', 'employer.proposals.index', 'employer.projects.index'],
        'contracts' => ['employer.freelancer-bids.index', 'employer.freelancers.proposals', 'employer.projects.index'],
        'reports'   => ['employer.freelancer-work-reports.index', 'employer.work-reports.index', 'employer.freelancer-bids.index', 'employer.projects.index'],
    ];

    /**
     * @param int|null $withinMinutes null = never send the same one twice;
     *                                number = skip only if sent in the last N minutes
     */
    public static function send(
        ?int $employerId,
        string $type,
        string $title,
        string $message,
        string $linkKey,
        int $referenceId,
        string $referenceType,
        ?int $withinMinutes = null
    ): void {
        if (!$employerId) {
            return;
        }

        try {
            $exists = EmployerPortalNotification::where('employer_id', $employerId)
                ->where('type', $type)
                ->where('reference_id', $referenceId)
                ->where('reference_type', $referenceType)
                ->when($withinMinutes, fn ($q) => $q->where('created_at', '>=', now()->subMinutes($withinMinutes)))
                ->exists();

            if ($exists) {
                return;
            }

            EmployerPortalNotificationHelper::send(
                employerId: $employerId,
                type: $type,
                title: $title,
                message: $message,
                url: self::link($linkKey),
                referenceId: $referenceId,
                referenceType: $referenceType
            );
        } catch (\Throwable $e) {
            logger()->warning('Employer project notification failed', [
                'type'  => $type,
                'ref'   => "{$referenceType}:{$referenceId}",
                'error' => $e->getMessage(),
            ]);
        }
    }

    private static function link(string $key): string
    {
        foreach (self::LINKS[$key] ?? [] as $name) {
            if (Route::has($name)) {
                return route($name);
            }
        }

        return Route::has('employer.notifications.index')
            ? route('employer.notifications.index')
            : url('/');
    }

    /** Best-effort display name for a freelancer registration. */
    public static function freelancerName($freelancer): string
    {
        return $freelancer?->full_name
            ?? $freelancer?->name
            ?? $freelancer?->user?->name
            ?? 'A freelancer';
    }
}
