<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();

        // Vérifie si l'utilisateur est connecté et a le rôle requis
        if (!$user || !$user->hasRole($role)) {
            abort(403, 'Accès refusé');
        }

        return $next($request);
    }
}