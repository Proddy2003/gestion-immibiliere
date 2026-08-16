<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Transaction::with(['client', 'bien', 'agent'])->latest();

        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('type'))   $query->where('type', $request->type);

        // Propriétaire : pas de colonne directe sur transactions, on passe par bien.user_id.
        if ($request->filled('proprietaire_id')) {
            $proprietaireId = $request->proprietaire_id;
            $query->whereHas('bien', fn ($q) => $q->where('user_id', $proprietaireId));
        }

        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);
        if ($request->filled('agent_id'))  $query->where('agent_id', $request->agent_id);

        // Période optionnelle (P4C), date de référence Contrat = date_transaction (P2A) —
        // la date de création/signature du contrat, jamais une date de paiement.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_transaction', [$periode['debut'], $periode['fin']]);
        }

        $transactions = $query->paginate(15)->withQueryString();

        $stats = [
            'total'      => Transaction::count(),
            'en_cours'   => Transaction::where('statut', 'en_cours')->count(),
            'finalisees' => Transaction::where('statut', 'finalisee')->count(),
            'montant_total' => Transaction::whereIn('statut', ['en_cours', 'finalisee'])->sum('montant'),
        ];

        $proprietaires = $filters->optionsProprietaires();
        $clients       = $filters->optionsClients();
        $agents        = $filters->optionsAgents();

        return view('admin.transactions.index', compact('transactions', 'stats', 'proprietaires', 'clients', 'agents', 'periode'));
    }
}
