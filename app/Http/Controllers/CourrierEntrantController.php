<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Courrier;
use App\Models\Usager;
use App\Models\Service;

class CourrierEntrantController extends Controller
{
    public function index(Request $request)
    {
        $query = Courrier::with(['usager','service','utilisateur'])
                         ->where('type_courrier','Entrant')
                         ->orderByDesc('date_creation');

        // Filtres
        if ($request->filled('statut'))          $query->where('statut', $request->statut);
        if ($request->filled('origine'))         $query->where('origine_courrier', $request->origine);
        if ($request->filled('service'))         $query->where('idservice', $request->service);
        if ($request->filled('date_debut'))      $query->whereDate('date_arrivee', '>=', $request->date_debut);
        if ($request->filled('date_fin'))        $query->whereDate('date_arrivee', '<=', $request->date_fin);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sub) use ($q) {
                $sub->where('num_courrier','like',"%$q%")
                    ->orWhere('objet','like',"%$q%")
                    ->orWhereHas('usager', fn($u) => $u->where('nom','like',"%$q%")->orWhere('prenom','like',"%$q%"));
            });
        }

        $courriers = $query->paginate(15)->withQueryString();
        $services  = Service::orderBy('intitule')->get();

        return view('courriers.entrants.index', compact('courriers','services'));
    }

    public function create()
    {
        $services = Service::orderBy('intitule')->get();
        $usagers  = Usager::orderBy('nom')->get();
        return view('courriers.entrants.create', compact('services','usagers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_usager'       => 'required|string|max:100',
            'prenom_usager'    => 'nullable|string|max:100',
            'contact_usager'   => 'nullable|string|max:20',
            'type_usager'      => 'required|in:Particulier,Direction_regionale,Structure,Cabinet',
            'structure_usager' => 'nullable|string|max:255',
            'origine_courrier' => 'required|in:Cabinet,Direction_centrale,DREN,Particulier,Structure',
            'date_arrivee'     => 'required|date',
            'objet'            => 'required|string|max:255',
            'idservice'        => 'nullable|exists:services,idservice',
            'scan_pdf'         => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // Créer ou retrouver l'usager
        $usager = Usager::create([
            'nom'        => $data['nom_usager'],
            'prenom'     => $data['prenom_usager'] ?? null,
            'contact'    => $data['contact_usager'] ?? null,
            'type_usager'=> $data['type_usager'],
            'structure'  => $data['structure_usager'] ?? null,
        ]);

        // PDF
        $chemin_pdf = null;
        if ($request->hasFile('scan_pdf')) {
            $chemin_pdf = $request->file('scan_pdf')->store('courriers/scans', 'public');
        }

        // Statut initial selon imputation
        $statut = $data['idservice'] ? 'En_attente' : 'Non_traite';

        $courrier = Courrier::create([
            'num_courrier'     => Courrier::genererNumero(),
            'type_courrier'    => 'Entrant',
            'origine_courrier' => $data['origine_courrier'],
            'date_arrivee'     => $data['date_arrivee'],
            'objet'            => $data['objet'],
            'statut'           => $statut,
            'chemin_pdf'       => $chemin_pdf,
            'idusager'         => $usager->idusager,
            'idservice'        => $data['idservice'] ?? null,
            'idutilisateur'    => Auth::guard('utilisateur')->id(),
        ]);

        return redirect()->route('courriers.entrants.show', $courrier->idcourrier)
                         ->with('success', 'Courrier enregistré avec le n° ' . $courrier->num_courrier);
    }

    public function show($id)
    {
        $courrier = Courrier::with(['usager','service','utilisateur'])->findOrFail($id);
        return view('courriers.entrants.show', compact('courrier'));
    }

    public function edit($id)
    {
        $courrier = Courrier::findOrFail($id);
        $services = Service::orderBy('intitule')->get();
        return view('courriers.entrants.edit', compact('courrier','services'));
    }

    public function update(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);

        $data = $request->validate([
            'objet'     => 'required|string|max:255',
            'idservice' => 'nullable|exists:services,idservice',
            'statut'    => 'required|in:Non_traite,En_attente,En_cours,Traite,Archive',
            'reponse_courrier' => 'nullable|string',
            'scan_pdf'  => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('scan_pdf')) {
            if ($courrier->chemin_pdf) Storage::disk('public')->delete($courrier->chemin_pdf);
            $data['chemin_pdf'] = $request->file('scan_pdf')->store('courriers/scans','public');
        }

        $data['date_modification'] = now();
        $courrier->update($data);

        return redirect()->route('courriers.entrants.show', $courrier->idcourrier)
                         ->with('success', 'Courrier mis à jour.');
    }

    public function destroy($id)
    {
        $courrier = Courrier::findOrFail($id);
        $courrier->update(['date_suppression' => now()]);
        return redirect()->route('courriers.entrants.index')
                         ->with('success', 'Courrier supprimé.');
    }

    // Imputation rapide AJAX
    public function imputer(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);
        $request->validate(['idservice' => 'required|exists:services,idservice']);

        $courrier->update([
            'idservice'         => $request->idservice,
            'statut'            => 'En_attente',
            'date_modification' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Courrier imputé avec succès.']);
    }
}