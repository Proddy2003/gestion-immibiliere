<?php

namespace App\Http\Controllers\Comptable;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index(Request $request)
    {
        $query = Paiement::with(['client', 'bien'])->latest();

        if ($request->filled('statut'))    $query->where('statut',     $request->statut);
        if ($request->filled('type'))      $query->where('type_frais', $request->type);

        $paiements = $query->paginate(15);

        $stats = [
            'total_valide' => Paiement::where('statut', 'valide')->sum('montant'),
            'en_attente'   => Paiement::where('statut', 'en_attente')->count(),
            'valide'       => Paiement::where('statut', 'valide')->count(),
            'ce_mois'      => Paiement::whereRaw("EXTRACT(MONTH FROM created_at) = EXTRACT(MONTH FROM NOW())")
                ->whereRaw("EXTRACT(YEAR FROM created_at) = EXTRACT(YEAR FROM NOW())")
                ->count(),
        ];

        $clients = User::where('role', 'client')->get();
        $biens   = Bien::whereRaw('"actif" = true')->get();

        return view('comptable.paiements.index', compact('paiements', 'stats', 'clients', 'biens'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:users,id',
            'bien_id'   => 'required|exists:biens,id',
            'type'      => 'required|in:frais_visite,frais_dossier,commission,loyer,acompte',
            'montant'   => 'required|numeric|min:0',
            'notes'     => 'nullable|string',
        ]);

        Paiement::create([
            'client_id'     => $data['client_id'],
            'bien_id'       => $data['bien_id'],
            'agent_id'      => auth()->id(),
            'type_frais'    => $data['type'],
            'montant'       => $data['montant'],
            'notes'         => $data['notes'] ?? null,
            'statut'        => 'en_attente',
            'date_paiement' => now(),
        ]);

        return redirect()->route('comptable.paiements.index')
            ->with('success', 'Paiement enregistré avec succès.');
    }

    public function valider(Paiement $paiement)
    {
        $paiement->update([
            'statut'        => 'valide',
            'date_paiement' => now(),
        ]);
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

    public function destroy(Paiement $paiement)
    {
        $paiement->update(['statut' => 'annule']);
        return back()->with('success', 'Paiement annulé.');
    }
}
