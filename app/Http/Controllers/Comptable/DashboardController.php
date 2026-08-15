<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\Depense;
use App\Models\Paiement;
use App\Models\Reversement;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'paiements_attente'   => Paiement::where('statut', 'en_attente')->count(),
            'total_encaisse'      => Paiement::where('statut', 'valide')->sum('montant'),
            'depenses_mois'       => Depense::whereRaw("EXTRACT(MONTH FROM date_depense) = EXTRACT(MONTH FROM NOW())")
                ->whereRaw("EXTRACT(YEAR FROM date_depense) = EXTRACT(YEAR FROM NOW())")
                ->sum('montant'),
            'reversements_attente'=> Reversement::where('statut', 'en_attente')->count(),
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
            'stats', 'paiementsAttente', 'reversementsAttente', 'depensesRecentes'
        ));
    }
}
