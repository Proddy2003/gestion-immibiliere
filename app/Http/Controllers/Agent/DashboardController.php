<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Transaction;
use App\Models\Visite;
use App\Services\ReportingService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, ReportingService $reporting)
    {
        $periode = PeriodeFilter::resoudre(
            $request->get('periode', 'mois'),
            $request->get('date_debut'),
            $request->get('date_fin')
        );

        // Aucun calcul de série ici : tout passe par le service commun (P3B).
        $series = $reporting->getAgentSeries($periode['debut'], $periode['fin']);

        // Indicateurs d'état actuel : jamais filtrés par période, ils décrivent la situation
        // maintenant, pas ce qui s'est passé pendant la période sélectionnée.
        $statsEtat = [
            'biens_actifs'        => Bien::where('statut_validation', 'valide')->count(),
            'biens_a_valider'     => Bien::where('statut_validation', 'en_attente')->count(),
            'contrats_en_cours'   => Transaction::where('statut', 'en_cours')->count(),
            'visites_aujourd_hui' => Visite::whereRaw('"date_souhaitee"::date = ?', [today()->toDateString()])->count(),
        ];

        // Indicateurs "sur la période" : dates de référence fixées en P2A
        // (Visite → date_confirmee, Contrat → date_transaction, Bien → created_at).
        $statsPeriode = [
            'visites_confirmees' => Visite::whereBetween('date_confirmee', [$periode['debut'], $periode['fin']])->count(),
            'contrats_crees'     => Transaction::whereBetween('date_transaction', [$periode['debut'], $periode['fin']])->count(),
            'contrats_finalises' => Transaction::where('statut', 'finalisee')
                ->whereBetween('date_transaction', [$periode['debut'], $periode['fin']])->count(),
            'contrats_annules'   => Transaction::where('statut', 'annulee')
                ->whereBetween('date_transaction', [$periode['debut'], $periode['fin']])->count(),
            'biens_ajoutes'      => Bien::whereBetween('created_at', [$periode['debut'], $periode['fin']])->count(),
        ];

        $visitesRecentes = Visite::with(['client', 'bien'])
            ->latest()
            ->take(5)
            ->get();

        $biensRecents = Bien::with('images')
            ->latest()
            ->take(5)
            ->get();

        $biensAValider = Bien::with('images')
            ->where('statut_validation', 'en_attente')
            ->latest()
            ->take(4)
            ->get();

        $biensParType = Bien::selectRaw('type, count(*) as total')
            ->where('statut_validation', 'valide')
            ->groupBy('type')
            ->get();

        return view('agent.dashboard', compact(
            'statsEtat', 'statsPeriode', 'periode', 'series', 'visitesRecentes', 'biensRecents',
            'biensAValider', 'biensParType'
        ));
    }
}
