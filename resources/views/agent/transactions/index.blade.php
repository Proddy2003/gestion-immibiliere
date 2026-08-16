@extends('layouts.dashboard')
@section('title', 'Contrats')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Contrats
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $transactions->total() }} contrat{{ $transactions->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <button onclick="document.getElementById('modalCreate').style.display='flex'"
                class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)"
                @if($visitesEligibles->isEmpty()) disabled title="Aucune visite finalisée en attente de contrat" @endif>
            <i class="bi bi-plus-lg"></i>Nouveau contrat
        </button>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total contrats',  $stats['total'],                                        'bi-file-earmark-text-fill','#1a6fc4','#e8f2fd'],
            ['En cours',        $stats['en_cours'],                                     'bi-hourglass-split',       '#e08c1a','#fef3dc'],
            ['Finalisés',       $stats['finalisees'],                                   'bi-check-circle-fill',     '#17a876','#e0f7ef'],
            ['Montant total',   number_format($stats['montant_total'],0,',',' ').' FCFA','bi-cash-stack',            '#6c5ce7','#f0effe'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:{{ strlen((string)$val) > 8 ? '1.1rem' : '1.6rem' }};font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">{{ $val }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width:44px;height:44px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1.2rem;color:{{ $color }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($visitesEligibles->isNotEmpty())
        <div class="p-3 rounded-3 mb-3 d-flex align-items-center gap-2" style="background:#e0f7ef;border:1.5px solid #17a876">
            <i class="bi bi-info-circle-fill" style="color:#17a876"></i>
            <span style="font-size:.855rem;color:#166534">
                {{ $visitesEligibles->count() }} visite{{ $visitesEligibles->count() > 1 ? 's' : '' }} finalisée{{ $visitesEligibles->count() > 1 ? 's' : '' }} en attente de contrat.
            </span>
        </div>
    @endif

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('agent.transactions.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_cours"  {{ request('statut')==='en_cours'  ? 'selected':'' }}>En cours</option>
                    <option value="finalisee" {{ request('statut')==='finalisee' ? 'selected':'' }}>Finalisé</option>
                    <option value="annulee"   {{ request('statut')==='annulee'   ? 'selected':'' }}>Annulé</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les types</option>
                    <option value="location" {{ request('type')==='location' ? 'selected':'' }}>Location</option>
                    <option value="vente"    {{ request('type')==='vente'    ? 'selected':'' }}>Vente</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="bien_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les biens</option>
                    @foreach($biens as $bien)
                        <option value="{{ $bien->id }}" {{ (string) request('bien_id') === (string) $bien->id ? 'selected' : '' }}>
                            {{ $bien->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="client_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les clients</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ (string) request('client_id') === (string) $client->id ? 'selected' : '' }}>
                            {{ $client->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'transactions'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','type','bien_id','client_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('agent.transactions.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th>Statut</th>
                    <th style="width:170px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ $transaction->client->nom_complet ?? '-' }}</div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $transaction->client->email ?? '' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ Str::limit($transaction->bien->nom ?? '-', 25) }}</div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $transaction->bien->ville ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill" style="background:{{ $transaction->type==='vente' ? '#e0f7ef':'#e8f2fd' }};color:{{ $transaction->type==='vente' ? '#17a876':'#1a6fc4' }};font-size:.68rem;font-weight:600">
                                {{ $transaction->type === 'vente' ? 'Vente' : 'Location' }}
                            </span>
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">{{ $transaction->montant_formate }}</td>
                        <td>
                            @php
                                $sConfig = ['en_cours'=>['#fef3dc','#e08c1a','En cours'],'finalisee'=>['#e0f7ef','#17a876','Finalisé'],'annulee'=>['#fdecea','#ef4444','Annulé']];
                                [$sbg,$sc,$sl] = $sConfig[$transaction->statut] ?? ['#f3f4f6','#6b7280',$transaction->statut];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $sbg }};color:{{ $sc }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">{{ $sl }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('agent.transactions.contrat', $transaction) }}" target="_blank"
                                   class="btn btn-sm rounded-2 px-2 py-1" style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem" title="Voir le contrat">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                @if($transaction->statut === 'en_cours')
                                    <form action="{{ route('agent.transactions.finaliser', $transaction) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1" style="background:#e0f7ef;color:#17a876;border:none;font-size:.75rem" title="Finaliser">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm rounded-2 px-2 py-1" style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem" title="Annuler"
                                            onclick="ouvrirAnnulation('{{ route('agent.transactions.annuler', $transaction) }}', '{{ $transaction->client->nom_complet ?? '-' }} — {{ $transaction->bien->nom ?? '-' }}')">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-file-earmark-text" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun contrat trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($transactions->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $transactions->links() }}
        </div>
    @endif

    {{-- Modal Nouveau Contrat --}}
    <div id="modalCreate" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Nouveau contrat</h5>
                <button onclick="document.getElementById('modalCreate').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <form action="{{ route('agent.transactions.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Visite finalisée <span class="text-danger">*</span></label>
                    <select name="visite_id" class="form-select" required>
                        <option value="">— Sélectionner une visite —</option>
                        @foreach($visitesEligibles as $visite)
                            <option value="{{ $visite->id }}">
                                {{ $visite->client->nom_complet ?? '-' }} — {{ $visite->bien->nom ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="location">Location</option>
                            <option value="vente">Vente</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" name="montant" id="montantContrat" class="form-control" placeholder="350000" min="0" required
                               oninput="recalculerCommission()">
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="form-label">Taux de commission <i class="bi bi-lock-fill" style="font-size:.7rem;color:#9ca3af"></i></label>
                        <input type="text" class="form-control" value="{{ rtrim(rtrim(number_format($tauxCommission, 2, ',', ' '), '0'), ',') }} %" disabled>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Commission (calculée) <i class="bi bi-lock-fill" style="font-size:.7rem;color:#9ca3af"></i></label>
                        <input type="text" id="commissionApercu" class="form-control fw-bold" style="color:#1a6fc4" value="0 FCFA" disabled>
                    </div>
                </div>
                <p class="text-muted mb-4" style="font-size:.78rem">
                    <i class="bi bi-info-circle me-1"></i>La commission est calculée automatiquement par le système ({{ rtrim(rtrim(number_format($tauxCommission, 2, ',', ' '), '0'), ',') }} % du montant) et ne peut pas être modifiée depuis ce formulaire.
                </p>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn flex-fill rounded-3 fw-bold"
                            style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none">
                        <i class="bi bi-check-lg me-2"></i>Créer le contrat
                    </button>
                    <button type="button" onclick="document.getElementById('modalCreate').style.display='none'"
                            class="btn rounded-3 fw-semibold" style="background:#f3f4f6;color:#6b7280;border:none;padding:.5rem 1.25rem">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Annulation --}}
    <div id="modalAnnuler" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:440px;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Annulation du contrat</h5>
                <button type="button" onclick="document.getElementById('modalAnnuler').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <p class="text-muted mb-3" style="font-size:.85rem" id="annulerContratLabel"></p>
            <form id="annulerForm" action="" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Motif <span class="text-danger">*</span></label>
                    <textarea name="motif_annulation" class="form-control" rows="3" required
                              placeholder="Ex : Le client a renoncé à la location."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" onclick="document.getElementById('modalAnnuler').style.display='none'"
                            class="btn rounded-3 fw-semibold" style="background:#f3f4f6;color:#6b7280;border:none;padding:.5rem 1.25rem">
                        Annuler
                    </button>
                    <button type="submit" class="btn flex-fill rounded-3 fw-bold"
                            style="background:#ef4444;color:#fff;border:none">
                        Confirmer l'annulation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function ouvrirAnnulation(action, label) {
            document.getElementById('annulerForm').action = action;
            document.getElementById('annulerContratLabel').textContent = label;
            document.getElementById('modalAnnuler').style.display = 'flex';
        }

        // Aperçu uniquement : le montant définitif de la commission est recalculé côté serveur.
        var tauxCommission = {{ (float) $tauxCommission }};

        function recalculerCommission() {
            var montant = parseFloat(document.getElementById('montantContrat').value) || 0;
            var commission = Math.round(montant * tauxCommission / 100);
            document.getElementById('commissionApercu').value =
                commission.toLocaleString('fr-FR').replace(/,/g, ' ') + ' FCFA';
        }
    </script>
@endsection
