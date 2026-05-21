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
        // For API requests (JSON), return null to trigger 401, don't redirect
        if ($request->expectsJson()) {
            return null;
        }
        
        // For web requests, try to redirect to login if it exists
        try {
            return route('login');
        } catch (\Exception $e) {
            // If route doesn't exist, return null to let framework handle it
            return null;
        }
    }
}
