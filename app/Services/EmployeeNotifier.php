<?php

namespace App\Services;

use App\Jobs\BroadcastEmployeeNotification;
use App\Models\EmployeeNotification;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Shared notifier for employees AND students (same table, role-aware links).
 */
class EmployeeNotifier
{
    /**
     * Send to ONE user. Duplicate dedupe_key = silently ignored.
     * A missing recipient is skipped instead of throwing, so a notification
     * problem can never break the action that triggered it.
     */
    public static function send(
        ?int $userId,
        string $category,
        string $type,
        string $title,
        string $message,
        ?string $url,
        string $dedupeKey,
        array $data = []
    ): void {
        if (!$userId) {
            logger()->warning('EmployeeNotifier::send skipped: null user id', [
                'category'   => $category,
                'type'       => $type,
                'dedupe_key' => $dedupeKey,
            ]);
            return;
        }

        EmployeeNotification::firstOrCreate(
            ['user_id' => $userId, 'dedupe_key' => $dedupeKey],
            compact('category', 'type', 'title', 'message', 'url', 'data')
        );
    }

    /**
     * Send to ALL users of the given roles (queued, chunked).
     * $linkKey is a key from config/notification_routes.php.
     */
    public static function broadcast(
        array $roles,
        string $category,
        string $type,
        string $title,
        string $message,
        string $linkKey,
        array $linkParams,
        string $dedupeKey,
        array $data = []
    ): void {
        BroadcastEmployeeNotification::dispatch(
            $roles, $category, $type, $title, $message, $linkKey, $linkParams, $dedupeKey, $data
        );
    }

    /** Role of a user (cached per request). */
    public static function roleOf(?int $userId): ?string
    {
        if (!$userId) {
            return null;
        }

        static $cache = [];

        return $cache[$userId] ??= User::whereKey($userId)->value('role');
    }

    /** Link for a given user, chosen by their role. */
    public static function link(?int $userId, string $key, array $params = []): string
    {
        return self::linkForRole(self::roleOf($userId), $key, $params);
    }

    /** Link for a role. Falls back to the notification centre (never a 404). */
    public static function linkForRole(?string $role, string $key, array $params = []): string
    {
        $map  = config('notification_routes', []);
        $name = $map[$key][$role] ?? null;

        if ($name && Route::has($name)) {
            return route($name, $params);
        }

        $center = $map['notifications.index'][$role] ?? null;

        return ($center && Route::has($center)) ? route($center) : url('/');
    }

    /** Old helper kept so existing observers keep working. */
    public static function url(string $routeName, array $params, string $fallback): string
    {
        return Route::has($routeName) ? route($routeName, $params) : url($fallback);
    }
}