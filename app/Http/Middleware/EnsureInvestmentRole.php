<?php

namespace App\Http\Middleware;

use App\Support\InvestmentRole;
use Closure;
use Illuminate\Http\Request;

/**
 * Usage in routes:  EnsureInvestmentRole::class . ':student'
 * Several roles allowed:  EnsureInvestmentRole::class . ':admin,super_admin'
 * When exactly one role is given it is exposed as $request->attributes 'investment_role'.
 */
class EnsureInvestmentRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        abort_unless($user, 403);

        $current = InvestmentRole::of($user);
        abort_unless(in_array($current, $roles, true), 403, 'This section is not available for your account type.');

        $request->attributes->set('investment_role', $current);

        return $next($request);
    }
}
