<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\MessageContact;
use App\Models\Paiement;
use App\Models\User;
use App\Models\Visite;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'utilisateurs_total' => User::count(),
            'biens_total'        => Bien::count(),
            'visites_total'      => Visite::count(),
            'paiements_valides'  => Paiement::where('statut', 'valide')->sum('montant'),
            'messages_non_lus'   => MessageContact::where('lu', false)->count(),
        ];

        $utilisateursParRole = User::selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $derniersUtilisateurs = User::latest()->take(5)->get();
        $derniersMessages = MessageContact::latest()->take(5)->get();
        $derniersBiens = Bien::with('images')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'utilisateursParRole', 'derniersUtilisateurs', 'derniersMessages', 'derniersBiens'
        ));
    }
}
