<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; margin: 40px; }
        .header { display:flex; justify-content:space-between; align-items:flex-start; border-bottom: 2px solid #1D9E75; padding-bottom: 14px; margin-bottom: 22px; }
        .logo { font-size: 22px; font-weight: bold; color: #185FA5; }
        .logo span { color: #1D9E75; }
        .doc-info { text-align:right; }
        .doc-title { font-size: 15px; font-weight: bold; color: #1D9E75; text-transform: uppercase; letter-spacing: 1px; }
        .ref { font-size: 10px; color: #888; margin-top: 4px; }
        .section { margin-bottom: 16px; }
        .section-title { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #1D9E75; border-bottom: 1px solid #e0e0e0; padding-bottom: 4px; margin-bottom: 10px; }
        table.info { width: 100%; border-collapse: collapse; }
        table.info td { padding: 5px 8px; font-size: 11px; }
        table.info td:first-child { color: #666; width: 45%; }
        table.info td:last-child { font-weight: 500; }
        .amount-box { background: #E1F5EE; border-left: 4px solid #1D9E75; padding: 14px 18px; border-radius: 4px; margin: 20px 0; text-align:center; }
        .amount-box .label { font-size: 11px; color: #555; margin-bottom: 4px; }
        .amount-box .value { font-size: 22px; font-weight: bold; color: #1D9E75; }
        .amount-box .mode { font-size: 10px; color: #888; margin-top: 4px; }
        .footer { margin-top: 40px; border-top: 1px solid #e0e0e0; padding-top: 14px; font-size: 10px; color: #aaa; text-align: center; }
        .valide-stamp { border: 2px solid #1D9E75; color: #1D9E75; padding: 6px 18px; display: inline-block; font-size: 11px; font-weight: bold; text-transform: uppercase; margin-top: 20px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="header">
    <div>
        <div class="logo">ISI<span>IMMO</span></div>
        <div style="font-size:10px;color:#888;margin-top:2px">Institut Supérieur d'Informatique</div>
    </div>
    <div class="doc-info">
        <div class="doc-title">Quittance de Paiement</div>
        <div class="ref">N° {{ $paiement->reference }}</div>
        <div class="ref">{{ $paiement->date_paiement->format('d/m/Y') }}</div>
    </div>
</div>

<div class="section">
    <div class="section-title">Payeur</div>
    <table class="info">
        <tr><td>Nom complet</td><td>{{ $paiement->client->nom_complet }}</td></tr>
        <tr><td>Email</td><td>{{ $paiement->client->email }}</td></tr>
        <tr><td>Téléphone</td><td>{{ $paiement->client->telephone ?? '—' }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Détails du paiement</div>
    <table class="info">
        <tr><td>Bien concerné</td><td>{{ $paiement->bien->nom }} ({{ $paiement->bien->reference }})</td></tr>
        <tr><td>Type de frais</td><td>{{ $paiement->type_frais_label }}</td></tr>
        <tr><td>Date de paiement</td><td>{{ $paiement->date_paiement->format('d/m/Y') }}</td></tr>
        <tr><td>Agent encaisseur</td><td>{{ $paiement->agent?->nom_complet ?? '—' }}</td></tr>
        @if($paiement->notes)
            <tr><td>Notes</td><td>{{ $paiement->notes }}</td></tr>
        @endif
    </table>
</div>

<div class="amount-box">
    <div class="label">MONTANT REÇU</div>
    <div class="value">{{ $paiement->montant_formate }}</div>
    <div class="mode">Paiement par : {{ ucfirst(str_replace('_', ' ', $paiement->mode_paiement)) }}</div>
</div>

@if($paiement->statut === 'valide')
    <div style="text-align:center">
        <div class="valide-stamp">✔ Paiement validé</div>
    </div>
@endif

<table style="width:100%;margin-top:50px">
    <tr>
        <td style="width:50%;text-align:center;padding-top:30px;border-top:1px solid #ccc;font-size:10px;color:#666">
            Signature du client<br><br>{{ $paiement->client->nom_complet }}
        </td>
        <td style="width:50%;text-align:center;padding-top:30px;border-top:1px solid #ccc;font-size:10px;color:#666">
            Cachet et signature de l'agent<br><br>{{ $paiement->agent?->nom_complet ?? '—' }}
        </td>
    </tr>
</table>

<div class="footer">
    JappoImmo · Quittance générée automatiquement · Ce document tient lieu de reçu officiel · {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>
