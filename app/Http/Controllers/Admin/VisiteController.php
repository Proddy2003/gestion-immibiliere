<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visite;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class VisiteController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Visite::with(['client', 'bien', 'agent'])->latest();

        if ($request->filled('statut')) $query->where('statut', $request->statut);

        // Propriétaire : pas de colonne directe sur visites, on passe par bien.user_id.
        if ($request->filled('proprietaire_id')) {
            $proprietaireId = $request->proprietaire_id;
            $query->whereHas('bien', fn ($q) => $q->where('user_id', $proprietaireId));
        }

        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('agent_id'))  $query->where('agent_id', $request->agent_id);

        // Période optionnelle (P4C), date de référence Visite = date_confirmee (P2A) : une visite
        // en_attente (date_confirmee = NULL) ne peut jamais matcher un whereBetween, donc elle
        // disparaît naturellement dès qu'une période est appliquée — comportement voulu.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_confirmee', [$periode['debut'], $periode['fin']]);
        }

        $visites = $query->paginate(15)->withQueryString();

        $stats = [
            'en_attente' => Visite::where('statut', 'en_attente')->count(),
            'confirmee'  => Visite::where('statut', 'confirmee')->count(),
            'finalisee'  => Visite::where('statut', 'finalisee')->count(),
            'annulee'    => Visite::where('statut', 'annulee')->count(),
        ];

        $proprietaires = $filters->optionsProprietaires();
        $clients       = $filters->optionsClients();
        $agents        = $filters->optionsAgents();

        return view('admin.visites.index', compact('visites', 'stats', 'proprietaires', 'clients', 'agents', 'periode'));
    }
}
