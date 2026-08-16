<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Reversement;
use App\Models\Transaction;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class ReversementController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Reversement::with(['proprietaire', 'transaction.bien'])->latest();

        if ($request->filled('statut'))          $query->where('statut', $request->statut);
        if ($request->filled('proprietaire_id')) $query->where('proprietaire_id', $request->proprietaire_id);
        if ($request->filled('transaction_id'))  $query->where('transaction_id', $request->transaction_id);

        // Période optionnelle (P4D), date de référence Reversement = date_execution (P2A),
        // pertinente uniquement pour un 'effectue'. Un 'en_attente' n'a jamais de date_execution :
        // il est naturellement exclu dès qu'une période est appliquée, sans forcer statut=effectue.
        $periode = null;
        if ($request->filled('periode')) {
            $periode = PeriodeFilter::resoudre($request->periode, $request->get('date_debut'), $request->get('date_fin'));
            $query->whereNotNull('date_execution')->whereBetween('date_execution', [$periode['debut'], $periode['fin']]);
        }

        $reversements = $query->paginate(15)->withQueryString();

        $stats = [
            'en_attente' => Reversement::where('statut', 'en_attente')->count(),
            'total_du'   => Reversement::where('statut', 'en_attente')->sum('montant'),
            'total_verse'=> Reversement::where('statut', 'effectue')->sum('montant'),
        ];

        // Contrats éligibles à la CRÉATION d'un reversement (disponible > 0) — inchangé.
        $contratsEligibles = Transaction::with(['client', 'bien.proprietaire'])
            ->where('statut', '!=', 'annulee')
            ->get()
            ->map(function ($transaction) {
                $transaction->calcul = $transaction->calculReversement();
                return $transaction;
            })
            ->filter(fn ($t) => $t->calcul['disponible'] > 0)
            ->values();

        // Options du FILTRE "Contrat" : tous les contrats non annulés, pas seulement ceux avec
        // un disponible > 0 (un contrat déjà entièrement reversé doit rester filtrable).
        $proprietaires  = $filters->optionsProprietaires();
        $contratsFiltre = $filters->optionsContratsPour();

        return view('comptable.reversements.index', compact(
            'reversements', 'stats', 'contratsEligibles', 'proprietaires', 'contratsFiltre', 'periode'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'montant'        => 'required|numeric|min:1',
        ]);

        $transaction = Transaction::with('bien')->findOrFail($data['transaction_id']);

        abort_if($transaction->statut === 'annulee', 422, 'Ce contrat est annulé, aucun reversement ne peut y être rattaché.');

        // Recalcul officiel côté serveur au moment de la création : ne jamais faire confiance
        // au montant "disponible" affiché dans le formulaire, qui peut être obsolète.
        $calcul = $transaction->calculReversement();

        abort_if(
            $data['montant'] > $calcul['disponible'],
            422,
            'Le montant demandé (' . number_format($data['montant'], 0, ',', ' ') . ' FCFA) dépasse le montant disponible (' . number_format($calcul['disponible'], 0, ',', ' ') . ' FCFA).'
        );

        $reversement = Reversement::create([
            'proprietaire_id' => $transaction->bien->user_id,
            'transaction_id'  => $transaction->id,
            'comptable_id'    => auth()->id(),
            'montant'         => $data['montant'],
            'statut'          => 'en_attente',
        ]);

        ActivityLog::log('Création', 'Reversement ' . $reversement->reference . ' (' . $reversement->proprietaire->nom_complet . ') — Contrat #' . $transaction->id);

        return redirect()->route('comptable.reversements.index')
            ->with('success', 'Reversement créé avec succès.');
    }

    public function marquerEffectue(Reversement $reversement)
    {
        abort_if($reversement->statut !== 'en_attente', 422, 'Ce reversement ne peut plus être effectué.');

        // Le montant engagé à la création n'est jamais recalculé ici : on exécute
        // le reversement tel qu'il a été validé, on ne le remodifie pas.
        $reversement->update([
            'statut'          => 'effectue',
            'effectue_par_id' => auth()->id(),
            'date_execution'  => now(),
        ]);

        ActivityLog::log('Exécution', 'Reversement ' . $reversement->reference . ' effectué — '
            . number_format($reversement->montant, 0, ',', ' ') . ' FCFA — Propriétaire : ' . $reversement->proprietaire->nom_complet
            . ($reversement->transaction_id ? ' — Contrat #' . $reversement->transaction_id : ''));

        return back()->with('success', 'Reversement marqué comme effectué.');
    }
}
