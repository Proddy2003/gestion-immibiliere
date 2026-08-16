@extends('layouts.dashboard')
@section('title', 'Visites sur mes biens')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Visites sur mes biens
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $visites->total() }} visite{{ $visites->total() > 1 ? 's' : '' }} · lecture seule
        </p>
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('proprietaire.visites.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="confirmee"  {{ request('statut')==='confirmee'  ? 'selected':'' }}>Confirmée</option>
                    <option value="finalisee"  {{ request('statut')==='finalisee'  ? 'selected':'' }}>Finalisée</option>
                    <option value="annulee"    {{ request('statut')==='annulee'    ? 'selected':'' }}>Annulée</option>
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
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'visites'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['statut','bien_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('proprietaire.visites.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                <tr><th>Bien</th><th>Client</th><th>Agent</th><th>Date souhaitée</th><th>Statut</th></tr>
                </thead>
                <tbody>
                @forelse($visites as $visite)
                    <tr>
                        <td style="font-size:.845rem;color:#1f2937">{{ Str::limit($visite->bien->nom ?? '-', 25) }}</td>
                        <td style="font-size:.82rem;color:#6b7280">{{ $visite->client->nom_complet ?? '-' }}</td>
                        <td style="font-size:.82rem;color:#6b7280">{{ $visite->agent->nom_complet ?? '—' }}</td>
                        <td style="font-size:.82rem;color:#6b7280">{{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('d/m/Y H:i') }}</td>
                        <td>
                            @php
                                $s = ['en_attente'=>['#fef3dc','#e08c1a','En attente'],'confirmee'=>['#e0f7ef','#17a876','Confirmée'],'finalisee'=>['#e8f2fd','#1a6fc4','Finalisée'],'annulee'=>['#fdecea','#ef4444','Annulée']];
                                [$bg,$c,$l] = $s[$visite->statut] ?? ['#f3f4f6','#6b7280',$visite->statut];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $bg }};color:{{ $c }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">{{ $l }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucune visite sur vos biens pour le moment</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($visites->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $visites->links() }}</div>
    @endif
@endsection
