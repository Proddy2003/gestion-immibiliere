<?php

namespace App\Http\Controllers\Comptable;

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

        // Contrat : cette liste EST la liste des contrats (Transaction = Contrat) ; filtrer par
        // "Contrat" revient donc à cibler une transaction précise via son id, pas une relation.
        if ($request->filled('transaction_id')) $query->where('id', $request->transaction_id);

        // Période optionnelle (P4D), date de référence Transaction = date_transaction (P2A).
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_transaction', [$periode['debut'], $periode['fin']]);
        }

        $transactions = $query->paginate(15)->withQueryString();

        $stats = [
            'total'         => Transaction::count(),
            'en_cours'      => Transaction::where('statut', 'en_cours')->count(),
            'finalisees'    => Transaction::where('statut', 'finalisee')->count(),
            'montant_total' => Transaction::whereIn('statut', ['en_cours', 'finalisee'])->sum('montant'),
        ];

        $proprietaires  = $filters->optionsProprietaires();
        $contratsFiltre = $filters->optionsContratsPour();

        return view('comptable.transactions.index', compact(
            'transactions', 'stats', 'proprietaires', 'contratsFiltre', 'periode'
        ));
    }
}
