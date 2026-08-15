<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'biens_actifs'        => Bien::whereRaw('"actif" = true')->count(),
            'visites_aujourd_hui' => Visite::whereRaw('"date_souhaitee"::date = ?', [today()->toDateString()])->count(),
            'biens_a_valider'     => Bien::whereRaw('"valide" = false')->count(),
            'transactions_total'  => Visite::where('statut', 'finalisee')->count(),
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
            ->whereRaw('"valide" = false')
            ->latest()
            ->take(4)
            ->get();

        $biensParType = Bien::selectRaw('type, count(*) as total')
            ->whereRaw('"actif" = true')
            ->groupBy('type')
            ->get();

        return view('agent.dashboard', compact(
            'stats', 'visitesRecentes', 'biensRecents',
            'biensAValider', 'biensParType'
        ));
    }
}
