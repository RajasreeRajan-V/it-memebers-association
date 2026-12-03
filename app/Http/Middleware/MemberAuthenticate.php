<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class MemberAuthenticate
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (! Auth::check()) {
            return redirect()->route('membership');
        }

        if (! empty($roles)) {
            $userRole = strtolower((string) (Auth::user()->role ?? ''));
            if (! in_array($userRole, array_map('strtolower', $roles), true)) {
                abort(403, 'This section is not available for your account type.');
            }
        }

        return $next($request);
    }
}