@extends('layouts.dashboard')
@section('title', 'Dashboard Agent')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Tableau de bord
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </p>
        </div>
        <a href="{{ route('agent.biens.create') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Ajouter un bien
        </a>
    </div>

    {{-- ════════════ Situation actuelle (jamais filtrée par période) ════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Biens actifs',        $statsEtat['biens_actifs'],        'bi-buildings-fill',       '#1a6fc4','#e8f2fd', route('agent.biens.index')],
            ['Visites aujourd\'hui',$statsEtat['visites_aujourd_hui'], 'bi-calendar-check-fill',  '#17a876','#e0f7ef', route('agent.visites.index')],
            ['Biens à valider',     $statsEtat['biens_a_valider'],     'bi-patch-check-fill',     '#e08c1a','#fef3dc', route('agent.biens.index')],
            ['Contrats en cours',   $statsEtat['contrats_en_cours'],   'bi-file-earmark-text-fill','#6c5ce7','#f0effe', route('agent.transactions.index')],
        ] as [$label,$val,$icon,$color,$bg,$link])
            <div class="col-6 col-xl-3">
                <a href="{{ $link }}" class="text-decoration-none d-block">
                    <div class="card-metric p-4 rounded-3"
                         style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s;cursor:pointer"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <p class="mb-1" style="font-size:.78rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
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
                        <div class="d-flex align-items-center gap-1" style="font-size:.78rem;color:#9ca3af">
                            <i class="bi bi-arrow-right-short"></i>Voir détails
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Sur la période sélectionnée ════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
        <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
            <i class="bi bi-graph-up me-2" style="color:#6c5ce7"></i>Activité sur la période
        </h6>
    </div>
    @include('partials.periode-selector')

    <div class="row g-3 mb-4">
        @foreach([
            ['Visites confirmées',  $statsPeriode['visites_confirmees'], 'bi-calendar2-check-fill',   '#17a876','#e0f7ef', route('agent.visites.index')],
            ['Contrats créés',      $statsPeriode['contrats_crees'],     'bi-file-earmark-plus-fill', '#1a6fc4','#e8f2fd', route('agent.transactions.index')],
            ['Contrats finalisés',  $statsPeriode['contrats_finalises'], 'bi-check-circle-fill',      '#17a876','#e0f7ef', route('agent.transactions.index')],
            ['Contrats annulés',    $statsPeriode['contrats_annules'],   'bi-x-circle-fill',          '#ef4444','#fdecea', route('agent.transactions.index')],
            ['Biens ajoutés',       $statsPeriode['biens_ajoutes'],      'bi-building-add',           '#e08c1a','#fef3dc', route('agent.biens.index')],
        ] as [$label,$val,$icon,$color,$bg,$link])
            <div class="col-6 col-xl">
                <a href="{{ $link }}" class="text-decoration-none d-block">
                    <div class="p-3 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:36px;height:36px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                        </div>
                        <p class="mb-1" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                        <div style="font-size:1.3rem;font-weight:800;color:{{ $color }};line-height:1.1;letter-spacing:-.02em">{{ $val }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Évolution sur la période (P3C) ════════════ --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#17a876'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#17a876"></i>Visites confirmées
                </h6>
                <div style="position:relative;height:180px">
                    <canvas id="chartVisites"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#1a6fc4"></i>Contrats créés
                </h6>
                <div style="position:relative;height:180px">
                    <canvas id="chartContrats"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#e08c1a'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#e08c1a"></i>Biens ajoutés
                </h6>
                <div style="position:relative;height:180px">
                    <canvas id="chartBiensAjoutes"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#6c5ce7'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-pie-chart-fill me-2" style="color:#6c5ce7"></i>Répartition des contrats — période
                </h6>
                <p class="text-muted mb-3" style="font-size:.78rem">
                    Contrats créés pendant la période, selon leur statut actuel.
                </p>
                <div style="position:relative;height:200px">
                    <canvas id="chartRepartitionContrats"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════ GRAPHIQUE + VISITES RÉCENTES ════════════ --}}
    <div class="row g-3 mb-4">

        {{-- Graphique biens par type --}}
        <div class="col-lg-5">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-4" style="font-size:.875rem;color:#1f2937;letter-spacing:-.01em">
                    <i class="bi bi-pie-chart-fill me-2" style="color:#1a6fc4"></i>Répartition des biens
                </h6>
                <div style="position:relative;height:200px">
                    <canvas id="biensChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Visites récentes --}}
        <div class="col-lg-7">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#17a876'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937;letter-spacing:-.01em">
                        <i class="bi bi-calendar-check-fill me-2" style="color:#17a876"></i>Visites récentes
                    </h6>
                    <a href="{{ route('agent.visites.index') }}"
                       style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">
                        Voir tout →
                    </a>
                </div>
                @forelse($visitesRecentes as $visite)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                         style="border-color:#f3f4f6">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white"
                             style="width:36px;height:36px;background:linear-gradient(135deg,#1a6fc4,#17a876);font-size:.75rem">
                            {{ strtoupper(substr($visite->client->prenom ?? 'X', 0, 1)) }}{{ strtoupper(substr($visite->client->nom ?? 'X', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-semibold text-truncate" style="font-size:.855rem;color:#1f2937">
                                {{ $visite->client->nom_complet ?? 'Client' }}
                            </div>
                            <div class="text-truncate" style="font-size:.78rem;color:#9ca3af">
                                <i class="bi bi-building me-1"></i>{{ Str::limit($visite->bien->nom ?? '-', 30) }}
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div style="font-size:.78rem;color:#374151;font-weight:500">
                                {{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('d/m/Y') }}
                            </div>
                            <span class="badge rounded-pill"
                                  style="font-size:.65rem;font-weight:600;
                                 background:{{ $visite->statut==='confirmee'?'#e0f7ef':($visite->statut==='en_attente'?'#fef3dc':'#f3f4f6') }};
                                 color:{{ $visite->statut==='confirmee'?'#17a876':($visite->statut==='en_attente'?'#e08c1a':'#6b7280') }}">
                        {{ ucfirst(str_replace('_',' ',$visite->statut)) }}
                    </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x" style="font-size:2rem;color:#d1d5db;display:block;margin-bottom:.5rem"></i>
                        <p class="mb-0 text-muted" style="font-size:.875rem">Aucune visite récente</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ════════════ BIENS + PAIEMENTS ════════════ --}}
    <div class="row g-3">

        {{-- Biens récents --}}
        <div class="col-lg-7">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-buildings-fill me-2" style="color:#1a6fc4"></i>Biens récents
                    </h6>
                    <a href="{{ route('agent.biens.index') }}"
                       style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">
                        Voir tout →
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                        <tr>
                            <th>Bien</th>
                            <th>Type</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($biensRecents as $bien)
                            <tr>
                                <td>
                                    <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                        {{ Str::limit($bien->nom, 28) }}
                                    </div>
                                    <div style="font-size:.75rem;color:#9ca3af">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $bien->ville }}
                                    </div>
                                </td>
                                <td>
                                <span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.68rem;font-weight:600">
                                    {{ $bien->type_label }}
                                </span>
                                </td>
                                <td style="font-size:.845rem;font-weight:600;color:#1a6fc4;white-space:nowrap">
                                    {{ $bien->prix_label }}
                                </td>
                                <td>
                                <span class="badge-{{ $bien->statut==='libre'?'libre':($bien->statut==='sous_compromis'?'compromis':'vendu') }}">
                                    {{ $bien->statut_label }}
                                </span>
                                </td>
                                <td>
                                    <a href="{{ route('agent.biens.edit', $bien) }}"
                                       class="btn btn-sm rounded-2"
                                       style="background:#f3f4f6;color:#374151;border:none;font-size:.75rem;padding:.25rem .6rem">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Aucun bien</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Biens à valider --}}
        <div class="col-lg-5">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#e08c1a'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-patch-check-fill me-2" style="color:#e08c1a"></i>Biens à valider
                    </h6>
                    <a href="{{ route('agent.biens.index') }}"
                       style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">
                        Voir tout →
                    </a>
                </div>
                @forelse($biensAValider as $bien)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                         style="border-color:#f3f4f6">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:36px;height:36px;background:#fef3dc">
                            <i class="bi bi-building" style="color:#e08c1a;font-size:.9rem"></i>
                        </div>
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.845rem;color:#1f2937">
                                {{ Str::limit($bien->nom, 25) }}
                            </div>
                            <div style="font-size:.75rem;color:#9ca3af">
                                <i class="bi bi-geo-alt me-1"></i>{{ $bien->ville }}
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <form action="{{ route('agent.biens.valider', $bien) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm rounded-2 mt-1"
                                        style="background:#fef3dc;color:#e08c1a;border:none;font-size:.68rem;padding:.2rem .5rem;font-weight:600">
                                    Valider
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle" style="font-size:2rem;color:#d1d5db;display:block;margin-bottom:.5rem"></i>
                        <p class="mb-0 text-muted" style="font-size:.875rem">Aucun bien en attente de validation</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('biensChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($biensParType->pluck('type')->map(fn($t) => ucfirst($t))) !!},
                    datasets: [{
                        data: {!! json_encode($biensParType->pluck('total')) !!},
                        backgroundColor: ['#1a6fc4','#17a876','#e08c1a','#c0392b','#6c5ce7'],
                        borderWidth: 2,
                        borderColor: '#fff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { font: { size: 11, family: 'Plus Jakarta Sans' }, padding: 12 }
                        }
                    },
                    cutout: '65%',
                }
            });
        }

        // ── Évolution sur la période (P3C, source : ReportingService) ──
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
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0, font: { size: 10 } } },
                        x: { ticks: { font: { size: 10 } } }
                    }
                }
            });
        }

        ligneChart('chartVisites', {!! json_encode($series['visites_confirmees']) !!}, '#17a876');
        ligneChart('chartContrats', {!! json_encode($series['contrats_crees']) !!}, '#1a6fc4');
        ligneChart('chartBiensAjoutes', {!! json_encode($series['biens_ajoutes']) !!}, '#e08c1a');

        const repCtx = document.getElementById('chartRepartitionContrats');
        if (repCtx) {
            new Chart(repCtx, {
                type: 'doughnut',
                data: {
                    labels: ['En cours', 'Finalisés', 'Annulés'],
                    datasets: [{
                        data: [
                            {{ $series['repartition_contrats']['en_cours'] }},
                            {{ $series['repartition_contrats']['finalisee'] }},
                            {{ $series['repartition_contrats']['annulee'] }}
                        ],
                        backgroundColor: ['#e08c1a', '#17a876', '#ef4444'],
                        borderWidth: 2,
                        borderColor: '#fff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { font: { size: 11, family: 'Plus Jakarta Sans' }, padding: 12 }
                        }
                    },
                    cutout: '65%',
                }
            });
        }
    </script>
@endpush
