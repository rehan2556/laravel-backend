<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ConvertCustomAuthHeader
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
        // If the custom header exists, copy it to the standard Authorization header
        if ($request->hasHeader('Authorization-Token')) {
            $request->headers->set(
                'Authorization',
                'Bearer ' . trim($request->header('Authorization-Token'))
            );
        }
        return $next($request);
    }
}
