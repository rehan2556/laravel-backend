<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ConvertAuthorizationTokenHeader
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
 
        // Only apply if the current route uses 'auth:api' middleware
        $route = $request->route();
        if ($route && in_array('auth:api', $route->gatherMiddleware()) && $request->hasHeader('Authorization-Token')) {
            // Copy the value to the standard 'Authorization' header
            $request->headers->set(
                'Authorization',
                 $request->header('Authorization-Token')
            );
        }

        return $next($request);
    }
}
