<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1a1a1a; margin: 40px; line-height: 1.7; }
        .header { text-align: center; border-bottom: 2px solid #185FA5; padding-bottom: 16px; margin-bottom: 24px; }
        .logo { font-size: 22px; font-weight: bold; color: #185FA5; }
        .logo span { color: #1D9E75; }
        .doc-title { font-size: 16px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; color: #185FA5; margin-top: 8px; }
        .doc-subtitle { font-size: 11px; color: #888; }
        h3 { font-size: 12px; font-weight: bold; text-transform: uppercase; color: #185FA5; border-bottom: 1px solid #e0e0e0; padding-bottom: 5px; margin: 20px 0 10px; letter-spacing: .5px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.info td { padding: 4px 8px; font-size: 11px; }
        table.info td:first-child { color: #555; width: 42%; }
        .article { margin-bottom: 12px; }
        .article-title { font-weight: bold; font-size: 11px; color: #185FA5; }
        .amount-box { background: #E6F1FB; border: 1px solid #185FA5; padding: 12px 16px; border-radius: 4px; margin: 16px 0; }
        .amount-box .val { font-size: 16px; font-weight: bold; color: #185FA5; }
        .sign-section { margin-top: 50px; page-break-inside: avoid; }
        .sign-row { width:100%; border-collapse:collapse; }
        .sign-row td { width:50%; text-align:center; padding-top:30px; border-top:1px solid #ccc; font-size:10px; color:#666; }
        .footer { margin-top: 30px; border-top: 1px solid #e0e0e0; padding-top: 12px; font-size: 9px; color: #aaa; text-align: center; }
    </style>
</head>
<body>

<div class="header">
    <div class="logo">Jappo<span>Immo</span></div>
    <div class="doc-title">
        {{ $transaction->type === 'location' ? 'Contrat de Bail' : 'Acte de Vente' }}
    </div>
    <div class="doc-subtitle">
        Réf. CONTRAT-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }} · {{ $transaction->date_transaction->format('d/m/Y') }}
    </div>
</div>

<p>Entre les soussignés :</p>

<h3>Article 1 — Les parties</h3>
<table class="info">
    <tr><td>Le Propriétaire</td><td><strong>{{ $transaction->bien->proprietaire->nom_complet }}</strong> — {{ $transaction->bien->proprietaire->email }}</td></tr>
    <tr><td>{{ $transaction->type === 'location' ? 'Le Locataire' : "L'Acquéreur" }}</td><td><strong>{{ $transaction->client->nom_complet }}</strong> — {{ $transaction->client->email }}</td></tr>
    <tr><td>L'Agent immobilier</td><td>{{ $transaction->agent?->nom_complet ?? '—' }} — JappoImmo</td></tr>
</table>

<h3>Article 2 — Bien immobilier concerné</h3>
<table class="info">
    <tr><td>Référence</td><td>{{ $transaction->bien->reference }}</td></tr>
    <tr><td>Désignation</td><td>{{ $transaction->bien->nom }}</td></tr>
    <tr><td>Type</td><td>{{ $transaction->bien->type_label }}</td></tr>
    <tr><td>Localisation</td><td>{{ $transaction->bien->ville }}@if($transaction->bien->quartier), {{ $transaction->bien->quartier }}@endif</td></tr>
    @if($transaction->bien->surface)<tr><td>Surface</td><td>{{ $transaction->bien->surface }} m²</td></tr>@endif
    @if($transaction->bien->chambres)<tr><td>Nombre de chambres</td><td>{{ $transaction->bien->chambres }}</td></tr>@endif
</table>

<h3>Article 3 — Conditions financières</h3>
<div class="amount-box">
    <div style="font-size:11px;color:#555">{{ $transaction->type === 'location' ? 'Loyer mensuel' : 'Prix de vente' }}</div>
    <div class="val">{{ $transaction->montant_formate }}</div>
    @if($transaction->type === 'location')
        <div style="font-size:10px;color:#888;margin-top:4px">Payable le 1er de chaque mois</div>
    @endif
</div>
<table class="info">
    <tr><td>Commission agent</td><td>{{ $transaction->commission_formate }}</td></tr>
    <tr><td>Date de transaction</td><td>{{ $transaction->date_transaction->format('d/m/Y') }}</td></tr>
</table>

@if($transaction->type === 'location')
    <h3>Article 4 — Durée du bail</h3>
    <div class="article">
        <p>Le présent contrat est conclu pour une durée d'un (1) an à compter de la date de signature, renouvelable par tacite reconduction, sauf préavis de l'une des parties dans un délai d'un (1) mois avant l'échéance.</p>
    </div>

    <h3>Article 5 — Obligations du locataire</h3>
    <div class="article">
        <p>Le locataire s'engage à : payer le loyer à la date convenue, entretenir le bien en bon état, ne pas sous-louer sans accord écrit du propriétaire, respecter le règlement de copropriété le cas échéant.</p>
    </div>
@else
    <h3>Article 4 — Transfert de propriété</h3>
    <div class="article">
        <p>La propriété du bien est transférée à l'acquéreur à compter de la date de signature du présent acte et du paiement intégral du prix convenu. Le vendeur garantit l'acquéreur contre tout trouble ou éviction.</p>
    </div>
@endif

<h3>Article {{ $transaction->type === 'location' ? '6' : '5' }} — Droit applicable</h3>
<div class="article">
    <p>Le présent contrat est soumis au droit sénégalais. Tout litige sera soumis à la compétence des juridictions sénégalaises compétentes.</p>
</div>

<p>Fait à {{ $transaction->bien->ville }}, le {{ $transaction->date_transaction->format('d/m/Y') }}, en deux (2) exemplaires originaux.</p>

<table class="sign-row" style="margin-top:40px">
    <tr>
        <td>Signature du Propriétaire<br><br>{{ $transaction->bien->proprietaire->nom_complet }}</td>
        <td>Signature {{ $transaction->type === 'location' ? 'du Locataire' : "de l'Acquéreur" }}<br><br>{{ $transaction->client->nom_complet }}</td>
    </tr>
</table>
<table class="sign-row" style="margin-top:30px">
    <tr>
        <td colspan="2" style="text-align:center;border-top:1px solid #ccc;padding-top:20px;font-size:10px;color:#666">
            Cachet et signature de l'agent JappoImmo<br><br>{{ $transaction->agent?->nom_complet ?? '—' }}
        </td>
    </tr>
</table>

<div class="footer">
    JappoImmo · Institut Supérieur d'Informatique · Contrat généré automatiquement le {{ now()->format('d/m/Y à H:i') }}
</div>

</body>
</html>
