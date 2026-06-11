<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecruteurMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Admin et recruteur peuvent accéder
        if (!Auth::check() || 
            (!Auth::user()->isAdmin() && !Auth::user()->isRecruteur())) {
            abort(403, 'Accès refusé. Vous devez être recruteur ou administrateur.');
        }

        return $next($request);
    }
}