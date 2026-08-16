<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Paiement::with(['client', 'bien'])->latest();

        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('type'))   $query->where('type_frais', $request->type);

        // Propriétaire : pas de colonne directe sur paiements, on passe par bien.user_id.
        if ($request->filled('proprietaire_id')) {
            $proprietaireId = $request->proprietaire_id;
            $query->whereHas('bien', fn ($q) => $q->where('user_id', $proprietaireId));
        }

        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('agent_id'))  $query->where('agent_id', $request->agent_id);

        // Période optionnelle (P4C), date de référence Paiement = date_paiement (P2A) — jamais
        // created_at : ce champ est réécrit à la validation, donc il représente réellement la
        // date d'encaissement pour un paiement valide, pas seulement sa date de saisie.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_paiement', [$periode['debut'], $periode['fin']]);
        }

        $paiements = $query->paginate(15)->withQueryString();

        $stats = [
            'total_valide' => Paiement::where('statut', 'valide')->sum('montant'),
            'en_attente'   => Paiement::where('statut', 'en_attente')->count(),
            'valide'       => Paiement::where('statut', 'valide')->count(),
        ];

        $proprietaires = $filters->optionsProprietaires();
        $clients       = $filters->optionsClients();
        $agents        = $filters->optionsAgents();

        return view('admin.paiements.index', compact('paiements', 'stats', 'proprietaires', 'clients', 'agents', 'periode'));
    }
}
