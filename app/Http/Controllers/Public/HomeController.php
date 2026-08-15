<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\User;
use App\Models\Visite;

class HomeController extends Controller
{
    public function index()
    {
        $biensRecents = Bien::with('images')
            ->disponible()
            ->latest()
            ->take(9)
            ->get();

        $stats = [
            'biens_disponibles' => Bien::disponible()->count(),
            'clients_inscrits'  => User::where('role', 'client')->count(),
            'transactions'      => Visite::where('statut', 'finalisee')->count(),
            'agents'            => User::where('role', 'agent')->count(),
        ];

        $parType = Bien::disponible()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('public.home', compact('biensRecents', 'stats', 'parType'));
    }
}
