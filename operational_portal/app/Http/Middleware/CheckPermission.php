<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission)
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Unauthenticated');
        }

        $permissions = $user->permissions ?? [];

        if (!in_array($permission, $permissions)) {
            abort(403, 'You do not have permission to access this module');
        }

        return $next($request);
    }
}
