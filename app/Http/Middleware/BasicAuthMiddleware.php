<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BasicAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
     
        $USERNAME = env('API_BASIC_USERNAME', 'admin');
        $PASSWORD = env('API_BASIC_PASSWORD', 'supersecretpassword'); 

        $hasAuth = $request->getUser() === $USERNAME && $request->getPassword() === $PASSWORD;
        if (!$hasAuth) {
            $headers = ['WWW-Authenticate' => 'Basic'];
            return response()->json(['message' => 'Unauthorized'], 401, $headers);
        }

        return $next($request);
    }
}
