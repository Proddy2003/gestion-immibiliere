<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ParametreAgence;
use App\Models\Transaction;
use App\Models\Visite;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request, FilterService $filters)
    {
        $query = Transaction::with(['bien', 'client', 'agent'])->latest();

        if ($request->filled('statut'))    $query->where('statut', $request->statut);
        if ($request->filled('type'))      $query->where('type', $request->type);
        if ($request->filled('bien_id'))   $query->where('bien_id', $request->bien_id);
        if ($request->filled('client_id')) $query->where('client_id', $request->client_id);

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

        $visitesEligibles = Visite::with(['client', 'bien'])
            ->where('statut', 'finalisee')
            ->whereDoesntHave('transaction')
            ->latest()
            ->get();

        $tauxCommission = ParametreAgence::courant()->taux_commission;

        $biens   = $filters->optionsBiensPour();
        $clients = $filters->optionsClients();

        return view('agent.transactions.index', compact(
            'transactions', 'stats', 'visitesEligibles', 'tauxCommission', 'biens', 'clients', 'periode'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'visite_id' => 'required|exists:visites,id',
            'type'      => 'required|in:location,vente',
            'montant'   => 'required|numeric|min:0',
        ]);

        $visite = Visite::with('bien')->findOrFail($data['visite_id']);

        abort_if($visite->statut !== 'finalisee', 422, 'La visite doit être finalisée avant de créer un contrat.');
        abort_if($visite->transaction()->exists(), 422, 'Un contrat existe déjà pour cette visite.');
        abort_if($visite->bien->transactionActive(), 422, 'Ce bien possède déjà un contrat actif. Impossible de créer un nouveau contrat.');

        // La commission n'est jamais acceptée depuis le formulaire : elle est calculée
        // côté serveur à partir du taux courant, figé dans le contrat pour rester
        // correcte même si le taux de l'agence change ensuite.
        $taux       = ParametreAgence::courant()->taux_commission;
        $commission = round($data['montant'] * $taux / 100, 2);

        $transaction = Transaction::create([
            'visite_id'        => $visite->id,
            'bien_id'          => $visite->bien_id,
            'client_id'        => $visite->client_id,
            'agent_id'         => auth()->id(),
            'type'             => $data['type'],
            'montant'          => $data['montant'],
            'taux_commission'  => $taux,
            'commission'       => $commission,
            'date_transaction' => now(),
            'statut'           => 'en_cours',
        ]);

        $visite->bien->update([
            'statut' => $data['type'] === 'vente' ? 'vendu_loue' : 'occupe',
        ]);

        ActivityLog::log('Création', 'Contrat #' . $transaction->id . ' (' . $visite->bien->nom . ')');

        return redirect()->route('agent.transactions.index')
            ->with('success', 'Contrat créé avec succès pour ' . $transaction->client->nom_complet . '.');
    }

    public function contrat(Transaction $transaction)
    {
        $transaction->load(['bien.proprietaire', 'client', 'agent']);

        return view('pdf.contrat', compact('transaction'));
    }

    public function finaliser(Transaction $transaction)
    {
        abort_if($transaction->statut !== 'en_cours', 422, 'Seul un contrat en cours peut être finalisé.');

        $transaction->update(['statut' => 'finalisee']);

        ActivityLog::log('Finalisation', 'Contrat #' . $transaction->id . ' (' . $transaction->bien->nom . ')');

        return back()->with('success', 'Contrat marqué comme finalisé.');
    }

    public function annuler(Request $request, Transaction $transaction)
    {
        abort_if($transaction->statut !== 'en_cours', 422, 'Seul un contrat en cours peut être annulé.');
        abort_if(
            $transaction->paiements()->where('statut', 'valide')->exists(),
            422,
            'Ce contrat ne peut pas être annulé car des paiements ont déjà été validés.'
        );
        abort_if(
            $transaction->reversements()->exists(),
            422,
            'Ce contrat ne peut pas être annulé car un reversement financier existe déjà.'
        );

        $data = $request->validate([
            'motif_annulation' => 'required|string|max:500',
        ]);

        $transaction->update([
            'statut'           => 'annulee',
            'motif_annulation' => $data['motif_annulation'],
        ]);

        // Remettre le bien à "libre" seulement si aucun autre contrat actif ne le gouverne.
        $bien = $transaction->bien;
        if (!$bien->transactionActive()) {
            $bien->update(['statut' => 'libre']);
        }

        ActivityLog::log('Annulation', 'Contrat #' . $transaction->id . ' (' . $bien->nom . ') — motif : ' . $data['motif_annulation']);

        return back()->with('success', 'Contrat annulé.');
    }
}
