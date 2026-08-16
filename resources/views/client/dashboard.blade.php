@extends('layouts.dashboard')
@section('title', 'Mon espace client')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Bonjour {{ auth()->user()->prenom }} 👋
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                Bienvenue dans votre espace client JappoImmo
            </p>
        </div>
        <a href="{{ route('biens.index') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
            <i class="bi bi-search"></i>Chercher un bien
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Visites demandées', $stats['visites_total'],   'bi-calendar-check-fill','#1a6fc4','#e8f2fd'],
            ['Visites confirmées',$stats['visites_confirmees'],'bi-calendar2-check-fill','#17a876','#e0f7ef'],
            ['Mes favoris',       $stats['favoris_total'],   'bi-heart-fill',         '#ef4444','#fde8e8'],
            ['Visites en attente',$stats['visites_attente'], 'bi-hourglass-split',    '#e08c1a','#fef3dc'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.08)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)'">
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

    <div class="row g-3">

        {{-- Mes visites --}}
        <div class="col-lg-7">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-calendar-check-fill me-2" style="color:#1a6fc4"></i>Mes visites
                    </h6>
                    <a href="{{ route('client.visites.index') }}"
                       style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($visites as $visite)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                         style="border-color:#f3f4f6">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:40px;height:40px;background:{{ $visite->statut==='confirmee'?'#e0f7ef':($visite->statut==='en_attente'?'#fef3dc':'#fde8e8') }}">
                            <i class="bi bi-building" style="font-size:.9rem;color:{{ $visite->statut==='confirmee'?'#17a876':($visite->statut==='en_attente'?'#e08c1a':'#ef4444') }}"></i>
                        </div>
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.855rem;color:#1f2937">
                                {{ Str::limit($visite->bien->nom ?? '-', 32) }}
                            </div>
                            <div style="font-size:.75rem;color:#9ca3af">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Carbon\Carbon::parse($visite->date_visite)->format('d/m/Y') }}
                                à {{ $visite->heure_visite ?? '' }}
                            </div>
                        </div>
                        <span class="badge rounded-pill flex-shrink-0"
                              style="font-size:.68rem;font-weight:600;
                             background:{{ $visite->statut==='confirmee'?'#e0f7ef':($visite->statut==='en_attente'?'#fef3dc':'#fde8e8') }};
                             color:{{ $visite->statut==='confirmee'?'#17a876':($visite->statut==='en_attente'?'#e08c1a':'#ef4444') }}">
                    {{ ucfirst(str_replace('_',' ',$visite->statut)) }}
                </span>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x" style="font-size:2rem;color:#d1d5db;display:block;margin-bottom:.5rem"></i>
                        <p class="mb-2 text-muted" style="font-size:.875rem">Aucune visite planifiée</p>
                        <a href="{{ route('biens.index') }}" class="btn btn-sm rounded-3 fw-semibold px-3"
                           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.8rem">
                            Trouver un bien
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Mes favoris --}}
        <div class="col-lg-5">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#ef4444'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-heart-fill me-2" style="color:#ef4444"></i>Mes favoris
                    </h6>
                    <a href="{{ route('client.favoris.index') }}"
                       style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($favoris as $favori)
                    <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}"
                         style="border-color:#f3f4f6">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:40px;height:40px;background:#e8f2fd">
                            <i class="bi bi-building-fill" style="font-size:.9rem;color:#1a6fc4"></i>
                        </div>
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.845rem;color:#1f2937">
                                {{ Str::limit($favori->nom, 28) }}
                            </div>
                            <div style="font-size:.75rem;color:#9ca3af">
                                <i class="bi bi-geo-alt me-1"></i>{{ $favori->ville }}
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-bold" style="font-size:.82rem;color:#1a6fc4;white-space:nowrap">
                                {{ $favori->prix_label }}
                            </div>
                            <a href="{{ route('biens.show', $favori) }}"
                               style="font-size:.72rem;color:#1a6fc4;text-decoration:none;font-weight:600">
                                Voir →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-heart" style="font-size:2rem;color:#d1d5db;display:block;margin-bottom:.5rem"></i>
                        <p class="mb-0 text-muted" style="font-size:.875rem">Aucun favori</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
@endsection
