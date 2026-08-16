@extends('layouts.dashboard')
@section('title', 'Espace Propriétaire')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Bonjour {{ auth()->user()->prenom }} 👋
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                Gérez vos biens immobiliers
            </p>
        </div>
        <a href="{{ route('proprietaire.biens.create') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
            <i class="bi bi-plus-lg"></i>Ajouter un bien
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Mes biens',         $stats['biens_total'],      'bi-buildings-fill',   '#1a6fc4','#e8f2fd'],
            ['Biens libres',      $stats['biens_libres'],     'bi-check-circle-fill','#17a876','#e0f7ef'],
            ['Biens occupés',     $stats['biens_occupes'],    'bi-person-fill',      '#6c5ce7','#f0effe'],
            ['Visites en attente',$stats['visites_attente'],  'bi-calendar-event',   '#e08c1a','#fef3dc'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.08)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
                                {{ $label }}
                            </p>
                            <div style="font-size:2rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.03em">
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

    {{-- ════════════ Situation financière — cumul (jamais affecté par la période) ════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-2">
        <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
            <i class="bi bi-cash-coin me-2" style="color:#17a876"></i>Situation financière — cumul
        </h6>
        <a href="{{ route('proprietaire.reversements.index') }}"
           style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir le détail →</a>
    </div>
    <div class="row g-3 mb-4">
        @foreach([
            ['Déjà reversé — cumul',     number_format($stats['deja_reverse'],0,',',' ').' FCFA',       'bi-check-circle-fill','#17a876','#e0f7ef'],
            ['Reste à reverser — cumul', number_format($stats['reste_a_reverser'],0,',',' ').' FCFA',   'bi-hourglass-split',  '#e08c1a','#fef3dc'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <a href="{{ route('proprietaire.reversements.index') }}" class="text-decoration-none d-block">
                    <div class="p-3 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:36px;height:36px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                        </div>
                        <p class="mb-1" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                        <div style="font-size:1.2rem;font-weight:800;color:{{ $color }};line-height:1.1;letter-spacing:-.02em">{{ $val }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Activité financière — sur la période (source : calculReversement()) ════════════ --}}
    <h6 class="fw-bold mb-2" style="font-size:.875rem;color:#1f2937">
        <i class="bi bi-graph-up me-2" style="color:#6c5ce7"></i>Activité financière — sur la période
    </h6>
    @include('partials.periode-selector')

    <div class="row g-3 mb-4">
        @foreach([
            ['Encaissé reversable — période',    number_format($statsPeriode['encaisse_reversable'],0,',',' ').' FCFA', 'bi-cash-stack',        '#1a6fc4','#e8f2fd'],
            ['Commission agence — période',      number_format($statsPeriode['commission'],0,',',' ').' FCFA',          'bi-percent',           '#6c5ce7','#f0effe'],
            ['Net propriétaire — période',       number_format($statsPeriode['net'],0,',',' ').' FCFA',                 'bi-wallet2',           '#0d4f8f','#e8f2fd'],
            ['Reversements effectués — période', number_format($statsPeriode['reversements_effectues'],0,',',' ').' FCFA','bi-check-circle-fill','#17a876','#e0f7ef'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-3 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:36px;height:36px;background:{{ $bg }}">
                        <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                    </div>
                    <p class="mb-1" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                    <div style="font-size:1.1rem;font-weight:800;color:{{ $color }};line-height:1.1;letter-spacing:-.02em">{{ $val }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Évolution sur la période (P3E, source : ReportingService) ════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['chartEncaisse',      'Encaissement reversable', '#1a6fc4', 'encaisse_reversable'],
            ['chartCommission',    'Commission agence',       '#6c5ce7', 'commission_agence'],
            ['chartNet',           'Net propriétaire',        '#0d4f8f', 'net_proprietaire'],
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

    {{-- Mes biens --}}
    <div class="p-4 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                <i class="bi bi-buildings-fill me-2" style="color:#1a6fc4"></i>Mes biens
            </h6>
            <a href="{{ route('proprietaire.biens.index') }}"
               style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
        </div>
        <div class="row g-3">
            @forelse($biens as $bien)
                <div class="col-md-6 col-xl-4">
                    <div class="rounded-3 overflow-hidden" style="border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 4px 16px rgba(0,0,0,.08)'"
                         onmouseout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:120px;background:{{ $bien->type==='villa'?'#e0f7ef':($bien->type==='terrain'?'#fef3dc':'#e8f2fd') }}">
                            @if($bien->images->isNotEmpty())
                                <img src="{{ $bien->image_principale }}" style="width:100%;height:120px;object-fit:cover" alt="" />
                            @else
                                <i class="bi bi-building-fill" style="font-size:2.5rem;color:#1a6fc4;opacity:.5"></i>
                            @endif
                        </div>
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="fw-bold text-truncate me-2" style="font-size:.875rem;color:#1f2937">
                                    {{ Str::limit($bien->nom, 25) }}
                                </div>
                                <span class="badge-{{ $bien->statut==='libre'?'libre':($bien->statut==='sous_compromis'?'compromis':'vendu') }} flex-shrink-0">
                            {{ $bien->statut_label }}
                        </span>
                            </div>
                            <div class="fw-bold mb-2" style="font-size:.875rem;color:#1a6fc4">
                                {{ $bien->prix_label }}
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('proprietaire.biens.edit', $bien) }}"
                                   class="btn btn-sm flex-fill rounded-2 fw-semibold"
                                   style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.78rem">
                                    <i class="bi bi-pencil me-1"></i>Modifier
                                </a>
                                <a href="{{ route('biens.show', $bien) }}"
                                   class="btn btn-sm flex-fill rounded-2 fw-semibold"
                                   style="background:#f3f4f6;color:#374151;border:none;font-size:.78rem">
                                    <i class="bi bi-eye me-1"></i>Voir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4">
                    <i class="bi bi-building" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                    <p class="text-muted mb-2" style="font-size:.875rem">Aucun bien enregistré</p>
                    <a href="{{ route('proprietaire.biens.create') }}"
                       class="btn rounded-3 fw-semibold px-4"
                       style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
                        <i class="bi bi-plus-lg me-1"></i>Ajouter mon premier bien
                    </a>
                </div>
            @endforelse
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
