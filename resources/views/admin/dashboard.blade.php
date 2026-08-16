@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Vue d'ensemble
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </p>
        </div>
    </div>

    {{-- ════════════ Indicateurs d'état — cumulatifs (jamais filtrés par période) ════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Utilisateurs',            $statsEtat['utilisateurs_total'],   'bi-people-fill',           '#1a6fc4','#e8f2fd', route('admin.users.index')],
            ['Biens actifs',            $statsEtat['biens_actifs'],         'bi-buildings-fill',        '#17a876','#e0f7ef', route('admin.biens.index')],
            ['Visites en attente',      $statsEtat['visites_attente'],      'bi-calendar-event',        '#e08c1a','#fef3dc', route('admin.visites.index')],
            ['Contrats en cours',       $statsEtat['contrats_en_cours'],    'bi-file-earmark-text-fill','#6c5ce7','#f0effe', route('admin.transactions.index')],
            ['Contrats finalisés',      $statsEtat['contrats_finalises'],   'bi-check-circle-fill',     '#17a876','#e0f7ef', route('admin.transactions.index')],
            ['Paiements en attente',    $statsEtat['paiements_attente'],    'bi-hourglass-split',       '#e08c1a','#fef3dc', route('admin.paiements.index')],
            ['Reversements en attente', $statsEtat['reversements_attente'], 'bi-arrow-left-right',      '#6c5ce7','#f0effe', route('admin.reversements.index')],
            ['Messages non lus',        $statsEtat['messages_non_lus'],     'bi-envelope-fill',         '#c0392b','#fdecea', route('admin.messages.index')],
            ['Déjà reversé — cumul',       number_format($statsEtat['deja_reverse'],0,',',' ').' FCFA',    'bi-wallet-fill',      '#17a876','#e0f7ef', route('admin.reversements.index')],
            ['Reste à reverser — cumul',   number_format($statsEtat['reste_a_reverser'],0,',',' ').' FCFA','bi-wallet2',           '#0d4f8f','#e8f2fd', route('admin.reversements.index')],
        ] as [$label,$val,$icon,$color,$bg,$link])
            <div class="col-6 col-xl-3">
                <a href="{{ $link }}" class="text-decoration-none d-block">
                    <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <p class="mb-0" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                 style="width:36px;height:36px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                            </div>
                        </div>
                        <div style="font-size:{{ strlen((string)$val) > 9 ? '1.05rem' : '1.5rem' }};font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">
                            {{ $val }}
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Indicateurs financiers — sur la période (source : calculReversement()) ════════════ --}}
    <h6 class="fw-bold mb-2" style="font-size:.875rem;color:#1f2937">
        <i class="bi bi-graph-up me-2" style="color:#6c5ce7"></i>Activité financière sur la période
    </h6>
    @include('partials.periode-selector')

    <div class="row g-3 mb-4">
        @foreach([
            ['Total encaissé', 'tous paiements validés',        number_format($statsPeriode['paiements_encaisses'],0,',',' ').' FCFA', 'bi-cash-stack', '#17a876','#e0f7ef', route('admin.paiements.index')],
            ['Encaissé reversable', 'loyers + acomptes validés', number_format($statsPeriode['encaisse_reversable'],0,',',' ').' FCFA', 'bi-cash-coin',  '#1a6fc4','#e8f2fd', route('admin.transactions.index')],
            ['Commission agence', 'période',                     number_format($statsPeriode['commission_agence'],0,',',' ').' FCFA',   'bi-percent',    '#6c5ce7','#f0effe', route('admin.transactions.index')],
            ['Net propriétaires', 'période',                     number_format($statsPeriode['net_proprietaires'],0,',',' ').' FCFA',   'bi-wallet2',    '#0d4f8f','#e8f2fd', route('admin.reversements.index')],
            ['Reversements effectués', 'période',                number_format($statsPeriode['reversements_effectues'],0,',',' ').' FCFA','bi-check-circle-fill','#17a876','#e0f7ef', route('admin.reversements.index')],
        ] as [$label,$sous_label,$val,$icon,$color,$bg,$link])
            <div class="col-6 col-xl">
                <a href="{{ $link }}" class="text-decoration-none d-block">
                    <div class="p-3 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:36px;height:36px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                        </div>
                        <p class="mb-0" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                        <p class="mb-1" style="font-size:.68rem;color:#c2c8d1">{{ $sous_label }}</p>
                        <div style="font-size:1.05rem;font-weight:800;color:{{ $color }};line-height:1.1;letter-spacing:-.02em">{{ $val }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{-- ════════════ Évolution globale sur la période (P3F, source : ReportingService) ════════════ --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['chartBiens',    'Biens ajoutés',        '#e08c1a', 'biens_ajoutes'],
            ['chartVisites',  'Visites confirmées',   '#17a876', 'visites_confirmees'],
            ['chartContrats', 'Contrats créés',        '#1a6fc4', 'contrats_crees'],
        ] as [$canvasId, $titre, $couleur, $cle])
            <div class="col-lg-4">
                <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $couleur }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-graph-up-arrow me-2" style="color:{{ $couleur }}"></i>{{ $titre }}
                    </h6>
                    <div style="position:relative;height:180px">
                        <canvas id="{{ $canvasId }}"></canvas>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#6c5ce7'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#6c5ce7"></i>Évolution financière globale
                </h6>
                <div style="position:relative;height:280px">
                    <canvas id="chartFinancier"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        {{-- Répartition par rôle --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-pie-chart-fill me-2" style="color:#1a6fc4"></i>Utilisateurs par rôle
                </h6>
                @foreach(['client','proprietaire','agent','comptable','admin'] as $role)
                    <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <span style="font-size:.845rem;color:#374151">{{ ucfirst($role) }}</span>
                        <span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.75rem;font-weight:700">
                            {{ $utilisateursParRole[$role] ?? 0 }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Derniers utilisateurs --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#17a876'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-person-plus-fill me-2" style="color:#17a876"></i>Derniers inscrits
                    </h6>
                    <a href="{{ route('admin.users.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($derniersUtilisateurs as $u)
                    <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.83rem;color:#1f2937">{{ $u->nom_complet }}</div>
                            <div class="text-truncate" style="font-size:.72rem;color:#9ca3af">{{ $u->email }}</div>
                        </div>
                        <span class="badge rounded-pill flex-shrink-0" style="background:#f3f4f6;color:#6b7280;font-size:.65rem">{{ ucfirst($u->role) }}</span>
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0" style="font-size:.85rem">Aucun utilisateur</p>
                @endforelse
            </div>
        </div>

        {{-- Derniers messages --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#c0392b'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-envelope-fill me-2" style="color:#c0392b"></i>Derniers messages
                    </h6>
                    <a href="{{ route('admin.messages.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($derniersMessages as $m)
                    <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.83rem;color:#1f2937">{{ $m->nom }}</div>
                            <div class="text-truncate" style="font-size:.72rem;color:#9ca3af">{{ Str::limit($m->message, 30) }}</div>
                        </div>
                        @if(!$m->lu)
                            <span class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:#ef4444"></span>
                        @endif
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0" style="font-size:.85rem">Aucun message</p>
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
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0, font: { size: 10 } } },
                        x: { ticks: { font: { size: 10 } } }
                    }
                }
            });
        }

        ligneChart('chartBiens', {!! json_encode($series['biens_ajoutes']) !!}, '#e08c1a');
        ligneChart('chartVisites', {!! json_encode($series['visites_confirmees']) !!}, '#17a876');
        ligneChart('chartContrats', {!! json_encode($series['contrats_crees']) !!}, '#1a6fc4');

        const financierCtx = document.getElementById('chartFinancier');
        if (financierCtx) {
            new Chart(financierCtx, {
                type: 'line',
                data: {
                    labels: seriesLabels,
                    datasets: [
                        { label: 'Encaissé reversable',    data: {!! json_encode($series['financier']['encaisse_reversable']) !!},    borderColor: '#1a6fc4', backgroundColor: '#1a6fc422', tension: 0.3, pointRadius: 3 },
                        { label: 'Commission agence',       data: {!! json_encode($series['financier']['commission_agence']) !!},      borderColor: '#6c5ce7', backgroundColor: '#6c5ce722', tension: 0.3, pointRadius: 3 },
                        { label: 'Net propriétaires',       data: {!! json_encode($series['financier']['net_proprietaire']) !!},       borderColor: '#0d4f8f', backgroundColor: '#0d4f8f22', tension: 0.3, pointRadius: 3 },
                        { label: 'Reversements effectués',  data: {!! json_encode($series['financier']['reversements_effectues']) !!}, borderColor: '#17a876', backgroundColor: '#17a87622', tension: 0.3, pointRadius: 3 },
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { size: 11, family: 'Plus Jakarta Sans' }, padding: 12 } },
                        tooltip: { callbacks: { label: (ctx) => ctx.dataset.label + ' : ' + ctx.parsed.y.toLocaleString('fr-FR') + ' FCFA' } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { font: { size: 10 }, callback: (v) => v.toLocaleString('fr-FR') } },
                        x: { ticks: { font: { size: 10 } } }
                    }
                }
            });
        }
    </script>
@endpush
