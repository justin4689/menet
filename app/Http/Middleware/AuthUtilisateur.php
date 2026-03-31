<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthUtilisateur
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Non connecté
        if (!Auth::guard('utilisateur')->check()) {
            return redirect()->route('login')
                             ->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        $user = Auth::guard('utilisateur')->user();

        // Compte désactivé
        if (!$user->is_active) {
            Auth::guard('utilisateur')->logout();
            return redirect()->route('login')
                             ->with('error', 'Votre compte a été désactivé. Contactez l\'administrateur.');
        }

        // Vérification du rôle (optionnel)
        if (!empty($roles) && !in_array($user->role, $roles)) {
            abort(403, 'Accès non autorisé pour votre profil.');
        }

        return $next($request);
    }
}
