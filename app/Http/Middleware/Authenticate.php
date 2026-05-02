<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // For JSON requests, return null to get a 401 response
        if ($request->expectsJson()) {
            return null;
        }

        // Check which guard is being used and redirect accordingly
        $guards = $this->guards($request);

        if (in_array('student', $guards)) {
            return route('student.login');
        }

        // Default to admin login if no specific guard
        return route('login');
    }

    /**
     * Get the guards for the request.
     */
    protected function guards(Request $request): array
    {
        // Try to determine the guard from the route middleware
        $route = $request->route();
        if ($route) {
            $middleware = $route->gatherMiddleware();
            foreach ($middleware as $m) {
                if (is_string($m) && str_starts_with($m, 'auth:')) {
                    $guard = substr($m, 5);
                    return [$guard];
                }
            }
        }

        return ['web'];
    }
}
