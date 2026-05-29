<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyStaffSyncKey
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('X-SYNC-KEY') !== env('STAFF_SYNC_KEY')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
