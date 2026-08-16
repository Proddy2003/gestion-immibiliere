<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        // Scope de sécurité en tête de requête : uniquement les paiements sur les biens du
        // propriétaire connecté. Les filtres ci-dessous s'AND-combinent avec ce scope, donc
        // un bien_id/transaction_id forgé pointant vers un autre propriétaire ne peut jamais
        // sortir de ce périmètre.
        $query = Paiement::with(['bien', 'client'])
            ->whereHas('bien', fn ($q) => $q->where('user_id', Auth::id()));

        if ($request->filled('statut'))         $query->where('statut', $request->statut);
        if ($request->filled('bien_id'))        $query->where('bien_id', $request->bien_id);
        if ($request->filled('transaction_id')) $query->where('transaction_id', $request->transaction_id);

        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereBetween('date_paiement', [$periode['debut'], $periode['fin']]);
        }

        $paiements = $query->latest()->paginate(10)->withQueryString();

        $biens          = $filters->optionsBiensPour(Auth::id());
        $contratsFiltre = $filters->optionsContratsPour(null, $biens->pluck('id'));

        return view('proprietaire.paiements.index', compact('paiements', 'biens', 'contratsFiltre', 'periode'));
    }
}
