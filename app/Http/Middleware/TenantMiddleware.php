<?php

// app/Http/Middleware/TenantMiddleware.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantMiddleware
{
    public function handle($request, Closure $next)
    {
        try
        {
        
        // // Switch database connection
        // Config::set('database.default', $client);
        DB::purge('mysql');
        \Config::set('database.connections.mysql.database', getCurrentClientName($request->path()));


        return $next($request);
        }
    catch (\Exception $e) {

       dd($e->getMessage());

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
