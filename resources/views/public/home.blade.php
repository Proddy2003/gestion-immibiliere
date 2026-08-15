@extends('layouts.app')
@section('title', 'Accueil')

@section('content')

    {{-- ════════════ HERO ════════════ --}}
    <section style="
    background:
        linear-gradient(135deg, rgba(13,40,80,.72) 0%, rgba(10,30,60,.62) 50%, rgba(5,60,40,.58) 100%),
        url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=1600&q=80') center/cover no-repeat;
    padding:5rem 0 4rem;
    position:relative;
    overflow:hidden;
    min-height:580px;
    display:flex;
    align-items:center">

        <div style="position:absolute;top:-100px;right:-100px;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.04),transparent 70%);pointer-events:none"></div>
        <div style="position:absolute;bottom:-100px;left:-100px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(23,168,118,.06),transparent 70%);pointer-events:none"></div>

        <div class="container w-100" style="position:relative;z-index:1">

            {{-- Texte --}}
            <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3 d-inline-block"
                  style="background:rgba(255,255,255,.15);color:#fff;font-size:.8rem;font-weight:600;border:1px solid rgba(255,255,255,.25);backdrop-filter:blur(10px)">
                <i class="bi bi-building-fill me-1" style="color:#7dd3fc"></i>JappoImmo — Gestion Immobilière
            </span>
                <h1 class="fw-bold mb-3"
                    style="font-size:clamp(2.2rem,4.5vw,3.5rem);line-height:1.1;letter-spacing:-.03em;color:#fff;text-shadow:0 2px 20px rgba(0,0,0,.3)">
                    Trouvez votre <span style="color:#7dd3fc">bien idéal</span><br>
                    en toute simplicité
                </h1>
                <p style="font-size:1.05rem;color:rgba(255,255,255,.82);max-width:480px;margin:0 auto;line-height:1.7">
                    Des centaines de biens à louer ou à acheter.<br>Centralisé, sécurisé, rapide.
                </p>
            </div>

            {{-- ══ BARRE DE RECHERCHE SUR UNE LIGNE ══ --}}
            <div class="mx-auto" style="max-width:780px;background:rgba(255,255,255,.97);border-radius:1rem;padding:1rem 1.25rem;box-shadow:0 24px 64px rgba(0,0,0,.35)">
                <form action="{{ route('biens.index') }}" method="GET">
                    <div class="row g-2 align-items-end">

                        {{-- Type --}}
                        <div class="col-md-3">
                            <label class="d-block mb-1" style="font-size:.68rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.07em">
                                <i class="bi bi-building me-1" style="color:#1a6fc4"></i>Type
                            </label>
                            <select name="type" class="form-select border-0 rounded-3"
                                    style="background:#f3f4f6;font-size:.875rem;height:42px;font-weight:500">
                                <option value="">Tous les types</option>
                                <option value="appartement">Appartement</option>
                                <option value="villa">Villa</option>
                                <option value="terrain">Terrain</option>
                                <option value="commerce">Commerce</option>
                                <option value="bureau">Bureau</option>
                            </select>
                        </div>

                        {{-- Localisation --}}
                        <div class="col-md-4">
                            <label class="d-block mb-1" style="font-size:.68rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.07em">
                                <i class="bi bi-geo-alt me-1" style="color:#1a6fc4"></i>Localisation
                            </label>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="background:#f3f4f6;height:42px">
                                <i class="bi bi-search me-2" style="color:#9ca3af;font-size:.85rem;flex-shrink:0"></i>
                                <input type="text" name="q" class="border-0 bg-transparent w-100"
                                       style="font-size:.875rem;outline:none;color:#374151;font-weight:500"
                                       placeholder="Ville, quartier..." />
                            </div>
                        </div>

                        {{-- Opération --}}
                        <div class="col-md-2">
                            <label class="d-block mb-1" style="font-size:.68rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.07em">
                                <i class="bi bi-tag me-1" style="color:#1a6fc4"></i>Opération
                            </label>
                            <select name="operation" class="form-select border-0 rounded-3"
                                    style="background:#f3f4f6;font-size:.875rem;height:42px;font-weight:500">
                                <option value="">Tous</option>
                                <option value="location">Location</option>
                                <option value="vente">Vente</option>
                            </select>
                        </div>

                        {{-- Bouton --}}
                        <div class="col-md-3">
                            <button type="submit" class="btn w-100 rounded-3 fw-bold"
                                    style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:42px;font-size:.9rem;box-shadow:0 4px 16px rgba(26,111,196,.4);transition:all .2s"
                                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(26,111,196,.5)'"
                                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(26,111,196,.4)'">
                                <i class="bi bi-search me-1"></i>Rechercher
                            </button>
                        </div>

                    </div>
                </form>
            </div>

            {{-- Tags rapides --}}
            <div class="text-center mt-4 d-flex gap-2 justify-content-center flex-wrap">
            <span style="font-size:.82rem;color:rgba(255,255,255,.65);font-weight:500">
                <i class="bi bi-lightning-charge-fill me-1" style="color:#fbbf24"></i>Populaires :
            </span>
                @foreach(['Dakar','Thiès','Appartement','Villa','Terrain','Saly','Mermoz'] as $tag)
                    <a href="{{ route('biens.index', ['q' => $tag]) }}" class="text-decoration-none"
                       style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25);font-size:.78rem;font-weight:600;padding:.28rem .875rem;border-radius:50px;transition:all .2s"
                       onmouseover="this.style.background='rgba(255,255,255,.28)';this.style.transform='translateY(-1px)'"
                       onmouseout="this.style.background='rgba(255,255,255,.12)';this.style.transform='translateY(0)'">
                        {{ $tag }}
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    {{-- ════════════ STATS ════════════ --}}
    <section style="background:#fff;border-bottom:1px solid #e5e7eb;padding:1.25rem 0">
        <div class="container">
            <div class="row text-center g-0">
                @foreach([
                    [$stats['biens_disponibles'],'#1a6fc4','bi-buildings','Biens disponibles'],
                    [$stats['clients_inscrits'],'#17a876','bi-people-fill','Clients inscrits'],
                    [$stats['transactions'],'#e08c1a','bi-check-circle-fill','Transactions conclues'],
                    [$stats['agents'],'#6c5ce7','bi-person-badge-fill','Agents actifs'],
                ] as [$val,$color,$icon,$label])
                    <div class="col py-2 {{ !$loop->first ? 'border-start' : '' }}">
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                            <i class="bi {{ $icon }}" style="font-size:1.1rem;color:{{ $color }}"></i>
                            <span style="font-size:1.85rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.03em">
                        {{ number_format($val) }}
                    </span>
                        </div>
                        <div class="text-muted" style="font-size:.82rem;font-weight:500">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ════════════ CATÉGORIES ════════════ --}}
    <section style="padding:4rem 0;background:#f8f9fb">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2" style="font-size:1.6rem;letter-spacing:-.03em">Rechercher par catégorie</h2>
                <p class="text-muted mb-0" style="font-size:.9rem">Trouvez le bien qui correspond à votre projet</p>
            </div>
            <div class="row g-3 justify-content-center">
                @foreach([
                    ['appartement','bi-building-fill','#e8f2fd','#1a6fc4','Appartements'],
                    ['villa','bi-house-fill','#e0f7ef','#17a876','Villas'],
                    ['terrain','bi-map-fill','#fef3dc','#e08c1a','Terrains'],
                    ['commerce','bi-shop-window','#fdecea','#c0392b','Commerces'],
                    ['bureau','bi-briefcase-fill','#f0effe','#6c5ce7','Bureaux'],
                ] as [$type,$icon,$bg,$color,$label])
                    <div class="col-6 col-md-4 col-lg">
                        <a href="{{ route('biens.index', ['type' => $type]) }}"
                           class="d-block text-center text-decoration-none p-4 rounded-3 h-100"
                           style="background:#fff;border:1.5px solid #e5e7eb;transition:all .25s;color:inherit;box-shadow:0 1px 4px rgba(0,0,0,.04)"
                           onmouseover="this.style.borderColor='{{ $color }}';this.style.background='{{ $bg }}';this.style.transform='translateY(-5px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,.1)'"
                           onmouseout="this.style.borderColor='#e5e7eb';this.style.background='#fff';this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)'">
                            <div class="d-flex align-items-center justify-content-center rounded-3 mx-auto mb-3"
                                 style="width:56px;height:56px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:1.5rem;color:{{ $color }}"></i>
                            </div>
                            <div class="fw-bold mb-1" style="font-size:.95rem;color:#1f2937">{{ $label }}</div>
                            <div class="text-muted" style="font-size:.78rem">
                                {{ $parType[$type] ?? 0 }} annonce{{ ($parType[$type] ?? 0) > 1 ? 's' : '' }}
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ════════════ ANNONCES RÉCENTES ════════════ --}}
    <section style="background:#fff;padding:4rem 0">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1" style="font-size:1.6rem;letter-spacing:-.03em">Annonces récentes</h2>
                    <p class="text-muted mb-0" style="font-size:.875rem">Les derniers biens ajoutés sur JappoImmo</p>
                </div>
                <a href="{{ route('biens.index') }}"
                   class="btn btn-outline-primary btn-sm rounded-3 fw-semibold d-flex align-items-center gap-1 px-3">
                    Voir tout <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="row g-3">
                @forelse($biensRecents as $bien)
                    <div class="col-sm-6 col-lg-4">
                        <div class="card bien-card h-100" style="position:relative;overflow:hidden">
                            @if($bien->images->isNotEmpty())
                                <img src="{{ $bien->image_principale }}" class="card-img-top" alt="{{ $bien->nom }}"
                                     style="height:210px;object-fit:cover" />
                            @else
                                <div class="d-flex align-items-center justify-content-center"
                                     style="height:210px;background:{{ $bien->type==='villa'?'#e0f7ef':($bien->type==='terrain'?'#fef3dc':($bien->type==='bureau'?'#f0effe':($bien->type==='commerce'?'#fdecea':'#e8f2fd'))) }}">
                                    @switch($bien->type)
                                        @case('villa')    <i class="bi bi-house-fill"     style="font-size:4rem;color:#17a876;opacity:.65"></i>@break
                                        @case('terrain')  <i class="bi bi-map-fill"       style="font-size:4rem;color:#e08c1a;opacity:.65"></i>@break
                                        @case('bureau')   <i class="bi bi-briefcase-fill" style="font-size:4rem;color:#6c5ce7;opacity:.65"></i>@break
                                        @case('commerce') <i class="bi bi-shop-window"    style="font-size:4rem;color:#c0392b;opacity:.65"></i>@break
                                        @default          <i class="bi bi-building-fill"  style="font-size:4rem;color:#1a6fc4;opacity:.65"></i>
                                    @endswitch
                                </div>
                            @endif

                            <div style="position:absolute;top:12px;left:12px">
                        <span class="badge rounded-pill fw-bold"
                              style="background:{{ $bien->operation==='location'?'#17a876':'#e08c1a' }};color:#fff;font-size:.7rem;padding:.3rem .75rem;box-shadow:0 2px 8px rgba(0,0,0,.2)">
                            {{ $bien->operation==='location' ? '🔑 Location' : '🏠 Vente' }}
                        </span>
                            </div>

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
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-building" style="font-size:3rem;color:#d1d5db;display:block;margin-bottom:1rem"></i>
                        <p class="fw-semibold" style="color:#6b7280">Aucune annonce disponible.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ════════════ CTA ════════════ --}}
    @guest
        <section style="background:linear-gradient(135deg,#0d2840 0%,#1a6fc4 50%,#17a876 100%);padding:5rem 0;position:relative;overflow:hidden">
            <div style="position:absolute;top:-80px;right:-80px;width:350px;height:350px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
            <div style="position:absolute;bottom:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
            <div class="container text-center text-white" style="position:relative;z-index:1">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-4"
                     style="width:72px;height:72px;background:rgba(255,255,255,.15);border:2px solid rgba(255,255,255,.2)">
                    <i class="bi bi-building-fill" style="font-size:2rem"></i>
                </div>
                <h2 class="fw-bold mb-3" style="font-size:2rem;letter-spacing:-.03em">
                    Vous avez un bien à louer ou à vendre ?
                </h2>
                <p class="mb-4" style="opacity:.82;font-size:1rem;max-width:450px;margin:0 auto 2rem;line-height:1.7">
                    Créez votre compte propriétaire gratuitement et publiez vos annonces en quelques minutes.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('register') }}"
                       class="btn btn-light fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2"
                       style="color:#1a6fc4;font-size:.9rem;transition:all .2s"
                       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.3)'"
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-person-plus-fill"></i>Créer mon compte
                    </a>
                    <a href="{{ route('biens.index') }}"
                       class="btn fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2"
                       style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.35);font-size:.9rem;transition:all .2s"
                       onmouseover="this.style.background='rgba(255,255,255,.22)';this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='rgba(255,255,255,.12)';this.style.transform='translateY(0)'">
                        <i class="bi bi-buildings"></i>Voir les annonces
                    </a>
                </div>
            </div>
        </section>
    @endguest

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
    </script>
@endpush
