<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CompleteProfile
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $guard = null): Response
    {
        if (Auth::guard($guard)->check()) {
            $user = Auth::guard($guard)->user();
            if($user->gender == NULL || $user->address == NULL || $user->qualification == NULL || $user->country == NULL || $user->avatar == NULL){
                return redirect()->route($guard . '.profile.complete')->with('error','You must complete your profile first!');
            }
        }

        return $next($request);
    }
}
