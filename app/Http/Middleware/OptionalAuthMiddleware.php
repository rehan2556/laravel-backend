<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class OptionalAuthMiddleware
{
    public function handle($request, Closure $next)
    {
        // Read your custom token header (sent from frontend)
        $token = $request->header('Authorization-Token');
        // dd($token);
        if ($token) {
             // If token already contains "Bearer", keep as is
            if (!str_starts_with($token, 'Bearer ')) {
                $token = 'Bearer ' . $token;
            }

            // Inject into standard "Authorization" header for Passport
            $request->headers->set('Authorization', $token);

            Auth::shouldUse('api'); // Use the Passport guard

            try {
                Auth::guard('api')->userOrFail();
            } catch (\Exception $e) {
                // Token invalid → ignore and proceed as guest
            }
        }

        return $next($request);
    }
}
