<?php

namespace App\Http\Middleware;

use Closure;

class RedirectIfAuthenticated
{
    public function handle($request, Closure $next)
    {
        if (session()->has('logged_in')) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
