@extends('layouts.dashboard')
@section('title', 'Gestion des paiements')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Gestion des paiements
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $paiements->total() }} paiement{{ $paiements->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <button onclick="document.getElementById('modalCreate').style.display='flex'"
                class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Nouveau paiement
        </button>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total perçu',       number_format($stats['total_valide'],0,',',' ').' FCFA', 'bi-cash-stack',       '#17a876','#e0f7ef'],
            ['En attente',        $stats['en_attente'],                                    'bi-hourglass-split',  '#e08c1a','#fef3dc'],
            ['Validés',           $stats['valide'],                                        'bi-check-circle-fill','#1a6fc4','#e8f2fd'],
            ['Paiements ce mois', $stats['ce_mois'],                                       'bi-calendar-month',   '#6c5ce7','#f0effe'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:{{ strlen((string)$val) > 8 ? '1.1rem' : '1.75rem' }};font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">
                                {{ $val }}
                            </div>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-3"
                             style="width:44px;height:44px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1.2rem;color:{{ $color }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('comptable.paiements.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px"
                        onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="valide"     {{ request('statut') === 'valide'     ? 'selected' : '' }}>Validé</option>
                    <option value="annule"     {{ request('statut') === 'annule'     ? 'selected' : '' }}>Annulé</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px"
                        onchange="this.form.submit()">
                    <option value="">Tous les types</option>
                    <option value="loyer"         {{ request('type') === 'loyer'         ? 'selected' : '' }}>Loyer</option>
                    <option value="commission"    {{ request('type') === 'commission'    ? 'selected' : '' }}>Commission</option>
                    <option value="frais_visite"  {{ request('type') === 'frais_visite'  ? 'selected' : '' }}>Frais de visite</option>
                    <option value="frais_dossier" {{ request('type') === 'frais_dossier' ? 'selected' : '' }}>Frais de dossier</option>
                    <option value="acompte"       {{ request('type') === 'acompte'       ? 'selected' : '' }}>Acompte</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="proprietaire_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les propriétaires</option>
                    @foreach($proprietaires as $proprietaire)
                        <option value="{{ $proprietaire->id }}" {{ (string) request('proprietaire_id') === (string) $proprietaire->id ? 'selected' : '' }}>
                            {{ $proprietaire->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="transaction_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les contrats</option>
                    @foreach($contratsEligibles as $contrat)
                        <option value="{{ $contrat->id }}" {{ (string) request('transaction_id') === (string) $contrat->id ? 'selected' : '' }}>
                            #{{ $contrat->id }} — {{ $contrat->bien->nom ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'paiements'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','type','proprietaire_id','transaction_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('comptable.paiements.index') }}" class="btn rounded-3 fw-semibold w-100"
                       style="background:#f3f4f6;color:#6b7280;border:none;height:38px;font-size:.855rem">
                        <i class="bi bi-x-lg me-1"></i>Réinitialiser
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Bien</th>
                    <th>Type</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th style="width:120px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($paiements as $paiement)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                {{ $paiement->client->nom_complet ?? 'Client inconnu' }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">
                                {{ $paiement->client->email ?? '' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                {{ Str::limit($paiement->bien->nom ?? '-', 25) }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">
                                {{ $paiement->bien->ville ?? '' }}
                            </div>
                        </td>
                        <td>
                            @php
                                $types = ['loyer'=>['#e8f2fd','#1a6fc4'],'commission'=>['#f0effe','#6c5ce7'],'frais_visite'=>['#e0f7ef','#17a876'],'frais_dossier'=>['#fef3dc','#e08c1a'],'acompte'=>['#fdecea','#c0392b']];
                                [$tbg,$tc] = $types[$paiement->type_frais] ?? ['#f3f4f6','#6b7280'];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $tbg }};color:{{ $tc }};font-size:.68rem;font-weight:600">
                            {{ $paiement->type_frais_label }}
                        </span>
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">
                            {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA
                        </td>
                        <td style="font-size:.845rem;color:#374151">
                            {{ \Carbon\Carbon::parse($paiement->created_at)->format('d/m/Y') }}
                        </td>
                        <td>
                            @php
                                $sConfig = ['en_attente'=>['#fef3dc','#e08c1a','En attente'],'valide'=>['#e0f7ef','#17a876','Validé'],'annule'=>['#fdecea','#ef4444','Annulé']];
                                [$sbg,$sc,$sl] = $sConfig[$paiement->statut] ?? ['#f3f4f6','#6b7280',$paiement->statut];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $sbg }};color:{{ $sc }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">
                            {{ $sl }}
                        </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if($paiement->statut === 'en_attente')
                                    <form action="{{ route('comptable.paiements.valider', $paiement) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#e0f7ef;color:#17a876;border:none;font-size:.75rem">
                                            <i class="bi bi-check-lg me-1"></i>Valider
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                            style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem" title="Annuler"
                                            onclick="ouvrirAnnulationPaiement('{{ route('comptable.paiements.destroy', $paiement) }}', '{{ $paiement->reference }}')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                                <a href="{{ route('comptable.paiements.quittance', $paiement) }}"
                                   class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                   style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem"
                                   title="Télécharger quittance">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-credit-card" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun paiement trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($paiements->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $paiements->appends(request()->query())->links() }}
        </div>
    @endif

    {{-- Modal Nouveau Paiement --}}
    <div id="modalCreate" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Nouveau paiement</h5>
                <button onclick="document.getElementById('modalCreate').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <form action="{{ route('comptable.paiements.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Type de paiement <span class="text-danger">*</span></label>
                    <select name="type" id="paiementType" class="form-select" required onchange="basculerRattachement()">
                        <option value="">— Sélectionner —</option>
                        <option value="frais_visite">Frais de visite</option>
                        <option value="frais_dossier">Frais de dossier</option>
                        <option value="acompte">Acompte</option>
                        <option value="loyer">Loyer</option>
                        <option value="commission">Commission</option>
                    </select>
                </div>

                {{-- Rattachement : Visite (frais_visite) --}}
                <div class="mb-3" id="blocVisite" style="display:none">
                    <label class="form-label">Visite <span class="text-danger">*</span></label>
                    <select name="visite_id" id="visiteSelect" class="form-select" onchange="remplirDepuisRattachement(this)">
                        <option value="">— Sélectionner une visite finalisée —</option>
                        @foreach($visitesEligibles as $visite)
                            <option value="{{ $visite->id }}"
                                    data-client="{{ $visite->client->nom_complet ?? '-' }}"
                                    data-bien="{{ $visite->bien->nom ?? '-' }}"
                                    data-proprietaire="—">
                                #{{ $visite->id }} — {{ $visite->client->nom_complet ?? '-' }} — {{ $visite->bien->nom ?? '-' }}
                                — {{ \Carbon\Carbon::parse($visite->date_confirmee ?? $visite->date_souhaitee)->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Rattachement : Contrat (frais_dossier, acompte, loyer, commission) --}}
                <div class="mb-3" id="blocContrat" style="display:none">
                    <label class="form-label">Contrat <span class="text-danger">*</span></label>
                    <select name="transaction_id" id="contratSelect" class="form-select" onchange="remplirDepuisRattachement(this)">
                        <option value="">— Sélectionner un contrat —</option>
                        @foreach($contratsEligibles as $contrat)
                            <option value="{{ $contrat->id }}"
                                    data-client="{{ $contrat->client->nom_complet ?? '-' }}"
                                    data-bien="{{ $contrat->bien->nom ?? '-' }}"
                                    data-proprietaire="{{ $contrat->bien->proprietaire->nom_complet ?? '-' }}">
                                #{{ $contrat->id }} — {{ $contrat->type === 'vente' ? 'Vente' : 'Location' }}
                                — {{ $contrat->bien->nom ?? '-' }} ({{ $contrat->statut === 'en_cours' ? 'en cours' : 'finalisé' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Récapitulatif auto-rempli --}}
                <div class="p-3 rounded-3 mb-3" id="recap" style="background:#f9fafb;font-size:.82rem;display:none">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Client</span><strong id="recapClient" style="color:#1f2937"></strong></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Bien</span><strong id="recapBien" style="color:#1f2937"></strong></div>
                    <div class="d-flex justify-content-between" id="recapProprietaireRow"><span class="text-muted">Propriétaire</span><strong id="recapProprietaire" style="color:#1f2937"></strong></div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" name="montant" class="form-control" placeholder="350000" min="0" required />
                    </div>
                    <div class="col-6">
                        <label class="form-label">Mode de paiement <span class="text-danger">*</span></label>
                        <select name="mode_paiement" class="form-select" required>
                            <option value="especes">Espèces</option>
                            <option value="virement">Virement</option>
                            <option value="wave">Wave</option>
                            <option value="orange_money">Orange Money</option>
                            <option value="cheque">Chèque</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Informations complémentaires..."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn flex-fill rounded-3 fw-bold"
                            style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none">
                        <i class="bi bi-check-lg me-2"></i>Enregistrer
                    </button>
                    <button type="button" onclick="document.getElementById('modalCreate').style.display='none'"
                            class="btn rounded-3 fw-semibold"
                            style="background:#f3f4f6;color:#6b7280;border:none;padding:.5rem 1.25rem">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Annulation paiement --}}
    <div id="modalAnnulerPaiement" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:440px;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Annuler le paiement</h5>
                <button type="button" onclick="document.getElementById('modalAnnulerPaiement').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <p class="text-muted mb-3" style="font-size:.85rem" id="annulerPaiementRef"></p>
            <form id="annulerPaiementForm" action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="mb-4">
                    <label class="form-label">Motif <span class="text-danger">*</span></label>
                    <textarea name="motif_annulation" class="form-control" rows="3" required
                              placeholder="Ex : Paiement enregistré par erreur."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" onclick="document.getElementById('modalAnnulerPaiement').style.display='none'"
                            class="btn rounded-3 fw-semibold" style="background:#f3f4f6;color:#6b7280;border:none;padding:.5rem 1.25rem">
                        Retour
                    </button>
                    <button type="submit" class="btn flex-fill rounded-3 fw-bold"
                            style="background:#ef4444;color:#fff;border:none">
                        Confirmer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function basculerRattachement() {
            var type = document.getElementById('paiementType').value;
            var visiteBloc = document.getElementById('blocVisite');
            var contratBloc = document.getElementById('blocContrat');
            var visiteSelect = document.getElementById('visiteSelect');
            var contratSelect = document.getElementById('contratSelect');

            document.getElementById('recap').style.display = 'none';

            if (type === 'frais_visite') {
                visiteBloc.style.display = 'block';
                contratBloc.style.display = 'none';
                visiteSelect.required = true;
                contratSelect.required = false;
                contratSelect.value = '';
            } else if (type) {
                visiteBloc.style.display = 'none';
                contratBloc.style.display = 'block';
                visiteSelect.required = false;
                contratSelect.required = true;
                visiteSelect.value = '';
            } else {
                visiteBloc.style.display = 'none';
                contratBloc.style.display = 'none';
                visiteSelect.required = false;
                contratSelect.required = false;
            }
        }

        function remplirDepuisRattachement(select) {
            var option = select.options[select.selectedIndex];
            var recap = document.getElementById('recap');

            if (!option.value) {
                recap.style.display = 'none';
                return;
            }

            document.getElementById('recapClient').textContent = option.dataset.client;
            document.getElementById('recapBien').textContent = option.dataset.bien;

            var proprietaireRow = document.getElementById('recapProprietaireRow');
            if (option.dataset.proprietaire && option.dataset.proprietaire !== '—') {
                document.getElementById('recapProprietaire').textContent = option.dataset.proprietaire;
                proprietaireRow.style.display = 'flex';
            } else {
                proprietaireRow.style.display = 'none';
            }

            recap.style.display = 'block';
        }

        function ouvrirAnnulationPaiement(action, reference) {
            document.getElementById('annulerPaiementForm').action = action;
            document.getElementById('annulerPaiementRef').textContent = reference;
            document.getElementById('modalAnnulerPaiement').style.display = 'flex';
        }
    </script>
@endsection
