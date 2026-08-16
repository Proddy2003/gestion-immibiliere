@extends('layouts.dashboard')
@section('title', 'Reversements propriétaires')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Reversements propriétaires
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $reversements->total() }} reversement{{ $reversements->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <button onclick="document.getElementById('modalCreate').style.display='flex'"
                class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Nouveau reversement
        </button>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['En attente',        $stats['en_attente'],                                    'bi-hourglass-split', '#e08c1a','#fef3dc'],
            ['Montant dû',        number_format($stats['total_du'],0,',',' ').' FCFA',      'bi-cash-coin',       '#c0392b','#fdecea'],
            ['Total versé',       number_format($stats['total_verse'],0,',',' ').' FCFA',   'bi-check-circle-fill','#17a876','#e0f7ef'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-4">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:1.4rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">{{ $val }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width:44px;height:44px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1.2rem;color:{{ $color }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('comptable.reversements.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="effectue"   {{ request('statut')==='effectue'   ? 'selected':'' }}>Effectué</option>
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
                    @foreach($contratsFiltre as $contrat)
                        <option value="{{ $contrat->id }}" {{ (string) request('transaction_id') === (string) $contrat->id ? 'selected' : '' }}>
                            #{{ $contrat->id }} — {{ $contrat->type === 'vente' ? 'Vente' : 'Location' }} — {{ $contrat->bien->nom ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'reversements'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','proprietaire_id','transaction_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('comptable.reversements.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th>Propriétaire</th>
                    <th>Contrat</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th style="width:160px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($reversements as $reversement)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                {{ $reversement->proprietaire->nom_complet ?? 'Propriétaire inconnu' }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $reversement->proprietaire->email ?? '' }}</div>
                        </td>
                        <td style="font-size:.845rem;color:#374151">
                            @if($reversement->transaction)
                                Contrat #{{ $reversement->transaction_id }}
                                <div style="font-size:.72rem;color:#9ca3af">{{ $reversement->transaction->bien->nom ?? '' }}</div>
                            @elseif($reversement->periode_debut && $reversement->periode_fin)
                                {{ \Carbon\Carbon::parse($reversement->periode_debut)->format('d/m/Y') }}
                                —
                                {{ \Carbon\Carbon::parse($reversement->periode_fin)->format('d/m/Y') }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">
                            {{ number_format($reversement->montant, 0, ',', ' ') }} FCFA
                        </td>
                        <td>
                            @if($reversement->statut === 'effectue')
                                <span class="badge rounded-pill" style="background:#e0f7ef;color:#17a876;font-size:.72rem;font-weight:600;padding:.3rem .75rem">Effectué</span>
                                <div style="font-size:.7rem;color:#9ca3af;margin-top:.2rem">
                                    le {{ optional($reversement->date_execution)->format('d/m/Y') }}
                                    @if($reversement->effectuePar)
                                        par {{ $reversement->effectuePar->prenom }}
                                    @endif
                                </div>
                            @else
                                <span class="badge rounded-pill" style="background:#fef3dc;color:#e08c1a;font-size:.72rem;font-weight:600;padding:.3rem .75rem">En attente</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if($reversement->statut === 'en_attente')
                                    <form action="{{ route('comptable.reversements.marquer-effectue', $reversement) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr d\'avoir effectué le reversement de {{ number_format($reversement->montant, 0, ',', ' ') }} FCFA au propriétaire {{ $reversement->proprietaire->nom_complet ?? '' }} ?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#e0f7ef;color:#17a876;border:none;font-size:.75rem">
                                            <i class="bi bi-check-lg me-1"></i>Effectuer
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted" style="font-size:.72rem">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-arrow-left-right" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun reversement trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($reversements->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $reversements->links() }}
        </div>
    @endif

    {{-- Modal Nouveau Reversement --}}
    <div id="modalCreate" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Nouveau reversement</h5>
                <button onclick="document.getElementById('modalCreate').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <form action="{{ route('comptable.reversements.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Contrat <span class="text-danger">*</span></label>
                    <select name="transaction_id" id="contratSelect" class="form-select" required onchange="remplirRecapReversement()">
                        <option value="">— Sélectionner un contrat —</option>
                        @forelse($contratsEligibles as $contrat)
                            <option value="{{ $contrat->id }}"
                                    data-proprietaire="{{ $contrat->bien->proprietaire->nom_complet ?? '-' }}"
                                    data-bien="{{ $contrat->bien->nom ?? '-' }}"
                                    data-montant="{{ number_format($contrat->montant, 0, ',', ' ') }} FCFA"
                                    data-taux="{{ rtrim(rtrim(number_format($contrat->taux_commission, 2, ',', ' '), '0'), ',') }} %"
                                    data-encaisse="{{ number_format($contrat->calcul['total_encaisse'], 0, ',', ' ') }} FCFA"
                                    data-commission="{{ number_format($contrat->calcul['commission'], 0, ',', ' ') }} FCFA"
                                    data-engage="{{ number_format($contrat->calcul['deja_reverse'], 0, ',', ' ') }} FCFA"
                                    data-disponible="{{ (int) $contrat->calcul['disponible'] }}"
                                    data-disponible-fmt="{{ number_format($contrat->calcul['disponible'], 0, ',', ' ') }} FCFA">
                                #{{ $contrat->id }} — {{ $contrat->type === 'vente' ? 'Vente' : 'Location' }} — {{ $contrat->bien->nom ?? '-' }}
                            </option>
                        @empty
                            <option value="" disabled>Aucun contrat avec un montant disponible à reverser</option>
                        @endforelse
                    </select>
                </div>

                <div id="recapReversement" style="display:none">
                    <div class="p-3 rounded-3 mb-3" style="background:#f9fafb;font-size:.82rem">
                        @foreach([
                            ['Propriétaire', 'recapProprietaire'],
                            ['Bien', 'recapBien'],
                            ['Montant du contrat', 'recapMontant'],
                            ['Taux de commission', 'recapTaux'],
                            ['Total encaissé', 'recapEncaisse'],
                            ['Commission sur encaissé', 'recapCommission'],
                            ['Déjà engagé', 'recapEngage'],
                        ] as [$label, $id])
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">{{ $label }}</span>
                                <strong id="{{ $id }}" style="color:#1f2937"></strong>
                            </div>
                        @endforeach
                        <hr class="my-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold" style="color:#1f2937">Montant disponible</span>
                            <strong id="recapDisponible" style="color:#17a876;font-size:1rem"></strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Montant à reverser (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" name="montant" id="montantReversement" class="form-control" min="1" required>
                        <div class="form-text" id="montantHint" style="font-size:.75rem"></div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn flex-fill rounded-3 fw-bold"
                            style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none">
                        <i class="bi bi-check-lg me-2"></i>Créer le reversement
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

    <script>
        function remplirRecapReversement() {
            var select = document.getElementById('contratSelect');
            var option = select.options[select.selectedIndex];
            var recap = document.getElementById('recapReversement');
            var montantInput = document.getElementById('montantReversement');

            if (!option.value) {
                recap.style.display = 'none';
                return;
            }

            document.getElementById('recapProprietaire').textContent = option.dataset.proprietaire;
            document.getElementById('recapBien').textContent = option.dataset.bien;
            document.getElementById('recapMontant').textContent = option.dataset.montant;
            document.getElementById('recapTaux').textContent = option.dataset.taux;
            document.getElementById('recapEncaisse').textContent = option.dataset.encaisse;
            document.getElementById('recapCommission').textContent = option.dataset.commission;
            document.getElementById('recapEngage').textContent = option.dataset.engage;
            document.getElementById('recapDisponible').textContent = option.dataset.disponibleFmt;

            var disponible = parseInt(option.dataset.disponible, 10);
            montantInput.max = disponible;
            montantInput.value = disponible;
            document.getElementById('montantHint').textContent =
                'Maximum disponible : ' + option.dataset.disponibleFmt + '. Le serveur vérifie ce plafond à l\'enregistrement.';

            recap.style.display = 'block';
        }
    </script>
@endsection
