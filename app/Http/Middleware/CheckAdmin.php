<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && in_array(auth()->user()->privilege, [1,2])) {
            return $next($request);
        }
        abort(403, 'Unauthorized action.');
    }
}
