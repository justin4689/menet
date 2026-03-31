<?php
// ── RechercheController.php ──────────────────────────────────────────────
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courrier;

class RechercheController extends Controller
{
    public function index(Request $request)
    {
        $courriers = null;

        if ($request->anyFilled(['num','nom','objet','type','statut','date'])) {
            $query = Courrier::with(['usager','service'])->orderByDesc('date_creation');

            if ($request->filled('num'))    $query->where('num_courrier','like','%'.$request->num.'%');
            if ($request->filled('objet'))  $query->where('objet','like','%'.$request->objet.'%');
            if ($request->filled('type'))   $query->where('type_courrier',$request->type);
            if ($request->filled('statut')) $query->where('statut',$request->statut);
            if ($request->filled('date'))   $query->whereDate('date_creation',$request->date);
            if ($request->filled('nom')) {
                $nom = $request->nom;
                $query->whereHas('usager', fn($u) => $u->where('nom','like',"%$nom%")->orWhere('prenom','like',"%$nom%"))
                      ->orWhere('destinataire','like',"%$nom%");
            }

            $courriers = $query->paginate(20)->withQueryString();
        }

        return view('courriers.recherche', compact('courriers'));
    }
}