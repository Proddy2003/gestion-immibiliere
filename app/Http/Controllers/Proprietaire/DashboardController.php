<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Visite;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $biens = Bien::with('images')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $bienIds = $biens->pluck('id');

        $stats = [
            'biens_total'    => $biens->count(),
            'biens_libres'   => $biens->where('statut', 'libre')->count(),
            'biens_occupes'  => $biens->whereIn('statut', ['occupe', 'sous_compromis'])->count(),
            'visites_attente'=> Visite::whereIn('bien_id', $bienIds)->where('statut', 'en_attente')->count(),
        ];

        return view('proprietaire.dashboard', compact('biens', 'stats'));
    }
}
