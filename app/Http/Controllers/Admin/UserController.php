<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Service;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::orderBy('nom');

        if ($request->filled('role'))    $query->where('role', $request->role);
        if ($request->filled('statut'))  $query->where('is_active', $request->statut);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($s) => $s->where('nom','like',"%$q%")
                                      ->orWhere('prenom','like',"%$q%")
                                      ->orWhere('login','like',"%$q%"));
        }

        $utilisateurs = $query->paginate(15)->withQueryString();
        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function create()
    {
        $services = Service::orderBy('intitule')->get();
        return view('admin.utilisateurs.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:50',
            'prenom'      => 'required|string|max:100',
            'login'       => 'required|string|max:50|unique:users,login',
            'mdp'         => 'required|string|min:6|confirmed',
            'contact'     => 'required|string|max:20',
            'role'        => 'required|in:Admin,Agent_courrier,Agent_service',
            'service_aff' => 'required|string|max:150',
        ], [
            'login.unique'      => 'Ce login est déjà utilisé.',
            'mdp.confirmed'     => 'Les mots de passe ne correspondent pas.',
            'mdp.min'           => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        User::create([
            'nom'         => strtoupper($request->nom),
            'prenom'      => $request->prenom,
            'login'       => $request->login,
            'mdp'         => Hash::make($request->mdp),
            'contact'     => $request->contact,
            'role'        => $request->role,
            'service_aff' => $request->service_aff,
            'is_active'   => true,
        ]);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', 'Compte utilisateur créé avec succès.');
    }

    public function edit($id)
    {
        $utilisateur = User::findOrFail($id);
        $services    = Service::orderBy('intitule')->get();
        return view('admin.utilisateurs.edit', compact('utilisateur', 'services'));
    }

    public function update(Request $request, $id)
    {
        $utilisateur = User::findOrFail($id);

        $request->validate([
            'nom'         => 'required|string|max:50',
            'prenom'      => 'required|string|max:100',
            'login'       => 'required|string|max:50|unique:users,login,'.$id.',id',
            'contact'     => 'required|string|max:20',
            'role'        => 'required|in:Admin,Agent_courrier,Agent_service',
            'service_aff' => 'required|string|max:150',
            'mdp'         => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'nom'         => strtoupper($request->nom),
            'prenom'      => $request->prenom,
            'login'       => $request->login,
            'contact'     => $request->contact,
            'role'        => $request->role,
            'service_aff' => $request->service_aff,
            'is_active'   => $request->boolean('is_active'),
        ];

        if ($request->filled('mdp')) {
            $data['mdp'] = Hash::make($request->mdp);
        }

        $utilisateur->update($data);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', 'Compte mis à jour.');
    }

    public function destroy($id)
    {
        $utilisateur = User::findOrFail($id);
        $utilisateur->update(['is_active' => false]);
        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', 'Compte désactivé.');
    }

    public function toggleActif($id)
    {
        $utilisateur = User::findOrFail($id);
        $utilisateur->update(['is_active' => !$utilisateur->is_active]);
        $msg = $utilisateur->is_active ? 'Compte activé.' : 'Compte désactivé.';
        return redirect()->back()->with('success', $msg);
    }
}