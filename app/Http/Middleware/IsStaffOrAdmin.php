<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsStaffOrAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, ['staff', 'admin'])) {
            abort(403, 'Bạn không có quyền truy cập.');
        }

        return $next($request);
    }
}