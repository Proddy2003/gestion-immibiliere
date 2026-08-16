<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\Depense;
use App\Models\Paiement;
use App\Models\Reversement;
use App\Models\Transaction;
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

        // Séries des graphiques : entièrement déléguées au service commun (P3B).
        $series = $reporting->getFinancialSeries($periode['debut'], $periode['fin']);

        // Indicateurs d'état actuel : jamais filtrés par période. "Reste à reverser" y est inclus
        // volontairement — c'est un solde cumulatif (comme "disponible" dans calculReversement()),
        // pas un montant généré pendant une fenêtre de temps.
        $transactionsActives = Transaction::where('statut', '!=', 'annulee')->get();
        $totalEncaisseGlobal = 0;
        $commissionGlobale   = 0;
        foreach ($transactionsActives as $transaction) {
            $calcul = $transaction->calculReversement();
            $totalEncaisseGlobal += $calcul['total_encaisse'];
            $commissionGlobale   += $calcul['commission'];
        }
        $netGlobal        = $totalEncaisseGlobal - $commissionGlobale;
        $dejaReverseGlobal = (float) Reversement::where('statut', 'effectue')->sum('montant');

        $statsEtat = [
            'paiements_attente'    => Paiement::where('statut', 'en_attente')->count(),
            'reversements_attente' => Reversement::where('statut', 'en_attente')->count(),
            'reste_a_reverser'     => $netGlobal - $dejaReverseGlobal,
            'depenses_mois'        => Depense::whereRaw("EXTRACT(MONTH FROM date_depense) = EXTRACT(MONTH FROM NOW())")
                ->whereRaw("EXTRACT(YEAR FROM date_depense) = EXTRACT(YEAR FROM NOW())")
                ->sum('montant'),
        ];

        // Indicateurs "sur la période" : dates de référence fixées en P2A/P2B
        // (Paiement → date_paiement, Reversement effectué → date_execution).
        // Encaissé reversable / commission / net restent calculés via calculReversement(),
        // jamais recalculés indépendamment — seule la fenêtre de paiements considérée change.
        $totalEncaissePeriode      = 0;
        $commissionAgencePeriode   = 0;
        foreach ($transactionsActives as $transaction) {
            $calcul = $transaction->calculReversement($periode['debut'], $periode['fin']);
            $totalEncaissePeriode    += $calcul['total_encaisse'];
            $commissionAgencePeriode += $calcul['commission'];
        }

        $statsPeriode = [
            'paiements_encaisses' => (float) Paiement::where('statut', 'valide')
                ->whereBetween('date_paiement', [$periode['debut'], $periode['fin']])
                ->sum('montant'),
            'encaisse_reversable' => $totalEncaissePeriode,
            'commission_agence'   => $commissionAgencePeriode,
            'net_proprietaires'   => $totalEncaissePeriode - $commissionAgencePeriode,
            'reversements_effectues' => (float) Reversement::where('statut', 'effectue')
                ->whereBetween('date_execution', [$periode['debut'], $periode['fin']])
                ->sum('montant'),
        ];

        $paiementsAttente = Paiement::with(['client', 'bien'])
            ->where('statut', 'en_attente')
            ->latest()
            ->take(5)
            ->get();

        $reversementsAttente = Reversement::with('proprietaire')
            ->where('statut', 'en_attente')
            ->latest()
            ->take(5)
            ->get();

        $depensesRecentes = Depense::latest('date_depense')
            ->take(5)
            ->get();

        return view('comptable.dashboard', compact(
            'statsEtat', 'statsPeriode', 'periode', 'series', 'paiementsAttente', 'reversementsAttente', 'depensesRecentes'
        ));
    }
}
