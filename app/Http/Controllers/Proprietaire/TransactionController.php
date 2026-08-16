<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        // Scope de sécurité en tête de requête : uniquement les contrats sur les biens du
        // propriétaire connecté. Les filtres ci-dessous s'AND-combinent avec ce scope.
        $query = Transaction::with(['bien', 'client', 'agent'])
            ->whereHas('bien', fn ($q) => $q->where('user_id', Auth::id()));

        if ($request->filled('statut'))  $query->where('statut', $request->statut);
        if ($request->filled('bien_id')) $query->where('bien_id', $request->bien_id);

        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_transaction', [$periode['debut'], $periode['fin']]);
        }

        $transactions = $query->latest()->paginate(10)->withQueryString();

        $biens = $filters->optionsBiensPour(Auth::id());

        return view('proprietaire.contrats.index', compact('transactions', 'biens', 'periode'));
    }

    public function document(Transaction $transaction)
    {
        abort_if($transaction->bien->user_id !== Auth::id(), 403);

        $transaction->load(['bien.proprietaire', 'client', 'agent']);

        return view('pdf.contrat', compact('transaction'));
    }
}
