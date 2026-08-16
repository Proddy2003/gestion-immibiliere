@extends('layouts.dashboard')
@section('title', 'Visites — supervision')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Visites — vue d'ensemble
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $visites->total() }} visite{{ $visites->total() > 1 ? 's' : '' }} · consultation seule, gérées par les agents
        </p>
    </div>

    <div class="row g-3 mb-4">
        @foreach([
            ['En attente', $stats['en_attente'], 'bi-hourglass-split',    '#e08c1a','#fef3dc'],
            ['Confirmées', $stats['confirmee'],  'bi-calendar-check-fill','#17a876','#e0f7ef'],
            ['Finalisées', $stats['finalisee'],  'bi-check-circle-fill',  '#1a6fc4','#e8f2fd'],
            ['Annulées',   $stats['annulee'],    'bi-x-circle-fill',      '#ef4444','#fdecea'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:1.6rem;font-weight:800;color:{{ $color }};line-height:1">{{ $val }}</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-center rounded-3" style="width:44px;height:44px;background:{{ $bg }}">
                            <i class="bi {{ $icon }}" style="font-size:1.2rem;color:{{ $color }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb">
        <form action="{{ route('admin.visites.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="confirmee"  {{ request('statut')==='confirmee'  ? 'selected':'' }}>Confirmée</option>
                    <option value="finalisee"  {{ request('statut')==='finalisee'  ? 'selected':'' }}>Finalisée</option>
                    <option value="annulee"    {{ request('statut')==='annulee'    ? 'selected':'' }}>Annulée</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="proprietaire_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les propriétaires</option>
                    @foreach($proprietaires as $proprietaire)
                        <option value="{{ $proprietaire->id }}" {{ (string) request('proprietaire_id') === (string) $proprietaire->id ? 'selected' : '' }}>
                            {{ $proprietaire->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="client_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les clients</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ (string) request('client_id') === (string) $client->id ? 'selected' : '' }}>
                            {{ $client->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="agent_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les agents</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" {{ (string) request('agent_id') === (string) $agent->id ? 'selected' : '' }}>
                            {{ $agent->nom_complet }}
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
            @if(request()->anyFilled(['statut','proprietaire_id','client_id','agent_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('admin.visites.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                <tr><th>Client</th><th>Bien</th><th>Agent</th><th>Date souhaitée</th><th>Statut</th></tr>
                </thead>
                <tbody>
                @forelse($visites as $visite)
                    <tr>
                        <td style="font-size:.845rem;color:#1f2937">{{ $visite->client->nom_complet ?? '-' }}</td>
                        <td style="font-size:.845rem;color:#374151">{{ Str::limit($visite->bien->nom ?? '-', 25) }}</td>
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
                    <tr><td colspan="5" class="text-center py-5 text-muted" style="font-size:.875rem">Aucune visite</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($visites->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $visites->links() }}</div>
    @endif
@endsection
