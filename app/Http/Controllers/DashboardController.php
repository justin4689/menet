<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Courrier;
use App\Models\User;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('utilisateur')->user();

        $stats = [
            'total_entrants'     => Courrier::where('type_courrier', 'Entrant')->count(),
            'total_sortants'     => Courrier::where('type_courrier', 'Sortant')->count(),
            'non_traites'        => Courrier::where('statut', 'Non_traite')->count(),
            'en_attente'         => Courrier::where('statut', 'En_attente')->count(),
            'en_cours'           => Courrier::where('statut', 'En_cours')->count(),
            'traites'            => Courrier::where('statut', 'Traite')->count(),
            'aujourd_hui'        => Courrier::whereDate('date_creation', today())->count(),
            'ce_mois'            => Courrier::whereMonth('date_creation', now()->month)
                                            ->whereYear('date_creation', now()->year)->count(),
        ];

        // Derniers courriers selon le rôle
        $query = Courrier::with(['usager', 'service', 'utilisateur'])
                         ->orderByDesc('date_creation');

        if ($user->isAgentService()) {
            // L'agent service ne voit que les courriers de son service
            $service = Service::where('intitule', 'like', '%'.$user->service_aff.'%')->first();
            if ($service) {
                $query->where('idservice', $service->idservice);
            }
            $stats['mes_courriers'] = $query->count();
        }

        $derniers_courriers = $query->limit(8)->get();

        // Courriers par mois (12 derniers mois) pour le graphique
        $courriers_par_mois = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $courriers_par_mois[] = [
                'mois'  => $date->translatedFormat('M Y'),
                'count' => Courrier::whereMonth('date_creation', $date->month)
                                   ->whereYear('date_creation', $date->year)
                                   ->count(),
            ];
        }

        return view('dashboard', compact('user', 'stats', 'derniers_courriers', 'courriers_par_mois'));
    }
}