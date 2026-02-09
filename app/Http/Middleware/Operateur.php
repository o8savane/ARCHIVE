<?php

namespace App\Http\Middleware;

use Closure;
use App\Enums\UserStatus;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Operateur
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   if(auth()->user()->role!=UserStatus::Admin && auth()->user()->role!=UserStatus::Operateur)
        {
            abort(403, 'Désolé, vous n’êtes pas autorisé !');
        }
        
        return $next($request);
    }
}
