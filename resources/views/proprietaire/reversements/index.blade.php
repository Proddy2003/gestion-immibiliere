@extends('layouts.dashboard')
@section('title', 'Mes reversements')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Mes reversements
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $reversements->total() }} reversement{{ $reversements->total() > 1 ? 's' : '' }}
            </p>
        </div>
        <a href="{{ route('proprietaire.reversements.releve-global') }}" target="_blank"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-file-earmark-pdf"></i>Télécharger le relevé
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total encaissé',    number_format($situation['total_encaisse'],0,',',' ').' FCFA',   'bi-cash-stack',        '#1a6fc4','#e8f2fd'],
            ['Commission agence', number_format($situation['commission'],0,',',' ').' FCFA',        'bi-percent',           '#6c5ce7','#f0effe'],
            ['Net propriétaire',  number_format($situation['net'],0,',',' ').' FCFA',                'bi-wallet2',           '#0d4f8f','#e8f2fd'],
            ['Déjà reversé',      number_format($situation['deja_reverse'],0,',',' ').' FCFA',       'bi-check-circle-fill','#17a876','#e0f7ef'],
            ['Reste à reverser',  number_format($situation['reste_a_reverser'],0,',',' ').' FCFA',   'bi-hourglass-split',  '#e08c1a','#fef3dc'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl">
                <div class="p-3 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:36px;height:36px;background:{{ $bg }}">
                        <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                    </div>
                    <p class="mb-1" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                    <div style="font-size:1.15rem;font-weight:800;color:{{ $color }};line-height:1.1;letter-spacing:-.02em">{{ $val }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="p-3 rounded-3 mb-3 d-flex align-items-start gap-2" style="background:#e8f2fd;border:1.5px solid #1a6fc4">
        <i class="bi bi-info-circle-fill mt-1" style="color:#1a6fc4"></i>
        <span style="font-size:.82rem;color:#1e3a5f">
            Le montant reversable est calculé à partir des loyers et acomptes validés sur vos contrats, une fois la commission de l'agence déduite (au taux figé lors de chaque contrat).
        </span>
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('proprietaire.reversements.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="effectue"   {{ request('statut')==='effectue'   ? 'selected':'' }}>Effectué</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="bien_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous mes biens</option>
                    @foreach($biens as $bien)
                        <option value="{{ $bien->id }}" {{ (string) request('bien_id') === (string) $bien->id ? 'selected' : '' }}>
                            {{ $bien->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="transaction_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous mes contrats</option>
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
            @if(request()->anyFilled(['statut','bien_id','transaction_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('proprietaire.reversements.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th>Référence</th>
                    <th>Bien</th>
                    <th>Contrat</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th style="width:110px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($reversements as $reversement)
                    <tr>
                        <td style="font-size:.82rem;color:#374151;white-space:nowrap">{{ $reversement->reference }}</td>
                        <td style="font-size:.845rem;color:#1f2937">
                            {{ $reversement->transaction->bien->nom ?? '—' }}
                        </td>
                        <td style="font-size:.845rem;color:#374151">
                            {{ $reversement->transaction_id ? '#' . $reversement->transaction_id : '—' }}
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">{{ $reversement->montant_formate }}</td>
                        <td>
                            @if($reversement->statut === 'effectue')
                                <span class="badge rounded-pill" style="background:#e0f7ef;color:#17a876;font-size:.72rem;font-weight:600;padding:.3rem .75rem">Effectué</span>
                            @else
                                <span class="badge rounded-pill" style="background:#fef3dc;color:#e08c1a;font-size:.72rem;font-weight:600;padding:.3rem .75rem">En attente</span>
                            @endif
                        </td>
                        <td style="font-size:.845rem;color:#374151">
                            {{ $reversement->date_execution ? \Carbon\Carbon::parse($reversement->date_execution)->format('d/m/Y') : '—' }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('proprietaire.reversements.show', $reversement) }}"
                                   class="btn btn-sm rounded-2 px-2 py-1" style="background:#f3f4f6;color:#374151;border:none;font-size:.75rem" title="Détail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('proprietaire.reversements.releve', $reversement) }}" target="_blank"
                                   class="btn btn-sm rounded-2 px-2 py-1" style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem" title="Télécharger">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-arrow-left-right" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun reversement pour le moment</p>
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
@endsection
