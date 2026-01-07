<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BasicAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $username = env('BASIC_AUTH_USERNAME', 'admin@example.com');
        $password = env('BASIC_AUTH_PASSWORD', 'password123');
        
        if ($request->getUser() !== $username || $request->getPassword() !== $password) {
            $headers = ['WWW-Authenticate' => 'Basic realm="Game Store Admin"'];
            return response('Unauthorized', 401, $headers);
        }
        
        return $next($request);
    }
}