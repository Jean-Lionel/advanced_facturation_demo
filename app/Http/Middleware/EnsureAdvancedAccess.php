<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdvancedAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $isPrimaryAdministrator = $user && (int) $user->id === 1;

        abort_unless($user && ($isPrimaryAdministrator || $user->can_access_advanced), 403);

        return $next($request);
    }
}
