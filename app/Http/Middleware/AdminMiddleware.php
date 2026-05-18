<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->utype === 'admin') {
            // ✅ Admin request mark করে রাখছি
            $request->attributes->set('is_admin_request', true);
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
