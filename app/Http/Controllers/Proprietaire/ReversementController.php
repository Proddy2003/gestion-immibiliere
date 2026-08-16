<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Reversement;
use App\Models\Transaction;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReversementController extends Controller
{
    /**
     * Situation financière du propriétaire, calculée uniquement à partir de ses propres
     * contrats (jamais depuis tous les paiements de la plateforme).
     */
    private function situationFinanciere(): array
    {
        $transactions = Transaction::whereHas('bien', fn ($q) => $q->where('user_id', Auth::id()))
            ->where('statut', '!=', 'annulee')
            ->with('bien')
            ->get();

        $totalEncaisse = 0;
        $commission    = 0;

        foreach ($transactions as $transaction) {
            $calcul = $transaction->calculReversement();
            $totalEncaisse += $calcul['total_encaisse'];
            $commission    += $calcul['commission'];
        }

        $net = $totalEncaisse - $commission;

        $dejaReverse = (float) Reversement::where('proprietaire_id', Auth::id())
            ->where('statut', 'effectue')
            ->sum('montant');

        return [
            'transactions'    => $transactions,
            'total_encaisse'  => $totalEncaisse,
            'commission'      => $commission,
            'net'             => $net,
            'deja_reverse'    => $dejaReverse,
            'reste_a_reverser'=> $net - $dejaReverse,
        ];
    }

    public function index(Request $request, FilterService $filters)
    {
        $situation = $this->situationFinanciere();

        // Scope de sécurité en tête de requête : uniquement les reversements du propriétaire
        // connecté (colonne directe). Les filtres ci-dessous s'AND-combinent avec ce scope.
        $query = Reversement::where('proprietaire_id', Auth::id())->with('transaction.bien');

        if ($request->filled('statut'))         $query->where('statut', $request->statut);
        if ($request->filled('transaction_id')) $query->where('transaction_id', $request->transaction_id);

        // Bien : pas de colonne directe sur reversements, on passe par transaction.bien_id.
        if ($request->filled('bien_id')) {
            $bienId = $request->bien_id;
            $query->whereHas('transaction', fn ($q) => $q->where('bien_id', $bienId));
        }

        // Période optionnelle, date de référence = date_execution, pertinente uniquement pour
        // un reversement 'effectue' ; un 'en_attente' n'a jamais de date_execution, il est donc
        // naturellement exclu dès qu'une période est appliquée.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereNotNull('date_execution')->whereBetween('date_execution', [$periode['debut'], $periode['fin']]);
        }

        $reversements = $query->latest()->paginate(10)->withQueryString();

        $biens          = $filters->optionsBiensPour(Auth::id());
        $contratsFiltre = $filters->optionsContratsPour(null, $biens->pluck('id'));

        return view('proprietaire.reversements.index', compact('reversements', 'situation', 'biens', 'contratsFiltre', 'periode'));
    }

    public function show(Reversement $reversement)
    {
        abort_if($reversement->proprietaire_id !== Auth::id(), 403);

        $reversement->load(['transaction.bien', 'transaction.client', 'effectuePar']);

        return view('proprietaire.reversements.show', compact('reversement'));
    }

    public function releve(Reversement $reversement)
    {
        abort_if($reversement->proprietaire_id !== Auth::id(), 403);

        $reversement->load(['transaction.bien', 'effectuePar']);

        return view('pdf.releve-reversement', compact('reversement'));
    }

    /**
     * Relevé financier global : la situation du propriétaire sur l'ensemble de ses contrats,
     * pas seulement un reversement isolé.
     */
    public function releveGlobal()
    {
        $situation = $this->situationFinanciere();

        $reversementsEffectues = Reversement::where('proprietaire_id', Auth::id())
            ->where('statut', 'effectue')
            ->with('transaction.bien')
            ->orderByDesc('date_execution')
            ->get();

        return view('pdf.releve-financier-proprietaire', compact('situation', 'reversementsEffectues'));
    }
}
