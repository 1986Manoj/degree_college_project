<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login', ['client' => getCurrentClientName($request->path())]);
        }
    }



    private function getClientFromPathSegments($segments)
    {
        // Implement your logic to map path segments to client name
        // For example, you might extract the client name from the URL path
        // Here, the first segment of the path is considered as the client name
        return $segments[0] ?? null;
    }
}
