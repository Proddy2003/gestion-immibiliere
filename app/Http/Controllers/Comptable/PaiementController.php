<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Paiement;
use App\Models\Transaction;
use App\Models\Visite;
use App\Services\FilterService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    // Types de frais réglables avant qu'un contrat n'existe : rattachés à la visite.
    private const TYPES_SUR_VISITE = ['frais_visite'];

    // Tous les autres types supposent un contrat déjà créé.
    private const TYPES_SUR_CONTRAT = ['frais_dossier', 'acompte', 'loyer', 'commission'];

    public function index(Request $request, FilterService $filters)
    {
        $query = Paiement::with(['client', 'bien'])->latest();

        if ($request->filled('statut'))    $query->where('statut',     $request->statut);
        if ($request->filled('type'))      $query->where('type_frais', $request->type);

        // Propriétaire : pas de colonne directe sur paiements, on passe par bien.user_id.
        if ($request->filled('proprietaire_id')) {
            $proprietaireId = $request->proprietaire_id;
            $query->whereHas('bien', fn ($q) => $q->where('user_id', $proprietaireId));
        }

        if ($request->filled('transaction_id')) $query->where('transaction_id', $request->transaction_id);

        // Période optionnelle (P4D), date de référence Paiement = date_paiement (P2A).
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
            'ce_mois'      => Paiement::whereRaw("EXTRACT(MONTH FROM created_at) = EXTRACT(MONTH FROM NOW())")
                ->whereRaw("EXTRACT(YEAR FROM created_at) = EXTRACT(YEAR FROM NOW())")
                ->count(),
        ];

        // Visites finalisées (éligibles à un frais_visite), et contrats non annulés (éligibles aux autres types).
        $visitesEligibles = Visite::with(['client', 'bien'])
            ->where('statut', 'finalisee')
            ->latest()
            ->get();

        $contratsEligibles = Transaction::with(['client', 'bien.proprietaire'])
            ->where('statut', '!=', 'annulee')
            ->latest()
            ->get();

        $proprietaires = $filters->optionsProprietaires();

        return view('comptable.paiements.index', compact(
            'paiements', 'stats', 'visitesEligibles', 'contratsEligibles', 'proprietaires', 'periode'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'           => 'required|in:frais_visite,frais_dossier,commission,loyer,acompte',
            'visite_id'      => 'required_if:type,frais_visite|nullable|exists:visites,id',
            'transaction_id' => 'required_unless:type,frais_visite|nullable|exists:transactions,id',
            'montant'        => 'required|numeric|min:0',
            'mode_paiement'  => 'required|in:especes,virement,orange_money,wave,cheque',
            'notes'          => 'nullable|string',
        ]);

        // Le client et le bien sont toujours déduits côté serveur du rattachement choisi,
        // jamais acceptés depuis le formulaire.
        if (in_array($data['type'], self::TYPES_SUR_VISITE, true)) {
            $visite = Visite::findOrFail($data['visite_id']);

            abort_if($visite->statut === 'annulee', 422, 'Cette visite est annulée, aucun frais ne peut y être rattaché.');

            $clientId = $visite->client_id;
            $bienId   = $visite->bien_id;
            $visiteId = $visite->id;
            $transactionId = null;
        } else {
            $transaction = Transaction::findOrFail($data['transaction_id']);

            abort_if($transaction->statut === 'annulee', 422, 'Ce contrat est annulé, aucun paiement ne peut y être rattaché.');

            $clientId = $transaction->client_id;
            $bienId   = $transaction->bien_id;
            $visiteId = null;
            $transactionId = $transaction->id;
        }

        $paiement = Paiement::create([
            'client_id'      => $clientId,
            'bien_id'        => $bienId,
            'visite_id'      => $visiteId,
            'transaction_id' => $transactionId,
            'agent_id'       => auth()->id(),
            'type_frais'     => $data['type'],
            'montant'        => $data['montant'],
            'mode_paiement'  => $data['mode_paiement'],
            'notes'          => $data['notes'] ?? null,
            'statut'         => 'en_attente',
            'date_paiement'  => now(),
        ]);

        ActivityLog::log('Enregistrement', 'Paiement ' . $paiement->reference);

        return redirect()->route('comptable.paiements.index')
            ->with('success', 'Paiement enregistré avec succès.');
    }

    public function valider(Paiement $paiement)
    {
        abort_if($paiement->statut !== 'en_attente', 422, 'Seul un paiement en attente peut être validé.');

        $paiement->update([
            'statut'        => 'valide',
            'date_paiement' => now(),
        ]);

        ActivityLog::log('Validation', 'Paiement ' . $paiement->reference);

        return back()->with('success', 'Paiement validé avec succès.');
    }

    public function quittance(Paiement $paiement)
    {
        $paiement->load(['client', 'bien']);

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
        <title>Quittance #'.$paiement->id.'</title>
        <style>
            body{font-family:Arial,sans-serif;max-width:600px;margin:40px auto;color:#1f2937}
            .header{background:linear-gradient(135deg,#1a6fc4,#17a876);color:#fff;padding:20px;border-radius:8px;margin-bottom:20px}
            .row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f3f4f6;font-size:.9rem}
            .total{font-size:1.75rem;font-weight:800;color:#1a6fc4;text-align:center;padding:20px;background:#e8f2fd;border-radius:8px;margin-top:20px}
            .footer{text-align:center;color:#9ca3af;font-size:.75rem;margin-top:20px}
            @media print{.no-print{display:none}}
        </style></head><body>
        <div class="header">
            <h2 style="margin:0;font-size:1.4rem">QUITTANCE DE PAIEMENT</h2>
            <p style="margin:6px 0 0;opacity:.85;font-size:.85rem">
                '.config('app.name').' — Réf. QUI-'.str_pad($paiement->id,4,'0',STR_PAD_LEFT).'
            </p>
        </div>
        <div class="row"><span>Client</span><strong>'.($paiement->client->nom_complet ?? '-').'</strong></div>
        <div class="row"><span>Bien</span><strong>'.($paiement->bien->nom ?? '-').'</strong></div>
        <div class="row"><span>Ville</span><span>'.($paiement->bien->ville ?? '-').'</span></div>
        <div class="row"><span>Type de frais</span><span>'.($paiement->type_frais_label ?? '-').'</span></div>
        <div class="row"><span>Mode de paiement</span><span>'.ucfirst($paiement->mode_paiement ?? 'Espèces').'</span></div>
        <div class="row"><span>Date</span><span>'.now()->format('d/m/Y').'</span></div>
        <div class="row"><span>Statut</span><span style="color:#17a876;font-weight:700">✅ Validé</span></div>
        <div class="total">'.number_format($paiement->montant, 0, ',', ' ').' FCFA</div>
        <div class="footer">
            Document généré par '.config('app.name').'<br>
            Institut Supérieur d\'Informatique — Dakar, Sénégal
        </div>
        <div class="no-print" style="text-align:center;margin-top:24px">
            <button onclick="window.print()"
                    style="background:#1a6fc4;color:#fff;border:none;padding:10px 28px;border-radius:6px;cursor:pointer;font-size:1rem;font-weight:600">
                🖨️ Imprimer / Sauvegarder PDF
            </button>
        </div>
        </body></html>';

        return response($html)->header('Content-Type', 'text/html');
    }

    public function destroy(Request $request, Paiement $paiement)
    {
        abort_if($paiement->statut !== 'en_attente', 422, 'Seul un paiement en attente peut être annulé.');

        $data = $request->validate([
            'motif_annulation' => 'required|string|max:500',
        ]);

        $paiement->update([
            'statut'           => 'annule',
            'motif_annulation' => $data['motif_annulation'],
        ]);

        ActivityLog::log('Annulation', 'Paiement ' . $paiement->reference . ' — motif : ' . $data['motif_annulation']);

        return back()->with('success', 'Paiement annulé.');
    }
}
