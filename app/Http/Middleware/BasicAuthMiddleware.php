<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BasicAuthMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Simple HTTP Basic Auth for admin
        $username = env('ADMIN_USERNAME', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password123');
        
        if ($request->getUser() !== $username || $request->getPassword() !== $password) {
            $headers = ['WWW-Authenticate' => 'Basic realm="Game Store Admin"'];
            return response('Admin Access Required', 401, $headers);
        }
        
        return $next($request);
    }
}