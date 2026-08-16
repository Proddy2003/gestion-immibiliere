@extends('layouts.dashboard')
@section('title', 'Paiements sur mes biens')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Paiements sur mes biens
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $paiements->total() }} paiement{{ $paiements->total() > 1 ? 's' : '' }} · lecture seule
        </p>
    </div>

    <div class="p-3 rounded-3 mb-3 d-flex align-items-start gap-2" style="background:#e8f2fd;border:1.5px solid #1a6fc4">
        <i class="bi bi-info-circle-fill mt-1" style="color:#1a6fc4"></i>
        <span style="font-size:.82rem;color:#1e3a5f">
            Ce sont les paiements des clients à l'agence pour vos biens. Voir <a href="{{ route('proprietaire.reversements.index') }}">Mes reversements</a> pour ce qui vous est reversé.
        </span>
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('proprietaire.paiements.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="valide"     {{ request('statut')==='valide'     ? 'selected':'' }}>Validé</option>
                    <option value="annule"     {{ request('statut')==='annule'     ? 'selected':'' }}>Annulé</option>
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
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'paiements'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','bien_id','transaction_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('proprietaire.paiements.index') }}" class="btn rounded-3 fw-semibold w-100"
                       style="background:#f3f4f6;color:#6b7280;border:none;height:38px;font-size:.855rem">
                        <i class="bi bi-x-lg me-1"></i>Réinitialiser
                    </a>
                </div>
            @endif
        </form>
    </div>

    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Bien</th>
                    <th>Client</th>
                    <th>Type</th>
                    <th>Montant</th>
                    <th>Statut</th>
                </tr>
                </thead>
                <tbody>
                @forelse($paiements as $paiement)
                    <tr>
                        <td style="font-size:.845rem;color:#1f2937">{{ Str::limit($paiement->bien->nom ?? '-', 25) }}</td>
                        <td style="font-size:.82rem;color:#6b7280">{{ $paiement->client->nom_complet ?? '-' }}</td>
                        <td style="font-size:.82rem;color:#6b7280">{{ $paiement->type_frais_label }}</td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">{{ number_format($paiement->montant,0,',',' ') }} FCFA</td>
                        <td>
                            @php
                                $s = ['en_attente'=>['#fef3dc','#e08c1a','En attente'],'valide'=>['#e0f7ef','#17a876','Validé'],'annule'=>['#fdecea','#ef4444','Annulé']];
                                [$bg,$c,$l] = $s[$paiement->statut] ?? ['#f3f4f6','#6b7280',$paiement->statut];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $bg }};color:{{ $c }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">{{ $l }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-credit-card" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun paiement pour vos biens pour le moment</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($paiements->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $paiements->links() }}</div>
    @endif
@endsection
