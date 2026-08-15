<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Favori;
use App\Models\Visite;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $visites = Visite::with('bien')
            ->where('client_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Récupérer les biens favoris via la table pivot 'favoris'
        $favorisBienIds = Favori::where('user_id', $user->id)
            ->pluck('bien_id');

        $favoris = Bien::with('images')
            ->whereIn('id', $favorisBienIds)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'visites_total'      => Visite::where('client_id', $user->id)->count(),
            'visites_confirmees' => Visite::where('client_id', $user->id)->where('statut', 'confirmee')->count(),
            'visites_attente'    => Visite::where('client_id', $user->id)->where('statut', 'en_attente')->count(),
            'favoris_total'      => Favori::where('user_id', $user->id)->count(),
        ];

        return view('client.dashboard', compact('visites', 'favoris', 'stats'));
    }
}
