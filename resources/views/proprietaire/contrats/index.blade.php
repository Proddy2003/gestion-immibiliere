@extends('layouts.dashboard')
@section('title', 'Contrats de mes biens')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Contrats de mes biens
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $transactions->total() }} contrat{{ $transactions->total() > 1 ? 's' : '' }}
        </p>
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('proprietaire.contrats.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_cours"  {{ request('statut')==='en_cours'  ? 'selected':'' }}>En cours</option>
                    <option value="finalisee" {{ request('statut')==='finalisee' ? 'selected':'' }}>Finalisé</option>
                    <option value="annulee"   {{ request('statut')==='annulee'   ? 'selected':'' }}>Annulé</option>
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
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'contrats'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','bien_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('proprietaire.contrats.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th style="width:60px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ Str::limit($transaction->bien->nom ?? '-', 25) }}</div>
                            <div style="font-size:.72rem;color:#9ca3af"><i class="bi bi-geo-alt me-1"></i>{{ $transaction->bien->ville ?? '' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ $transaction->client->nom_complet ?? '-' }}</div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $transaction->client->email ?? '' }}</div>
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
                            <a href="{{ route('proprietaire.contrats.document', $transaction) }}" target="_blank"
                               class="btn btn-sm rounded-2 px-2 py-1" style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem" title="Voir le contrat">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-file-earmark-text" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun contrat pour vos biens pour le moment</p>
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
@endsection
