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

    {{-- Mes biens --}}
    <div class="p-4 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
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
