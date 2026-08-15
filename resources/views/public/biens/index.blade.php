@extends('layouts.app')
@section('title', 'Annonces')

@section('content')

    {{-- ════════════ HEADER AVEC IMAGE ════════════ --}}
    <section style="
    background:
        linear-gradient(135deg, rgba(13,40,80,.78) 0%, rgba(5,60,40,.68) 100%),
        url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=1600&q=80') center/cover no-repeat;
    padding:3.5rem 0 3rem;
    position:relative;overflow:hidden">

        <div style="position:absolute;inset:0;pointer-events:none">
            <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.04)"></div>
            <div style="position:absolute;bottom:-60px;left:-60px;width:250px;height:250px;border-radius:50%;background:rgba(23,168,118,.06)"></div>
        </div>

        <div class="container" style="position:relative;z-index:1">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                <span class="badge rounded-pill px-3 py-2 mb-2 d-inline-block"
                      style="background:rgba(255,255,255,.15);color:#fff;font-size:.75rem;font-weight:600;border:1px solid rgba(255,255,255,.2)">
                    <i class="bi bi-buildings-fill me-1" style="color:#7dd3fc"></i>Immobilier au Sénégal
                </span>
                    <h1 class="fw-bold mb-1" style="font-size:2rem;letter-spacing:-.03em;color:#fff;text-shadow:0 2px 12px rgba(0,0,0,.3)">
                        Annonces immobilières
                    </h1>
                    <p class="mb-0" style="font-size:.9rem;color:rgba(255,255,255,.75)">
                        <i class="bi bi-check-circle-fill me-1" style="color:#6ee7b7"></i>
                        <strong style="color:#fff">{{ $biens->total() }}</strong>
                        bien{{ $biens->total() > 1 ? 's' : '' }} disponible{{ $biens->total() > 1 ? 's' : '' }}
                        @if(request('q')) pour "<em>{{ request('q') }}</em>"@endif
                    </p>
                </div>
                <nav style="font-size:.82rem">
                    <a href="{{ route('home') }}" style="color:rgba(255,255,255,.7);text-decoration:none"
                       onmouseover="this.style.color='#7dd3fc'"
                       onmouseout="this.style.color='rgba(255,255,255,.7)'">
                        <i class="bi bi-house me-1"></i>Accueil
                    </a>
                    <span class="mx-2" style="color:rgba(255,255,255,.3)">/</span>
                    <span style="color:#7dd3fc;font-weight:600">Annonces</span>
                </nav>
            </div>
        </div>
    </section>

    <div class="container py-4">
        <div class="row g-4">

            {{-- ════════════ FILTRES (gauche) ════════════ --}}
            <div class="col-lg-3">
                <div style="position:sticky;top:80px">
                    <form action="{{ route('biens.index') }}" method="GET" id="filterForm">

                        {{-- Recherche --}}
                        <div class="mb-3 p-3 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                            <h6 class="fw-bold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af">
                                <i class="bi bi-search me-1" style="color:#1a6fc4"></i>Recherche
                            </h6>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="background:#f3f4f6;height:40px;border:1.5px solid transparent;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.background='#e8f2fd'"
                                 onfocusout="this.style.borderColor='transparent';this.style.background='#f3f4f6'">
                                <i class="bi bi-search me-2" style="color:#9ca3af;font-size:.8rem;flex-shrink:0"></i>
                                <input type="text" name="q" class="border-0 bg-transparent w-100"
                                       style="font-size:.855rem;outline:none;color:#374151"
                                       placeholder="Ville, quartier..." value="{{ request('q') }}" />
                            </div>
                        </div>

                        {{-- Opération --}}
                        <div class="mb-3 p-3 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                            <h6 class="fw-bold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af">
                                <i class="bi bi-tag me-1" style="color:#1a6fc4"></i>Opération
                            </h6>
                            <div class="d-flex gap-2">
                                @foreach([''=>'Tous','location'=>'🔑 Location','vente'=>'🏠 Vente'] as $val => $lbl)
                                    <label class="flex-fill text-center py-2 rounded-3 fw-semibold op-btn"
                                           style="cursor:pointer;font-size:.78rem;border:1.5px solid {{ request('operation','') === $val ? '#1a6fc4' : '#e5e7eb' }};background:{{ request('operation','') === $val ? '#e8f2fd' : '#f9fafb' }};color:{{ request('operation','') === $val ? '#1a6fc4' : '#6b7280' }};transition:all .2s">
                                        <input type="radio" name="operation" value="{{ $val }}" class="d-none"
                                               {{ request('operation','') === $val ? 'checked' : '' }}
                                               onchange="document.getElementById('filterForm').submit()">
                                        {{ $lbl }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Type de bien --}}
                        <div class="mb-3 p-3 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                            <h6 class="fw-bold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af">
                                <i class="bi bi-building me-1" style="color:#1a6fc4"></i>Type de bien
                            </h6>
                            @foreach([
                                'appartement' => ['bi-building-fill','#e8f2fd','#1a6fc4','Appartement'],
                                'villa'       => ['bi-house-fill','#e0f7ef','#17a876','Villa'],
                                'terrain'     => ['bi-map-fill','#fef3dc','#e08c1a','Terrain'],
                                'commerce'    => ['bi-shop-window','#fdecea','#c0392b','Commerce'],
                                'bureau'      => ['bi-briefcase-fill','#f0effe','#6c5ce7','Bureau'],
                            ] as $type => [$icon,$bg,$color,$label])
                                <label class="d-flex align-items-center gap-2 py-2 px-2 rounded-2 mb-1"
                                       style="cursor:pointer;transition:all .2s;background:{{ request('type') === $type ? $bg : 'transparent' }}"
                                       onmouseover="this.style.background='{{ $bg }}'"
                                       onmouseout="this.style.background='{{ request('type') === $type ? $bg : 'transparent' }}'">
                                    <input type="radio" name="type" value="{{ $type }}" class="d-none"
                                           {{ request('type') === $type ? 'checked' : '' }}
                                           onchange="document.getElementById('filterForm').submit()">
                                    <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                          style="width:26px;height:26px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:.75rem;color:{{ $color }}"></i>
                            </span>
                                    <span style="font-size:.845rem;font-weight:{{ request('type') === $type ? '700' : '500' }};color:{{ request('type') === $type ? $color : '#374151' }}">
                                {{ $label }}
                            </span>
                                    @if(request('type') === $type)
                                        <i class="bi bi-check-circle-fill ms-auto" style="color:{{ $color }};font-size:.8rem"></i>
                                    @endif
                                </label>
                            @endforeach
                            @if(request('type'))
                                <a href="{{ request()->fullUrlWithoutQuery(['type']) }}"
                                   class="d-flex align-items-center gap-1 mt-1 text-decoration-none"
                                   style="font-size:.75rem;color:#9ca3af">
                                    <i class="bi bi-x-circle"></i>Effacer le type
                                </a>
                            @endif
                        </div>

                        {{-- Budget --}}
                        <div class="mb-3 p-3 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                            <h6 class="fw-bold mb-2" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af">
                                <i class="bi bi-cash-stack me-1" style="color:#1a6fc4"></i>Budget max (FCFA)
                            </h6>
                            <select name="prix_max" class="form-select border-0 rounded-3"
                                    style="background:#f3f4f6;font-size:.845rem"
                                    onchange="document.getElementById('filterForm').submit()">
                                <option value="">Sans limite</option>
                                <option value="100000"    {{ request('prix_max') == '100000'    ? 'selected' : '' }}>100 000 / mois</option>
                                <option value="300000"    {{ request('prix_max') == '300000'    ? 'selected' : '' }}>300 000 / mois</option>
                                <option value="500000"    {{ request('prix_max') == '500000'    ? 'selected' : '' }}>500 000 / mois</option>
                                <option value="1000000"   {{ request('prix_max') == '1000000'   ? 'selected' : '' }}>1 000 000</option>
                                <option value="10000000"  {{ request('prix_max') == '10000000'  ? 'selected' : '' }}>10 000 000</option>
                                <option value="50000000"  {{ request('prix_max') == '50000000'  ? 'selected' : '' }}>50 000 000</option>
                                <option value="100000000" {{ request('prix_max') == '100000000' ? 'selected' : '' }}>100 000 000</option>
                            </select>
                        </div>

                        {{-- Boutons --}}
                        <button type="submit" class="btn w-100 rounded-3 fw-bold mb-2"
                                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:42px;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3);transition:all .2s"
                                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(26,111,196,.4)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(26,111,196,.3)'">
                            <i class="bi bi-search me-1"></i>Appliquer les filtres
                        </button>

                        @if(request()->anyFilled(['q','type','operation','prix_max']))
                            <a href="{{ route('biens.index') }}"
                               class="btn w-100 rounded-3 fw-semibold"
                               style="background:#f3f4f6;color:#6b7280;border:none;height:40px;font-size:.845rem;transition:all .2s"
                               onmouseover="this.style.background='#e5e7eb'"
                               onmouseout="this.style.background='#f3f4f6'">
                                <i class="bi bi-x-circle me-1"></i>Réinitialiser les filtres
                            </a>
                        @endif

                    </form>
                </div>
            </div>

            {{-- ════════════ LISTE DES BIENS ════════════ --}}
            <div class="col-lg-9">

                {{-- Barre tri --}}
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded-3"
                     style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span style="font-size:.855rem;font-weight:600;color:#374151">
                        <i class="bi bi-funnel-fill me-1" style="color:#1a6fc4"></i>
                        <strong style="color:#1a6fc4">{{ $biens->total() }}</strong>
                        résultat{{ $biens->total() > 1 ? 's' : '' }}
                    </span>
                        @if(request()->anyFilled(['q','type','operation','prix_max']))
                            <div class="d-flex gap-1 flex-wrap">
                                @if(request('operation'))
                                    <span class="badge rounded-pill d-flex align-items-center gap-1"
                                          style="background:#e8f2fd;color:#1a6fc4;font-size:.72rem;font-weight:600;padding:.28rem .65rem">
                            {{ request('operation') === 'location' ? '🔑 Location' : '🏠 Vente' }}
                            <a href="{{ request()->fullUrlWithoutQuery(['operation']) }}"
                               style="color:#1a6fc4;text-decoration:none;font-weight:700;font-size:.75rem">×</a>
                        </span>
                                @endif
                                @if(request('type'))
                                    <span class="badge rounded-pill d-flex align-items-center gap-1"
                                          style="background:#e0f7ef;color:#17a876;font-size:.72rem;font-weight:600;padding:.28rem .65rem">
                            {{ ucfirst(request('type')) }}
                            <a href="{{ request()->fullUrlWithoutQuery(['type']) }}"
                               style="color:#17a876;text-decoration:none;font-weight:700;font-size:.75rem">×</a>
                        </span>
                                @endif
                                @if(request('q'))
                                    <span class="badge rounded-pill d-flex align-items-center gap-1"
                                          style="background:#fef3dc;color:#e08c1a;font-size:.72rem;font-weight:600;padding:.28rem .65rem">
                            "{{ request('q') }}"
                            <a href="{{ request()->fullUrlWithoutQuery(['q']) }}"
                               style="color:#e08c1a;text-decoration:none;font-weight:700;font-size:.75rem">×</a>
                        </span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <label style="font-size:.78rem;color:#9ca3af;white-space:nowrap;font-weight:500">Trier par</label>
                        <select name="sort" form="filterForm"
                                class="form-select form-select-sm border-0 rounded-3"
                                style="background:#f3f4f6;font-size:.8rem;width:auto;font-weight:500"
                                onchange="document.getElementById('filterForm').submit()">
                            <option value="recent"    {{ request('sort','recent') === 'recent'  ? 'selected' : '' }}>Plus récent</option>
                            <option value="prix_asc"  {{ request('sort') === 'prix_asc'         ? 'selected' : '' }}>Prix croissant ↑</option>
                            <option value="prix_desc" {{ request('sort') === 'prix_desc'        ? 'selected' : '' }}>Prix décroissant ↓</option>
                        </select>
                    </div>
                </div>

                {{-- Résultats --}}
                @if($biens->isEmpty())
                    <div class="text-center py-5" style="background:#fff;border-radius:.875rem;border:1.5px solid #e5e7eb">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                             style="width:64px;height:64px;background:#f3f4f6">
                            <i class="bi bi-building" style="font-size:1.75rem;color:#d1d5db"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color:#6b7280">Aucune annonce trouvée</h5>
                        <p style="font-size:.875rem;color:#9ca3af;max-width:300px;margin:0 auto 1.5rem;line-height:1.6">
                            Modifiez vos critères de recherche pour voir plus de résultats.
                        </p>
                        <a href="{{ route('biens.index') }}"
                           class="btn rounded-3 fw-semibold px-4"
                           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;box-shadow:0 2px 8px rgba(26,111,196,.3)">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Voir toutes les annonces
                        </a>
                    </div>
                @else
                    <div class="row g-3">
                        @foreach($biens as $bien)
                            <div class="col-sm-6 col-xl-4">
                                <div class="card bien-card h-100" style="position:relative;overflow:hidden">

                                    @if($bien->images->isNotEmpty())
                                        <img src="{{ $bien->image_principale }}" class="card-img-top"
                                             alt="{{ $bien->nom }}" style="height:200px;object-fit:cover" />
                                    @else
                                        <div class="d-flex align-items-center justify-content-center"
                                             style="height:200px;background:{{ $bien->type==='villa'?'#e0f7ef':($bien->type==='terrain'?'#fef3dc':($bien->type==='bureau'?'#f0effe':($bien->type==='commerce'?'#fdecea':'#e8f2fd'))) }}">
                                            @switch($bien->type)
                                                @case('villa')    <i class="bi bi-house-fill"     style="font-size:4rem;color:#17a876;opacity:.65"></i>@break
                                                @case('terrain')  <i class="bi bi-map-fill"       style="font-size:4rem;color:#e08c1a;opacity:.65"></i>@break
                                                @case('bureau')   <i class="bi bi-briefcase-fill" style="font-size:4rem;color:#6c5ce7;opacity:.65"></i>@break
                                                @case('commerce') <i class="bi bi-shop-window"    style="font-size:4rem;color:#c0392b;opacity:.65"></i>@break
                                                @default          <i class="bi bi-building-fill"  style="font-size:4rem;color:#1a6fc4;opacity:.65"></i>
                                            @endswitch
                                        </div>
                                    @endif

                                    {{-- Badge opération --}}
                                    <div style="position:absolute;top:12px;left:12px">
                            <span class="badge rounded-pill fw-bold"
                                  style="background:{{ $bien->operation==='location'?'#17a876':'#e08c1a' }};color:#fff;font-size:.7rem;padding:.3rem .75rem;box-shadow:0 2px 8px rgba(0,0,0,.2)">
                                {{ $bien->operation==='location' ? '🔑 Location' : '🏠 Vente' }}
                            </span>
                                    </div>

                                    {{-- Favori --}}
                                    @auth
                                        @if(auth()->user()->isClient())
                                            <div style="position:absolute;top:10px;right:10px">
                                                <button class="favori-btn d-flex align-items-center justify-content-center rounded-circle"
                                                        data-bien="{{ $bien->id }}"
                                                        data-url="{{ route('client.favoris.toggle', $bien) }}"
                                                        style="width:34px;height:34px;background:rgba(255,255,255,.92);border:none;box-shadow:0 2px 8px rgba(0,0,0,.15);cursor:pointer;transition:all .2s"
                                                        onmouseover="this.style.transform='scale(1.1)'"
                                                        onmouseout="this.style.transform='scale(1)'">
                                                    <i class="bi {{ $bien->isFavoriDe(auth()->id()) ? 'bi-heart-fill text-danger' : 'bi-heart' }}"
                                                       style="font-size:.85rem"></i>
                                                </button>
                                            </div>
                                        @endif
                                    @endauth

                                    <div class="card-body" style="padding:1rem 1.1rem .5rem">
                            <span class="badge rounded-pill mb-2"
                                  style="background:#e8f2fd;color:#1a6fc4;font-size:.68rem;font-weight:600;padding:.25rem .65rem">
                                {{ $bien->type_label }}
                            </span>
                                        <h5 class="fw-bold mb-1" style="font-size:.95rem;letter-spacing:-.01em;color:#1f2937">
                                            {{ Str::limit($bien->nom, 38) }}
                                        </h5>
                                        <p class="mb-1" style="font-size:.8rem;color:#6b7280">
                                            <i class="bi bi-geo-alt-fill me-1" style="color:#1a6fc4;font-size:.72rem"></i>
                                            {{ $bien->ville }}@if($bien->quartier), {{ $bien->quartier }}@endif
                                        </p>
                                        @if($bien->surface || $bien->chambres)
                                            <div class="d-flex gap-3 mb-2" style="font-size:.75rem;color:#9ca3af">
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
                                           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.82rem;transition:all .2s"
                                           onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(26,111,196,.4)'"
                                           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                                            Voir le détail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($biens->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $biens->appends(request()->query())->links() }}
                        </div>
                    @endif
                @endif

            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.favori-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const res = await fetch(btn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                const icon = btn.querySelector('i');
                icon.className = data.favori ? 'bi bi-heart-fill text-danger' : 'bi bi-heart';
                icon.style.fontSize = '.85rem';
            });
        });

        document.querySelectorAll('.op-btn input').forEach(radio => {
            radio.closest('label').addEventListener('click', function() {
                document.querySelectorAll('.op-btn').forEach(l => {
                    l.style.borderColor = '#e5e7eb';
                    l.style.background  = '#f9fafb';
                    l.style.color       = '#6b7280';
                });
                this.style.borderColor = '#1a6fc4';
                this.style.background  = '#e8f2fd';
                this.style.color       = '#1a6fc4';
            });
        });
    </script>
@endpush
