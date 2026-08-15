<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; margin: 40px; }
        .header { text-align: center; border-bottom: 2px solid #185FA5; padding-bottom: 14px; margin-bottom: 22px; }
        .logo { font-size: 24px; font-weight: bold; color: #185FA5; }
        .logo span { color: #1D9E75; }
        .doc-title { font-size: 16px; font-weight: bold; color: #185FA5; margin-top: 8px; text-transform: uppercase; letter-spacing: 1px; }
        .ref { font-size: 10px; color: #888; margin-top: 4px; }
        .section { margin-bottom: 16px; }
        .section-title { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #185FA5; letter-spacing: .5px; border-bottom: 1px solid #e0e0e0; padding-bottom: 4px; margin-bottom: 10px; }
        table.info { width: 100%; border-collapse: collapse; }
        table.info td { padding: 5px 8px; font-size: 11px; }
        table.info td:first-child { color: #666; width: 40%; }
        table.info td:last-child { font-weight: 500; }
        .amount-box { background: #E6F1FB; border-left: 4px solid #185FA5; padding: 12px 16px; border-radius: 4px; margin: 16px 0; }
        .amount-box .label { font-size: 11px; color: #555; }
        .amount-box .value { font-size: 18px; font-weight: bold; color: #185FA5; }
        .footer { margin-top: 40px; border-top: 1px solid #e0e0e0; padding-top: 14px; font-size: 10px; color: #aaa; text-align: center; }
        .sign-row { display: flex; justify-content: space-between; margin-top: 40px; }
        .sign-box { width: 45%; border-top: 1px solid #ccc; padding-top: 8px; font-size: 10px; color: #666; text-align: center; }
        .stamp { border: 2px solid #185FA5; color: #185FA5; padding: 6px 12px; display: inline-block; font-size: 10px; font-weight: bold; text-transform: uppercase; margin-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <div class="logo">ISI<span>IMMO</span></div>
    <div style="font-size:10px;color:#888;margin-top:2px">Institut Supérieur d'Informatique — Gestion Immobilière</div>
    <div class="doc-title">Bon de Visite</div>
    <div class="ref">Réf. BV-{{ str_pad($visite->id, 5, '0', STR_PAD_LEFT) }} · Émis le {{ now()->format('d/m/Y') }}</div>
</div>

<div class="section">
    <div class="section-title">Informations du client</div>
    <table class="info">
        <tr><td>Nom complet</td><td>{{ $visite->client->nom_complet }}</td></tr>
        <tr><td>Email</td><td>{{ $visite->client->email }}</td></tr>
        <tr><td>Téléphone</td><td>{{ $visite->client->telephone ?? '—' }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Bien visité</div>
    <table class="info">
        <tr><td>Référence</td><td>{{ $visite->bien->reference }}</td></tr>
        <tr><td>Désignation</td><td>{{ $visite->bien->nom }}</td></tr>
        <tr><td>Type</td><td>{{ $visite->bien->type_label }}</td></tr>
        <tr><td>Localisation</td><td>{{ $visite->bien->ville }}@if($visite->bien->quartier), {{ $visite->bien->quartier }}@endif</td></tr>
        <tr><td>Prix</td><td>{{ $visite->bien->prix_label }}</td></tr>
        <tr><td>Opération</td><td>{{ ucfirst($visite->bien->operation) }}</td></tr>
    </table>
</div>

<div class="section">
    <div class="section-title">Détails de la visite</div>
    <table class="info">
        <tr><td>Date souhaitée</td><td>{{ $visite->date_souhaitee->format('d/m/Y à H:i') }}</td></tr>
        <tr><td>Date confirmée</td><td>{{ $visite->date_confirmee ? $visite->date_confirmee->format('d/m/Y à H:i') : '—' }}</td></tr>
        <tr><td>Agent responsable</td><td>{{ $visite->agent?->nom_complet ?? '—' }}</td></tr>
        <tr><td>Statut</td><td>{{ $visite->statut_label }}</td></tr>
    </table>
</div>

<table style="width:100%;margin-top:40px">
    <tr>
        <td style="width:50%;text-align:center;padding-top:30px;border-top:1px solid #ccc;font-size:10px;color:#666">
            Signature du client<br><br>{{ $visite->client->nom_complet }}
        </td>
        <td style="width:50%;text-align:center;padding-top:30px;border-top:1px solid #ccc;font-size:10px;color:#666">
            Cachet et signature de l'agent<br><br>{{ $visite->agent?->nom_complet ?? '—' }}
        </td>
    </tr>
</table>

<div class="footer">
    JappoImmo · Ce document est généré automatiquement et a valeur de preuve · {{ now()->format('d/m/Y H:i') }}
</div>

</body>
</html>
