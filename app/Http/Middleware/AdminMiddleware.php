<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Si l'utilisateur n'est pas connecté OU n'est pas admin
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            // On le redirige avec un message d'erreur
            abort(403, 'Accès refusé. Vous devez être administrateur.');
        }

        // Sinon, on le laisse passer
        return $next($request);
    }
}