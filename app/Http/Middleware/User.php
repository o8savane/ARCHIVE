<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\UserStatus;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class User
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->user()->role!=UserStatus::Client && auth()->user()->role!=UserStatus::User)
        {
            abort(403, 'Désolé, vous n’êtes pas autorisé !');
        }

        
        return $next($request);
    }
}
