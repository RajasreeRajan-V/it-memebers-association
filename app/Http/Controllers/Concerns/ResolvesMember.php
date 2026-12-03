<?php

namespace App\Http\Controllers\Concerns;

trait ResolvesMember
{
    /**
     * The logged-in member. The shared files do not show how 'member.auth'
     * exposes the user, so adapt this one method if auth()->user() is not it.
     */
    protected function member()
    {
        return auth()->user();
    }
}