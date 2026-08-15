@extends('layouts.dashboard')
@section('title', 'Mes favoris')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Mes favoris
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $favoris->total() }} bien{{ $favoris->total() > 1 ? 's' : '' }} sauvegardé{{ $favoris->total() > 1 ? 's' : '' }}
            </p>
        </div>
        <a href="{{ route('biens.index') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
            <i class="bi bi-search"></i>Découvrir des biens
        </a>
    </div>

    @if($favoris->isEmpty())
        <div class="text-center py-5 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width:80px;height:80px;background:#fde8e8">
                <i class="bi bi-heart" style="font-size:2rem;color:#ef4444"></i>
            </div>
            <h5 class="fw-bold mb-2" style="color:#1f2937">Aucun favori pour l'instant</h5>
            <p class="text-muted mb-4" style="font-size:.9rem;max-width:360px;margin:0 auto">
                Explorez nos annonces et cliquez sur ❤️ pour sauvegarder les biens qui vous intéressent.
            </p>
            <a href="{{ route('biens.index') }}"
               class="btn rounded-3 fw-semibold px-4 py-2"
               style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.9rem">
                <i class="bi bi-buildings me-2"></i>Voir les annonces
            </a>
        </div>
    @else
        <div class="row g-3">
            @foreach($favoris as $bien)
                <div class="col-sm-6 col-xl-4">
                    <div class="card h-100" style="border:1.5px solid #e5e7eb;border-radius:.875rem;overflow:hidden;transition:all .25s"
                         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">

                        <div style="position:relative">
                            @if($bien->images->isNotEmpty())
                                <img src="{{ $bien->image_principale }}" class="w-100"
                                     style="height:190px;object-fit:cover" alt="{{ $bien->nom }}" />
                            @else
                                <div class="d-flex align-items-center justify-content-center"
                                     style="height:190px;background:{{ $bien->type==='villa'?'#e0f7ef':($bien->type==='terrain'?'#fef3dc':($bien->type==='bureau'?'#f0effe':'#e8f2fd')) }}">
                                    @switch($bien->type)
                                        @case('villa')    <i class="bi bi-house-fill"     style="font-size:3.5rem;color:#17a876;opacity:.6"></i>@break
                                        @case('terrain')  <i class="bi bi-map-fill"       style="font-size:3.5rem;color:#e08c1a;opacity:.6"></i>@break
                                        @case('bureau')   <i class="bi bi-briefcase-fill" style="font-size:3.5rem;color:#6c5ce7;opacity:.6"></i>@break
                                        @default          <i class="bi bi-building-fill"  style="font-size:3.5rem;color:#1a6fc4;opacity:.6"></i>
                                    @endswitch
                                </div>
                            @endif

                            <div style="position:absolute;top:10px;left:10px">
                    <span class="badge rounded-pill fw-bold"
                          style="background:{{ $bien->operation==='location'?'#17a876':'#e08c1a' }};color:#fff;font-size:.7rem;padding:.3rem .7rem">
                        {{ $bien->operation==='location' ? '🔑 Location' : '🏠 Vente' }}
                    </span>
                            </div>

                            <div style="position:absolute;top:8px;right:8px">
                                <form action="{{ route('client.favoris.toggle', $bien) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="d-flex align-items-center justify-content-center rounded-circle"
                                            style="width:34px;height:34px;background:rgba(255,255,255,.92);border:none;box-shadow:0 2px 8px rgba(0,0,0,.15);cursor:pointer"
                                            title="Retirer des favoris">
                                        <i class="bi bi-heart-fill" style="font-size:.85rem;color:#ef4444"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body" style="padding:1rem 1.1rem .5rem">
                <span class="badge rounded-pill mb-2"
                      style="background:#e8f2fd;color:#1a6fc4;font-size:.68rem;font-weight:600;padding:.25rem .65rem">
                    {{ $bien->type_label }}
                </span>
                            <h5 class="fw-bold mb-1" style="font-size:.95rem;color:#1f2937">
                                {{ Str::limit($bien->nom, 38) }}
                            </h5>
                            <p class="mb-1" style="font-size:.8rem;color:#6b7280">
                                <i class="bi bi-geo-alt-fill me-1" style="color:#1a6fc4;font-size:.72rem"></i>
                                {{ $bien->ville }}@if($bien->quartier), {{ $bien->quartier }}@endif
                            </p>
                            @if($bien->surface || $bien->chambres)
                                <div class="d-flex gap-3 mb-1" style="font-size:.75rem;color:#9ca3af">
                                    @if($bien->surface)<span><i class="bi bi-arrows-angle-expand me-1"></i>{{ $bien->surface }} m²</span>@endif
                                    @if($bien->chambres)<span><i class="bi bi-door-open me-1"></i>{{ $bien->chambres }} ch.</span>@endif
                                    @if($bien->salles_bain)<span><i class="bi bi-droplet me-1"></i>{{ $bien->salles_bain }} sdb</span>@endif
                                </div>
                            @endif
                            <div class="fw-bold" style="color:#1a6fc4;font-size:1.05rem">{{ $bien->prix_label }}</div>
                        </div>

                        <div class="card-footer d-flex justify-content-between align-items-center"
                             style="background:transparent;border-top:1px solid #f3f4f6;padding:.65rem 1.1rem">
                <span class="badge-{{ $bien->statut==='libre'?'libre':($bien->statut==='sous_compromis'?'compromis':'vendu') }}">
                    {{ $bien->statut_label }}
                </span>
                            <a href="{{ route('biens.show', $bien) }}"
                               class="btn btn-sm rounded-3 fw-semibold px-3"
                               style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.78rem">
                                Voir le détail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($favoris->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $favoris->links() }}</div>
        @endif
    @endif
@endsection
