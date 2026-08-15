<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use Illuminate\Http\Request;

class VisiteController extends Controller
{
    public function index(Request $request)
    {
        $query = Visite::with(['client', 'bien'])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date')) {
            $query->whereRaw('"date_souhaitee"::date = ?', [$request->date]);
        }

        $visites = $query->paginate(15);

        $stats = [
            'en_attente' => Visite::where('statut', 'en_attente')->count(),
            'confirmee'  => Visite::where('statut', 'confirmee')->count(),
            'finalisee'  => Visite::where('statut', 'finalisee')->count(),
            'annulee'    => Visite::where('statut', 'annulee')->count(),
        ];

        return view('agent.visites.index', compact('visites', 'stats'));
    }

    public function confirmer(Visite $visite)
    {
        $visite->update(['statut' => 'confirmee']);
        return back()->with('success', 'Visite confirmée avec succès.');
    }

    public function finaliser(Visite $visite)
    {
        $visite->update(['statut' => 'finalisee']);
        return back()->with('success', 'Visite finalisée.');
    }

    public function annuler(Visite $visite)
    {
        $visite->update(['statut' => 'annulee']);
        return back()->with('success', 'Visite annulée.');
    }

    public function destroy(Visite $visite)
    {
        $visite->delete();
        return back()->with('success', 'Visite supprimée.');
    }

    // Méthodes PDF (placeholder)
    public function bonVisite(Visite $visite)
    {
        return back()->with('success', 'Fonctionnalité PDF bientôt disponible.');
    }

    public function contrat(Visite $visite)
    {
        return back()->with('success', 'Fonctionnalité contrat bientôt disponible.');
    }
}
