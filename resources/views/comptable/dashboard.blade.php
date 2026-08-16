@extends('layouts.dashboard')
@section('title', 'Dashboard Comptable')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Tableau de bord Finance
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </p>
        </div>
    </div>

    {{-- ════════════ Situation actuelle (jamais filtrée par période) ════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Paiements en attente',    $statsEtat['paiements_attente'],                              'bi-hourglass-split',  '#e08c1a','#fef3dc', route('comptable.paiements.index', ['statut'=>'en_attente'])],
            ['Reversements en attente', $statsEtat['reversements_attente'],                            'bi-arrow-left-right', '#6c5ce7','#f0effe', route('comptable.reversements.index', ['statut'=>'en_attente'])],
            ['Reste à reverser',        number_format($statsEtat['reste_a_reverser'],0,',',' ').' FCFA','bi-wallet2',           '#0d4f8f','#e8f2fd', route('comptable.reversements.index')],
            ['Dépenses ce mois',        number_format($statsEtat['depenses_mois'],0,',',' ').' FCFA',   'bi-receipt',          '#c0392b','#fdecea', route('comptable.depenses.index')],
        ] as [$label,$val,$icon,$color,$bg,$link])
            <div class="col-6 col-xl-3">
                <a href="{{ $link }}" class="text-decoration-none d-block">
                    <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                                <div style="font-size:{{ strlen((string)$val) > 10 ? '1.15rem' : '1.6rem' }};font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">
                                    {{ $val }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-center rounded-3"
                                 style="width:44px;height:44px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:1.2rem;color:{{ $color }}"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Sur la période sélectionnée (source : calculReversement()) ════════════ --}}
    <h6 class="fw-bold mb-2" style="font-size:.875rem;color:#1f2937">
        <i class="bi bi-graph-up me-2" style="color:#6c5ce7"></i>Activité financière sur la période
    </h6>
    @include('partials.periode-selector')

    <div class="row g-3 mb-4">
        @foreach([
            ['Total encaissé', 'tous paiements validés',        number_format($statsPeriode['paiements_encaisses'],0,',',' ').' FCFA', 'bi-cash-stack', '#17a876','#e0f7ef'],
            ['Encaissé reversable', 'loyers + acomptes validés', number_format($statsPeriode['encaisse_reversable'],0,',',' ').' FCFA', 'bi-cash-coin',  '#1a6fc4','#e8f2fd'],
            ['Commission agence', null,                          number_format($statsPeriode['commission_agence'],0,',',' ').' FCFA',   'bi-percent',    '#6c5ce7','#f0effe'],
            ['Net propriétaires', null,                          number_format($statsPeriode['net_proprietaires'],0,',',' ').' FCFA',   'bi-wallet2',    '#0d4f8f','#e8f2fd'],
            ['Reversements effectués', null,                     number_format($statsPeriode['reversements_effectues'],0,',',' ').' FCFA','bi-check-circle-fill','#17a876','#e0f7ef'],
        ] as [$label,$sous_label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl">
                <div class="p-3 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:36px;height:36px;background:{{ $bg }}">
                        <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                    </div>
                    <p class="mb-0" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                    @if($sous_label)
                        <p class="mb-1" style="font-size:.68rem;color:#c2c8d1">{{ $sous_label }}</p>
                    @else
                        <div class="mb-1"></div>
                    @endif
                    <div style="font-size:1.1rem;font-weight:800;color:{{ $color }};line-height:1.1;letter-spacing:-.02em">{{ $val }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Évolution sur la période (P3D, source : ReportingService) ════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['chartEncaisse',      'Encaissement reversable', '#1a6fc4', 'encaisse_reversable'],
            ['chartCommission',    'Commission agence',       '#6c5ce7', 'commission_agence'],
            ['chartNet',           'Net propriétaires',       '#0d4f8f', 'net_proprietaire'],
            ['chartReversements',  'Reversements effectués',  '#17a876', 'reversements_effectues'],
        ] as [$canvasId, $titre, $couleur, $cle])
            <div class="col-lg-6">
                <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $couleur }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-graph-up-arrow me-2" style="color:{{ $couleur }}"></i>{{ $titre }}
                    </h6>
                    <div style="position:relative;height:200px">
                        <canvas id="{{ $canvasId }}"></canvas>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        {{-- Paiements en attente --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#e08c1a'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-credit-card-fill me-2" style="color:#e08c1a"></i>Paiements en attente
                    </h6>
                    <a href="{{ route('comptable.paiements.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($paiementsAttente as $paiement)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.845rem;color:#1f2937">{{ $paiement->client->nom_complet ?? 'Client' }}</div>
                            <div class="text-truncate" style="font-size:.75rem;color:#9ca3af">{{ Str::limit($paiement->bien->nom ?? '-', 22) }}</div>
                        </div>
                        <div class="fw-bold flex-shrink-0" style="font-size:.845rem;color:#e08c1a;white-space:nowrap">{{ number_format($paiement->montant,0,',',' ') }} F</div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0" style="font-size:.875rem">Aucun paiement en attente</p>
                @endforelse
            </div>
        </div>

        {{-- Reversements en attente --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#6c5ce7'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-arrow-left-right me-2" style="color:#6c5ce7"></i>Reversements en attente
                    </h6>
                    <a href="{{ route('comptable.reversements.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($reversementsAttente as $reversement)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.845rem;color:#1f2937">{{ $reversement->proprietaire->nom_complet ?? 'Propriétaire' }}</div>
                            <div class="text-truncate" style="font-size:.75rem;color:#9ca3af">
                                {{ \Carbon\Carbon::parse($reversement->periode_debut)->format('d/m') }} — {{ \Carbon\Carbon::parse($reversement->periode_fin)->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="fw-bold flex-shrink-0" style="font-size:.845rem;color:#6c5ce7;white-space:nowrap">{{ number_format($reversement->montant,0,',',' ') }} F</div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0" style="font-size:.875rem">Aucun reversement en attente</p>
                @endforelse
            </div>
        </div>

        {{-- Dépenses récentes --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#c0392b'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-receipt me-2" style="color:#c0392b"></i>Dépenses récentes
                    </h6>
                    <a href="{{ route('comptable.depenses.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($depensesRecentes as $depense)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.845rem;color:#1f2937">{{ Str::limit($depense->libelle, 22) }}</div>
                            <div class="text-truncate" style="font-size:.75rem;color:#9ca3af">{{ $depense->categorie_label }}</div>
                        </div>
                        <div class="fw-bold flex-shrink-0" style="font-size:.845rem;color:#c0392b;white-space:nowrap">{{ number_format($depense->montant,0,',',' ') }} F</div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0" style="font-size:.875rem">Aucune dépense enregistrée</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const seriesLabels = {!! json_encode($series['labels']) !!};

        function ligneChart(canvasId, data, couleur) {
            const el = document.getElementById(canvasId);
            if (!el) return;
            new Chart(el, {
                type: 'line',
                data: {
                    labels: seriesLabels,
                    datasets: [{
                        data: data,
                        borderColor: couleur,
                        backgroundColor: couleur + '22',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 3,
                        pointBackgroundColor: couleur,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ctx.parsed.y.toLocaleString('fr-FR') + ' FCFA'
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { font: { size: 10 }, callback: (v) => v.toLocaleString('fr-FR') } },
                        x: { ticks: { font: { size: 10 } } }
                    }
                }
            });
        }

        ligneChart('chartEncaisse', {!! json_encode($series['encaisse_reversable']) !!}, '#1a6fc4');
        ligneChart('chartCommission', {!! json_encode($series['commission_agence']) !!}, '#6c5ce7');
        ligneChart('chartNet', {!! json_encode($series['net_proprietaire']) !!}, '#0d4f8f');
        ligneChart('chartReversements', {!! json_encode($series['reversements_effectues']) !!}, '#17a876');
    </script>
@endpush
