<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Relevé de reversement {{ $reversement->reference }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; color: #1f2937; }
        .header { background: linear-gradient(135deg, #1a6fc4, #17a876); color: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f3f4f6; font-size: .9rem; }
        .total { font-size: 1.75rem; font-weight: 800; color: #1a6fc4; text-align: center; padding: 20px; background: #e8f2fd; border-radius: 8px; margin-top: 20px; }
        .footer { text-align: center; color: #9ca3af; font-size: .75rem; margin-top: 20px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="header">
    <h2 style="margin:0;font-size:1.4rem">RELEVÉ DE REVERSEMENT</h2>
    <p style="margin:6px 0 0;opacity:.85;font-size:.85rem">
        JappoImmo — Réf. {{ $reversement->reference }}
    </p>
</div>

<div class="row"><span>Propriétaire</span><strong>{{ auth()->user()->nom_complet }}</strong></div>
<div class="row"><span>Bien</span><span>{{ $reversement->transaction->bien->nom ?? '—' }}</span></div>
<div class="row"><span>Contrat</span><span>{{ $reversement->transaction_id ? '#' . $reversement->transaction_id . ' — ' . ($reversement->transaction->type === 'vente' ? 'Vente' : 'Location') : '—' }}</span></div>
<div class="row"><span>Statut</span>
    <span style="font-weight:700;color:{{ $reversement->statut === 'effectue' ? '#17a876' : '#e08c1a' }}">
        {{ $reversement->statut === 'effectue' ? '✅ Effectué' : '⏳ En attente' }}
    </span>
</div>
@if($reversement->date_execution)
    <div class="row"><span>Date d'exécution</span><span>{{ \Carbon\Carbon::parse($reversement->date_execution)->format('d/m/Y') }}</span></div>
@endif
@if($reversement->effectuePar)
    <div class="row"><span>Effectué par</span><span>{{ $reversement->effectuePar->prenom }}</span></div>
@endif

<div class="total">{{ $reversement->montant_formate }}</div>

<div class="footer">
    Document généré par JappoImmo le {{ now()->format('d/m/Y à H:i') }}<br>
    Ce relevé est fourni à titre indicatif et ne remplace pas un document comptable officiel.
</div>

<div class="no-print" style="text-align:center;margin-top:24px">
    <button onclick="window.print()"
            style="background:#1a6fc4;color:#fff;border:none;padding:10px 28px;border-radius:6px;cursor:pointer;font-size:1rem;font-weight:600">
        🖨️ Imprimer / Sauvegarder PDF
    </button>
</div>

</body>
</html>
