<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Courrier;
use App\Models\Service;

class CourrierSortantController extends Controller
{
    public function index(Request $request)
    {
        $query = Courrier::with(['service','utilisateur'])
                         ->where('type_courrier','Sortant')
                         ->orderByDesc('date_creation');

        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($s) => $s->where('num_courrier','like',"%$q%")->orWhere('objet','like',"%$q%")->orWhere('destinataire','like',"%$q%"));
        }

        $courriers = $query->paginate(15)->withQueryString();
        return view('courriers.sortants.index', compact('courriers'));
    }

    public function create()
    {
        $services = Service::orderBy('intitule')->get();
        return view('courriers.sortants.create', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'destinataire' => 'required|string|max:200',
            'objet'        => 'required|string|max:255',
            'idservice'    => 'nullable|exists:services,idservice',
            'scan_pdf'     => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $chemin_pdf = null;
        if ($request->hasFile('scan_pdf')) {
            $chemin_pdf = $request->file('scan_pdf')->store('courriers/sortants','public');
        }

        $courrier = Courrier::create([
            'num_courrier'  => Courrier::genererNumero(),
            'type_courrier' => 'Sortant',
            'date_depart'   => now()->toDateString(),
            'objet'         => $data['objet'],
            'destinataire'  => $data['destinataire'],
            'statut'        => 'En_cours',
            'chemin_pdf'    => $chemin_pdf,
            'idservice'     => $data['idservice'] ?? null,
            'idutilisateur' => Auth::guard('utilisateur')->id(),
        ]);

        return redirect()->route('courriers.sortants.show', $courrier->idcourrier)
                         ->with('success', 'Courrier sortant enregistré : ' . $courrier->num_courrier);
    }

    public function show($id)
    {
        $courrier = Courrier::with(['service','utilisateur'])->findOrFail($id);
        return view('courriers.sortants.show', compact('courrier'));
    }

    public function edit($id)
    {
        $courrier = Courrier::findOrFail($id);
        $services = Service::orderBy('intitule')->get();
        return view('courriers.sortants.edit', compact('courrier','services'));
    }

    public function update(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);
        $data = $request->validate([
            'objet'        => 'required|string|max:255',
            'destinataire' => 'required|string|max:200',
            'statut'       => 'required|in:Non_traite,En_attente,En_cours,Traite,Archive',
            'idservice'    => 'nullable|exists:services,idservice',
            'reponse_courrier' => 'nullable|string',
            'scan_pdf'     => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if ($request->hasFile('scan_pdf')) {
            if ($courrier->chemin_pdf) Storage::disk('public')->delete($courrier->chemin_pdf);
            $data['chemin_pdf'] = $request->file('scan_pdf')->store('courriers/sortants','public');
        }

        $data['date_modification'] = now();
        $courrier->update($data);

        return redirect()->route('courriers.sortants.show', $courrier->idcourrier)
                         ->with('success', 'Courrier mis à jour.');
    }

    public function destroy($id)
    {
        $courrier = Courrier::findOrFail($id);
        $courrier->update(['date_suppression' => now()]);
        return redirect()->route('courriers.sortants.index')->with('success', 'Courrier supprimé.');
    }
}