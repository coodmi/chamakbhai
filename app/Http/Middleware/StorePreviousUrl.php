<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StorePreviousUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only store the previous URL if it's not already set
        if (!$request->is('student-register') || !$request->is('student-login') || !$request->is('student-signup')) {
            session(['url.intended' => url()->full()]);
        }
        return $next($request);
    }
}
