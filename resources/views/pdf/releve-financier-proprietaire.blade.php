<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Relevé financier — {{ auth()->user()->nom_complet }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 680px; margin: 40px auto; color: #1f2937; }
        .header { background: linear-gradient(135deg, #1a6fc4, #17a876); color: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f3f4f6; font-size: .9rem; }
        .row.strong { font-weight: 700; }
        .section-title { font-size: .95rem; font-weight: 700; margin: 24px 0 8px; color: #1f2937; }
        .total { font-size: 1.6rem; font-weight: 800; color: #17a876; text-align: center; padding: 18px; background: #e0f7ef; border-radius: 8px; margin-top: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: .82rem; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #f3f4f6; }
        th { color: #6b7280; font-weight: 600; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; }
        .footer { text-align: center; color: #9ca3af; font-size: .75rem; margin-top: 24px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="header">
    <h2 style="margin:0;font-size:1.4rem">RELEVÉ FINANCIER DU PROPRIÉTAIRE</h2>
    <p style="margin:6px 0 0;opacity:.85;font-size:.85rem">
        JappoImmo — {{ auth()->user()->nom_complet }} — émis le {{ now()->format('d/m/Y') }}
    </p>
</div>

<div class="row"><span>Biens concernés</span><strong>{{ $situation['transactions']->pluck('bien_id')->unique()->count() }} bien(s)</strong></div>
<div class="row"><span>Contrats actifs pris en compte</span><strong>{{ $situation['transactions']->count() }}</strong></div>
<div class="row"><span>Total encaissé (loyers + acomptes validés)</span><strong>{{ number_format($situation['total_encaisse'], 0, ',', ' ') }} FCFA</strong></div>
<div class="row"><span>Commission agence</span><strong>{{ number_format($situation['commission'], 0, ',', ' ') }} FCFA</strong></div>
<div class="row strong"><span>Net propriétaire</span><strong>{{ number_format($situation['net'], 0, ',', ' ') }} FCFA</strong></div>
<div class="row"><span>Reversements effectués</span><strong>{{ number_format($situation['deja_reverse'], 0, ',', ' ') }} FCFA</strong></div>

<div class="total">
    Solde à reverser : {{ number_format($situation['reste_a_reverser'], 0, ',', ' ') }} FCFA
</div>

<div class="section-title">Historique des reversements effectués</div>
<table>
    <thead>
        <tr><th>Référence</th><th>Bien</th><th>Contrat</th><th>Montant</th><th>Date</th></tr>
    </thead>
    <tbody>
        @forelse($reversementsEffectues as $r)
            <tr>
                <td>{{ $r->reference }}</td>
                <td>{{ $r->transaction->bien->nom ?? '—' }}</td>
                <td>{{ $r->transaction_id ? '#' . $r->transaction_id : '—' }}</td>
                <td>{{ number_format($r->montant, 0, ',', ' ') }} FCFA</td>
                <td>{{ $r->date_execution ? \Carbon\Carbon::parse($r->date_execution)->format('d/m/Y') : '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" style="text-align:center;color:#9ca3af">Aucun reversement effectué pour le moment</td></tr>
        @endforelse
    </tbody>
</table>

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
