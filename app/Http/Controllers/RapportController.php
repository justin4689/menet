<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courrier;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $annee = $request->get('annee', now()->year);
        $mois  = $request->get('mois', null);

        // Stats globales de l'année
        $baseAnnee = Courrier::whereYear('date_creation', $annee);

        $stats = [
            'total'          => (clone $baseAnnee)->count(),
            'entrants'       => (clone $baseAnnee)->where('type_courrier','Entrant')->count(),
            'sortants'       => (clone $baseAnnee)->where('type_courrier','Sortant')->count(),
            'traites'        => (clone $baseAnnee)->where('statut','Traite')->count(),
            'non_traites'    => (clone $baseAnnee)->where('statut','Non_traite')->count(),
            'en_attente'     => (clone $baseAnnee)->where('statut','En_attente')->count(),
        ];

        // Courriers par mois (12 mois de l'année)
        $par_mois = [];
        for ($m = 1; $m <= 12; $m++) {
            $par_mois[] = [
                'mois'     => $m,
                'label'    => \Carbon\Carbon::create($annee, $m)->translatedFormat('M'),
                'entrants' => Courrier::whereYear('date_creation',$annee)->whereMonth('date_creation',$m)->where('type_courrier','Entrant')->count(),
                'sortants' => Courrier::whereYear('date_creation',$annee)->whereMonth('date_creation',$m)->where('type_courrier','Sortant')->count(),
            ];
        }

        // Par origine
        $par_origine = Courrier::whereYear('date_creation', $annee)
            ->where('type_courrier','Entrant')
            ->selectRaw('origine_courrier, count(*) as total')
            ->groupBy('origine_courrier')
            ->get();

        // Par service
        $par_service = DB::table('services')
            ->selectRaw('
                services.idservice,
                services.intitule,
                services.type_service,
                COUNT(courriers.idcourrier) as total_annee,
                SUM(CASE WHEN courriers.statut = "Traite" THEN 1 ELSE 0 END) as traites,
                SUM(CASE WHEN courriers.statut = "En_attente" OR courriers.statut = "Non_traite" THEN 1 ELSE 0 END) as en_attente
            ')
            ->leftJoin('courriers', function($join) use ($annee) {
                $join->on('services.idservice', '=', 'courriers.idservice')
                     ->whereYear('courriers.date_creation', $annee);
            })
            ->groupBy('services.idservice', 'services.intitule', 'services.type_service')
            ->havingRaw('COUNT(courriers.idcourrier) > 0')
            ->orderByDesc('total_annee')
            ->get();

        $annees = range(now()->year, max(now()->year - 5, 2020));

        return view('rapports.index', compact('stats','par_mois','par_origine','par_service','annee','annees'));
    }
}