<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class isStaff
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
         if (!Auth::check() || Auth::user()->role !== 'staff') {
            return redirect('/')->with('error', 'Hanya staff yang boleh masuk!');
        }

        return $next($request);
    }
}
