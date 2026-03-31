<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Affiche la page de connexion.
     */
    public function showLogin()
    {
        // Si déjà connecté, rediriger vers le dashboard
        if (Auth::guard('utilisateur')->check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Traite la soumission du formulaire de connexion.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'mdp'   => 'required|string',
        ], [
            'login.required' => 'Veuillez saisir votre identifiant.',
            'mdp.required'   => 'Veuillez saisir votre mot de passe.',
        ]);

        // Recherche de l'utilisateur actif
        $utilisateur = User::where('login', $request->login)
                                  ->where('is_active', true)
                                  ->first();

        // Vérification du mot de passe
        if (!$utilisateur || !Hash::check($request->mdp, $utilisateur->mdp)) {
            return back()
                ->withInput(['login' => $request->login])
                ->withErrors(['auth' => 'Identifiant ou mot de passe incorrect.']);
        }

        // Connexion
        Auth::guard('utilisateur')->login($utilisateur, $request->boolean('remember'));

        $request->session()->regenerate();

        // Redirection selon le rôle
        return $this->redirectByRole($utilisateur);
    }

    /**
     * Déconnexion.
     */
    public function logout(Request $request)
    {
        Auth::guard('utilisateur')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Vous avez été déconnecté avec succès.');
    }

    /**
     * Redirige selon le rôle de l'utilisateur.
     */
    private function redirectByRole(User $utilisateur)
    {
        return match ($utilisateur->role) {
            'Admin'          => redirect()->route('dashboard')->with('info', 'Bienvenue, Administrateur.'),
            'Agent_courrier' => redirect()->route('dashboard')->with('info', 'Bienvenue, ' . $utilisateur->nomComplet() . '.'),
            'Agent_service'  => redirect()->route('dashboard')->with('info', 'Bienvenue, ' . $utilisateur->nomComplet() . '.'),
            default          => redirect()->route('login'),
        };
    }
}
