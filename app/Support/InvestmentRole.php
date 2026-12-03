<?php

namespace App\Support;

class InvestmentRole
{
    /** Normalise users.role into a portal role key (student, employee, employer, freelancer, investor, admin...). */
    public static function normalize(?string $role): string
    {
        $role = strtolower(trim((string) $role));
        $aliases = config('investment.role_aliases', []);

        return $aliases[$role] ?? $role;
    }

    public static function of($user): string
    {
        return self::normalize($user->role ?? null);
    }

    public static function isAdmin($user): bool
    {
        return in_array(self::of($user), config('investment.admin_roles', []), true);
    }
}
