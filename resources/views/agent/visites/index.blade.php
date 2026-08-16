@extends('layouts.dashboard')
@section('title', 'Gestion des visites')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Gestion des visites
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $visites->total() }} visite{{ $visites->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
        <form action="{{ route('agent.visites.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px"
                        onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente"  {{ request('statut') === 'en_attente'  ? 'selected' : '' }}>En attente</option>
                    <option value="confirmee"   {{ request('statut') === 'confirmee'   ? 'selected' : '' }}>Confirmée</option>
                    <option value="annulee"     {{ request('statut') === 'annulee'     ? 'selected' : '' }}>Annulée</option>
                    <option value="finalisee"   {{ request('statut') === 'finalisee'   ? 'selected' : '' }}>Finalisée</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control border-0 rounded-3"
                       style="background:#f3f4f6;font-size:.855rem;height:38px"
                       value="{{ request('date') }}" onchange="this.form.submit()" />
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
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'visites'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','date','bien_id','client_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('agent.visites.index') }}" class="btn rounded-3 fw-semibold w-100"
                       style="background:#f3f4f6;color:#6b7280;border:none;height:38px;font-size:.855rem">
                        <i class="bi bi-x-lg me-1"></i>Réinitialiser
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Kanban par statut --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['en_attente', 'En attente',  '#fef3dc', '#e08c1a', 'bi-hourglass-split',    $stats['en_attente']],
            ['confirmee',  'Confirmées',  '#e0f7ef', '#17a876', 'bi-calendar-check-fill', $stats['confirmee']],
            ['finalisee',  'Finalisées',  '#e8f2fd', '#1a6fc4', 'bi-check-circle-fill',   $stats['finalisee']],
            ['annulee',    'Annulées',    '#fdecea', '#ef4444', 'bi-x-circle-fill',       $stats['annulee']],
        ] as [$key,$label,$bg,$color,$icon,$count])
            <div class="col-6 col-xl-3">
                <div class="p-3 rounded-3 text-center" style="background:{{ $bg }};border:1.5px solid {{ $color }}22;transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='{{ $color }}22'">
                    <i class="bi {{ $icon }} mb-1" style="font-size:1.4rem;color:{{ $color }};display:block"></i>
                    <div style="font-size:1.6rem;font-weight:800;color:{{ $color }};line-height:1">{{ $count }}</div>
                    <div style="font-size:.78rem;font-weight:600;color:{{ $color }}">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Bien</th>
                    <th>Date souhaitée</th>
                    <th>Statut</th>
                    <th>Message</th>
                    <th style="width:150px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($visites as $visite)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                     style="width:32px;height:32px;background:linear-gradient(135deg,#1a6fc4,#17a876);font-size:.7rem">
                                    {{ strtoupper(substr($visite->client->prenom ?? 'X', 0, 1)) }}{{ strtoupper(substr($visite->client->nom ?? 'X', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                        {{ $visite->client->nom_complet ?? 'Client inconnu' }}
                                    </div>
                                    <div style="font-size:.72rem;color:#9ca3af">
                                        {{ $visite->client->telephone ?? $visite->client->email ?? '' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                {{ Str::limit($visite->bien->nom ?? '-', 28) }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">
                                <i class="bi bi-geo-alt me-1"></i>{{ $visite->bien->ville ?? '' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#374151">
                                {{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('d/m/Y') }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">
                                {{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('H:i') }}
                            </div>
                        </td>
                        <td>
                            @php
                                $styles = [
                                    'en_attente' => ['#fef3dc','#e08c1a','En attente'],
                                    'confirmee'  => ['#e0f7ef','#17a876','Confirmée'],
                                    'finalisee'  => ['#e8f2fd','#1a6fc4','Finalisée'],
                                    'annulee'    => ['#fdecea','#ef4444','Annulée'],
                                ];
                                [$bg,$color,$label] = $styles[$visite->statut] ?? ['#f3f4f6','#6b7280',$visite->statut];
                            @endphp
                            <span class="badge rounded-pill"
                                  style="background:{{ $bg }};color:{{ $color }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">
                            {{ $label }}
                        </span>
                        </td>
                        <td style="font-size:.78rem;color:#6b7280;max-width:150px">
                            {{ $visite->message ? Str::limit($visite->message, 40) : '—' }}
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                @if($visite->statut === 'en_attente')
                                    <button type="button" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                            style="background:#e0f7ef;color:#17a876;border:none;font-size:.75rem"
                                            title="Confirmer"
                                            onclick="ouvrirConfirmation(
                                                '{{ route('agent.visites.confirmer', $visite) }}',
                                                '{{ $visite->client->nom_complet ?? 'Client inconnu' }}',
                                                '{{ Str::limit($visite->bien->nom ?? '-', 40) }}',
                                                '{{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('d/m/Y à H:i') }}',
                                                '{{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('Y-m-d') }}',
                                                '{{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('H:i') }}'
                                            )">
                                        <i class="bi bi-check-lg me-1"></i>Confirmer
                                    </button>
                                    <form action="{{ route('agent.visites.annuler', $visite) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Annuler cette visite ?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem"
                                                title="Annuler">
                                            <i class="bi bi-x-lg me-1"></i>Annuler
                                        </button>
                                    </form>
                                @elseif($visite->statut === 'confirmee')
                                    <form action="{{ route('agent.visites.finaliser', $visite) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem"
                                                title="Finaliser">
                                            <i class="bi bi-flag-fill me-1"></i>Finaliser
                                        </button>
                                    </form>
                                    <form action="{{ route('agent.visites.annuler', $visite) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Annuler cette visite ?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size:.75rem;color:#9ca3af">—</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucune visite trouvée</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($visites->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $visites->links() }}
        </div>
    @endif

    {{-- Modal Confirmer --}}
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-3">
                <form id="confirmForm" action="" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <h5 class="fw-bold mb-1" style="color:#1f2937">Confirmer cette visite</h5>
                        <p class="text-muted mb-3" style="font-size:.85rem">
                            <span id="confirmClientNom" class="fw-semibold"></span> — <span id="confirmBienNom"></span>
                        </p>

                        <div class="p-2 rounded-3 mb-3" style="background:#f9fafb;font-size:.82rem">
                            <span class="text-muted">Demande du client :</span>
                            <span id="confirmDateSouhaitee" class="fw-semibold" style="color:#374151"></span>
                        </div>

                        <label class="form-label fw-semibold" style="font-size:.85rem">Date confirmée <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-7">
                                <input type="date" id="confirmDate" class="form-control" required>
                            </div>
                            <div class="col-5">
                                <input type="time" id="confirmTime" class="form-control" required>
                            </div>
                        </div>
                        <input type="hidden" name="date_confirmee" id="confirmDateConfirmee">
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn rounded-3 fw-semibold" data-bs-dismiss="modal"
                                style="background:#f3f4f6;color:#6b7280;border:none">Annuler</button>
                        <button type="submit" class="btn rounded-3 fw-semibold"
                                style="background:#17a876;color:#fff;border:none">Confirmer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function ouvrirConfirmation(action, clientNom, bienNom, dateSouhaiteeAffichee, dateDefaut, heureDefaut) {
            document.getElementById('confirmForm').action = action;
            document.getElementById('confirmClientNom').textContent = clientNom;
            document.getElementById('confirmBienNom').textContent = bienNom;
            document.getElementById('confirmDateSouhaitee').textContent = dateSouhaiteeAffichee;
            document.getElementById('confirmDate').value = dateDefaut;
            document.getElementById('confirmTime').value = heureDefaut;
            new bootstrap.Modal(document.getElementById('confirmModal')).show();
        }

        document.getElementById('confirmForm').addEventListener('submit', function (e) {
            var date = document.getElementById('confirmDate').value;
            var time = document.getElementById('confirmTime').value;
            if (!date || !time) {
                e.preventDefault();
                return;
            }
            document.getElementById('confirmDateConfirmee').value = date + 'T' + time;
        });
    </script>
@endsection
