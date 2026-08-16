<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\MessageContact;
use App\Models\Paiement;
use App\Models\Reversement;
use App\Models\Transaction;
use App\Models\User;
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

        // Séries des graphiques : entièrement déléguées au service commun (P3B), sans scope —
        // biens/visites/contrats/financier globaux.
        $series = $reporting->getAdminSeries($periode['debut'], $periode['fin']);

        // Indicateurs d'état : jamais filtrés par période, ils décrivent la situation actuelle.
        // "Déjà reversé"/"Reste à reverser" y sont inclus pour la même raison que chez le
        // comptable/propriétaire : ce sont des soldes cumulés, pas un flux généré sur une fenêtre.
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
            'utilisateurs_total'   => User::count(),
            'biens_actifs'         => Bien::where('statut_validation', 'valide')->count(),
            'visites_attente'      => Visite::where('statut', 'en_attente')->count(),
            'contrats_en_cours'    => Transaction::where('statut', 'en_cours')->count(),
            'contrats_finalises'   => Transaction::where('statut', 'finalisee')->count(),
            'paiements_attente'    => Paiement::where('statut', 'en_attente')->count(),
            'reversements_attente' => Reversement::where('statut', 'en_attente')->count(),
            'messages_non_lus'     => MessageContact::where('lu', false)->count(),
            'deja_reverse'         => $dejaReverseGlobal,
            'reste_a_reverser'     => $netGlobal - $dejaReverseGlobal,
        ];

        // Indicateurs financiers "sur la période" : dates métier P2A/P2B, calculReversement()
        // reste la seule source de vérité pour l'encaissé reversable/commission/net.
        $totalEncaissePeriode    = 0;
        $commissionAgencePeriode = 0;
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

        $utilisateursParRole = User::selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $derniersUtilisateurs = User::latest()->take(5)->get();
        $derniersMessages = MessageContact::latest()->take(5)->get();
        $derniersBiens = Bien::with('images')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'statsEtat', 'statsPeriode', 'periode', 'series',
            'utilisateursParRole', 'derniersUtilisateurs', 'derniersMessages', 'derniersBiens'
        ));
    }
}
