@extends('layouts.app')
@section('title', $bien->nom)

@section('content')

    {{-- ════════════ FIL D'ARIANE ════════════ --}}
    <div style="background:#fff;border-bottom:1px solid #e5e7eb;padding:.75rem 0">
        <div class="container">
            <nav style="font-size:.82rem">
                <a href="{{ route('home') }}" style="color:#6b7280;text-decoration:none"
                   onmouseover="this.style.color='#1a6fc4'" onmouseout="this.style.color='#6b7280'">
                    <i class="bi bi-house me-1"></i>Accueil
                </a>
                <span class="mx-2" style="color:#d1d5db">/</span>
                <a href="{{ route('biens.index') }}" style="color:#6b7280;text-decoration:none"
                   onmouseover="this.style.color='#1a6fc4'" onmouseout="this.style.color='#6b7280'">
                    Annonces
                </a>
                <span class="mx-2" style="color:#d1d5db">/</span>
                <span style="color:#1a6fc4;font-weight:600">{{ Str::limit($bien->nom, 40) }}</span>
            </nav>
        </div>
    </div>

    <div class="container py-4">
        <div class="row g-4">

            {{-- ════════════ COLONNE GAUCHE ════════════ --}}
            <div class="col-lg-8">

                {{-- ── Galerie photos ── --}}
                <div class="mb-4">
                    @if($bien->images->isNotEmpty())
                        {{-- Image principale --}}
                        <div class="position-relative mb-2 rounded-3 overflow-hidden"
                             style="height:400px;background:#f3f4f6">
                            <img src="{{ $bien->images->first()->url }}"
                                 id="mainImg"
                                 class="w-100 h-100"
                                 style="object-fit:cover;cursor:zoom-in;transition:transform .3s"
                                 alt="{{ $bien->nom }}"
                                 onmouseover="this.style.transform='scale(1.02)'"
                                 onmouseout="this.style.transform='scale(1)'" />
                            {{-- Badge opération --}}
                            <div style="position:absolute;top:16px;left:16px">
                            <span class="badge rounded-pill fw-bold"
                                  style="background:{{ $bien->operation==='location'?'#17a876':'#e08c1a' }};color:#fff;font-size:.8rem;padding:.4rem .875rem;box-shadow:0 2px 8px rgba(0,0,0,.2)">
                                {{ $bien->operation==='location' ? '🔑 Location' : '🏠 Vente' }}
                            </span>
                            </div>
                            {{-- Référence --}}
                            <div style="position:absolute;top:16px;right:16px">
                            <span class="badge rounded-pill"
                                  style="background:rgba(0,0,0,.5);color:#fff;font-size:.72rem;padding:.3rem .75rem;backdrop-filter:blur(8px)">
                                <i class="bi bi-hash me-1"></i>{{ $bien->reference }}
                            </span>
                            </div>
                        </div>
                        {{-- Miniatures --}}
                        @if($bien->images->count() > 1)
                            <div class="d-flex gap-2 overflow-auto pb-1">
                                @foreach($bien->images as $img)
                                    <img src="{{ $img->url }}"
                                         class="rounded-2 flex-shrink-0 gallery-thumb {{ $loop->first ? 'active' : '' }}"
                                         style="width:80px;height:60px;object-fit:cover;cursor:pointer;border:2px solid {{ $loop->first ? '#1a6fc4' : 'transparent' }};opacity:{{ $loop->first ? '1' : '.65' }};transition:all .2s"
                                         onclick="setMainImg(this, '{{ $img->url }}')"
                                         alt="" />
                                @endforeach
                            </div>
                        @endif
                    @else
                        {{-- Placeholder --}}
                        <div class="d-flex align-items-center justify-content-center rounded-3"
                             style="height:400px;background:{{ $bien->type==='villa'?'#e0f7ef':($bien->type==='terrain'?'#fef3dc':($bien->type==='bureau'?'#f0effe':'#e8f2fd')) }}">
                            @switch($bien->type)
                                @case('villa')    <i class="bi bi-house-fill"     style="font-size:6rem;color:#17a876;opacity:.5"></i>@break
                                @case('terrain')  <i class="bi bi-map-fill"       style="font-size:6rem;color:#e08c1a;opacity:.5"></i>@break
                                @case('bureau')   <i class="bi bi-briefcase-fill" style="font-size:6rem;color:#6c5ce7;opacity:.5"></i>@break
                                @default          <i class="bi bi-building-fill"  style="font-size:6rem;color:#1a6fc4;opacity:.5"></i>
                            @endswitch
                        </div>
                    @endif
                </div>

                {{-- ── Titre et infos principales ── --}}
                <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <div class="d-flex gap-2 mb-2">
                            <span class="badge rounded-pill"
                                  style="background:#e8f2fd;color:#1a6fc4;font-size:.72rem;font-weight:600;padding:.28rem .65rem">
                                {{ $bien->type_label }}
                            </span>
                                <span class="badge-{{ $bien->statut==='libre'?'libre':($bien->statut==='sous_compromis'?'compromis':'vendu') }}">
                                {{ $bien->statut_label }}
                            </span>
                            </div>
                            <h1 class="fw-bold mb-1" style="font-size:1.5rem;letter-spacing:-.02em;color:#1f2937">
                                {{ $bien->nom }}
                            </h1>
                            <p class="mb-0" style="font-size:.875rem;color:#6b7280">
                                <i class="bi bi-geo-alt-fill me-1" style="color:#1a6fc4;font-size:.8rem"></i>
                                {{ $bien->adresse ? $bien->adresse.', ' : '' }}{{ $bien->quartier ? $bien->quartier.', ' : '' }}{{ $bien->ville }}
                                @if($bien->region), {{ $bien->region }}@endif
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold" style="font-size:1.6rem;color:#1a6fc4;letter-spacing:-.02em;line-height:1">
                                {{ $bien->prix_label }}
                            </div>
                            @if($bien->prix_negociable)
                                <span class="badge rounded-pill mt-1"
                                      style="background:#dcfce7;color:#166534;font-size:.68rem;font-weight:600">
                            Prix négociable
                        </span>
                            @endif
                        </div>
                    </div>

                    {{-- Caractéristiques rapides --}}
                    <div class="d-flex flex-wrap gap-2">
                        @if($bien->surface)
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                 style="background:#f8f9fb;border:1.5px solid #e5e7eb">
                                <i class="bi bi-arrows-angle-expand" style="color:#1a6fc4;font-size:.85rem"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:.9rem;color:#1f2937">{{ $bien->surface }} m²</div>
                                    <div style="font-size:.68rem;color:#9ca3af">Surface</div>
                                </div>
                            </div>
                        @endif
                        @if($bien->chambres)
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                 style="background:#f8f9fb;border:1.5px solid #e5e7eb">
                                <i class="bi bi-door-open" style="color:#17a876;font-size:.85rem"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:.9rem;color:#1f2937">{{ $bien->chambres }}</div>
                                    <div style="font-size:.68rem;color:#9ca3af">Chambres</div>
                                </div>
                            </div>
                        @endif
                        @if($bien->salles_bain)
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                 style="background:#f8f9fb;border:1.5px solid #e5e7eb">
                                <i class="bi bi-droplet" style="color:#0ea5e9;font-size:.85rem"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:.9rem;color:#1f2937">{{ $bien->salles_bain }}</div>
                                    <div style="font-size:.68rem;color:#9ca3af">Salle(s) de bain</div>
                                </div>
                            </div>
                        @endif
                        @if($bien->etage !== null)
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                 style="background:#f8f9fb;border:1.5px solid #e5e7eb">
                                <i class="bi bi-building" style="color:#6c5ce7;font-size:.85rem"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:.9rem;color:#1f2937">
                                        {{ $bien->etage === 0 ? 'RDC' : $bien->etage.'ème' }}
                                    </div>
                                    <div style="font-size:.68rem;color:#9ca3af">Étage</div>
                                </div>
                            </div>
                        @endif
                        @if($bien->parking)
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                 style="background:#f8f9fb;border:1.5px solid #e5e7eb">
                                <i class="bi bi-car-front" style="color:#e08c1a;font-size:.85rem"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:.9rem;color:#1f2937">Parking</div>
                                    <div style="font-size:.68rem;color:#9ca3af">Inclus</div>
                                </div>
                            </div>
                        @endif
                        @if($bien->meuble)
                            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
                                 style="background:#f8f9fb;border:1.5px solid #e5e7eb">
                                <i class="bi bi-lamp" style="color:#c0392b;font-size:.85rem"></i>
                                <div>
                                    <div class="fw-bold" style="font-size:.9rem;color:#1f2937">Meublé</div>
                                    <div style="font-size:.68rem;color:#9ca3af">Inclus</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- ── Description ── --}}
                @if($bien->description)
                    <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                        <h4 class="fw-bold mb-3" style="font-size:1rem;color:#1f2937;letter-spacing:-.01em">
                            <i class="bi bi-file-text-fill me-2" style="color:#1a6fc4"></i>Description
                        </h4>
                        <p style="font-size:.9rem;color:#4b5563;line-height:1.8;margin-bottom:0;white-space:pre-line">
                            {{ $bien->description }}
                        </p>
                    </div>
                @endif

                {{-- ── Équipements / Commodités ── --}}
                @if($bien->equipements && count($bien->equipements) > 0)
                    <div class="p-4 rounded-3 mb-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                        <h4 class="fw-bold mb-3" style="font-size:1rem;color:#1f2937;letter-spacing:-.01em">
                            <i class="bi bi-check2-all me-2" style="color:#17a876"></i>Équipements et commodités
                        </h4>
                        <div class="row g-2">
                            @foreach($bien->equipements as $equip)
                                <div class="col-6 col-md-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-check-circle-fill flex-shrink-0" style="color:#17a876;font-size:.8rem"></i>
                                        <span style="font-size:.875rem;color:#374151">{{ $equip }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

            {{-- ════════════ COLONNE DROITE ════════════ --}}
            <div class="col-lg-4">
                <div style="position:sticky;top:80px">

                    {{-- ── Prix ── --}}
                    <div class="p-4 rounded-3 mb-3 text-center"
                         style="background:linear-gradient(135deg,#e8f2fd,#e0f7ef);border:1.5px solid #bfdbfe">
                        <div class="fw-bold mb-1" style="font-size:2rem;color:#1a6fc4;letter-spacing:-.03em;line-height:1">
                            {{ $bien->prix_label }}
                        </div>
                        <div style="font-size:.82rem;color:#6b7280">
                            Référence : <strong style="color:#1f2937">{{ $bien->reference }}</strong>
                        </div>
                    </div>

                    {{-- ── Formulaire visite ── --}}
                    @if($bien->statut === 'libre')
                        <div class="p-4 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 2px 8px rgba(0,0,0,.06)">
                            <h5 class="fw-bold mb-3" style="font-size:.95rem;color:#1f2937">
                                <i class="bi bi-calendar-check-fill me-2" style="color:#1a6fc4"></i>
                                Demander une visite
                            </h5>

                            @auth
                                @if(auth()->user()->isClient())
                                    <form action="{{ route('client.visites.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="bien_id" value="{{ $bien->id }}" />

                                        <div class="mb-3">
                                            <label class="d-block mb-1" style="font-size:.78rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
                                                Date souhaitée
                                            </label>
                                            <div class="d-flex align-items-center rounded-3 px-3"
                                                 style="border:1.5px solid #e5e7eb;height:44px;transition:all .2s"
                                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                                <i class="bi bi-calendar3 me-2" style="color:#9ca3af;font-size:.85rem;flex-shrink:0"></i>
                                                <input type="date" name="date_visite"
                                                       class="border-0 w-100 bg-transparent"
                                                       style="font-size:.875rem;outline:none;color:#1f2937"
                                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                       required />
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="d-block mb-1" style="font-size:.78rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
                                                Heure souhaitée
                                            </label>
                                            <div class="d-flex align-items-center rounded-3 px-3"
                                                 style="border:1.5px solid #e5e7eb;height:44px;transition:all .2s"
                                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                                <i class="bi bi-clock me-2" style="color:#9ca3af;font-size:.85rem;flex-shrink:0"></i>
                                                <select name="heure_visite" class="border-0 w-100 bg-transparent"
                                                        style="font-size:.875rem;outline:none;color:#1f2937">
                                                    @foreach(['08:00','09:00','10:00','11:00','14:00','15:00','16:00','17:00'] as $h)
                                                        <option value="{{ $h }}">{{ $h }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="d-block mb-1" style="font-size:.78rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
                                                Message (optionnel)
                                            </label>
                                            <div class="rounded-3 px-3 py-2"
                                                 style="border:1.5px solid #e5e7eb;transition:all .2s"
                                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                <textarea name="notes" class="border-0 w-100 bg-transparent"
                                          style="font-size:.855rem;outline:none;color:#1f2937;resize:none;height:70px"
                                          placeholder="Précisions sur votre demande..."></textarea>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn w-100 rounded-3 fw-bold"
                                                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:46px;font-size:.9rem;box-shadow:0 4px 12px rgba(26,111,196,.35);transition:all .2s"
                                                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 20px rgba(26,111,196,.5)'"
                                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 12px rgba(26,111,196,.35)'">
                                            <i class="bi bi-calendar-check-fill me-2"></i>Demander une visite
                                        </button>
                                    </form>
                                @else
                                    <div class="text-center py-3">
                                        <i class="bi bi-person-x" style="font-size:2rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                                        <p style="font-size:.875rem;color:#6b7280;margin-bottom:1rem">
                                            Seuls les clients peuvent demander une visite.
                                        </p>
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-3">
                                    <i class="bi bi-lock-fill" style="font-size:2rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                                    <p style="font-size:.875rem;color:#6b7280;margin-bottom:1rem">
                                        Connectez-vous pour demander une visite.
                                    </p>
                                    <a href="{{ route('login') }}"
                                       class="btn w-100 rounded-3 fw-bold"
                                       style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:44px;font-size:.875rem">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                    </a>
                                    <a href="{{ route('register') }}"
                                       class="btn w-100 rounded-3 fw-semibold mt-2"
                                       style="background:#f3f4f6;color:#374151;border:none;height:40px;font-size:.855rem">
                                        Créer un compte gratuit
                                    </a>
                                </div>
                            @endauth
                        </div>
                    @endif

                    {{-- ── Partager / Favori ── --}}
                    <div class="d-flex gap-2">
                        @auth
                            @if(auth()->user()->isClient())
                                <button class="btn flex-fill rounded-3 fw-semibold favori-btn"
                                        data-bien="{{ $bien->id }}"
                                        data-url="{{ route('client.favoris.toggle', $bien) }}"
                                        style="background:#fff;border:1.5px solid #e5e7eb;color:#374151;font-size:.845rem;height:42px;transition:all .2s"
                                        onmouseover="this.style.borderColor='#ef4444';this.style.color='#ef4444'"
                                        onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#374151'">
                                    <i class="bi {{ $bien->isFavoriDe(auth()->id()) ? 'bi-heart-fill text-danger' : 'bi-heart' }} me-1"></i>
                                    Favori
                                </button>
                            @endif
                        @endauth
                        <button onclick="navigator.share ? navigator.share({title:'{{ $bien->nom }}',url:window.location.href}) : copyLink()"
                                class="btn flex-fill rounded-3 fw-semibold"
                                style="background:#fff;border:1.5px solid #e5e7eb;color:#374151;font-size:.845rem;height:42px;transition:all .2s"
                                onmouseover="this.style.borderColor='#1a6fc4';this.style.color='#1a6fc4'"
                                onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#374151'">
                            <i class="bi bi-share me-1"></i>Partager
                        </button>
                    </div>

                </div>
            </div>

        </div>

        {{-- ════════════ BIENS SIMILAIRES ════════════ --}}
        @if($biensSimilaires && $biensSimilaires->count() > 0)
            <div class="mt-5">
                <h3 class="fw-bold mb-4" style="font-size:1.3rem;letter-spacing:-.02em;color:#1f2937">
                    <i class="bi bi-buildings me-2" style="color:#1a6fc4"></i>Biens similaires
                </h3>
                <div class="row g-3">
                    @foreach($biensSimilaires->take(3) as $similaire)
                        <div class="col-md-4">
                            <div class="card bien-card h-100" style="position:relative;overflow:hidden">
                                @if($similaire->images->isNotEmpty())
                                    <img src="{{ $similaire->image_principale }}" class="card-img-top"
                                         style="height:170px;object-fit:cover" alt="{{ $similaire->nom }}" />
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                         style="height:170px;background:#e8f2fd">
                                        <i class="bi bi-building-fill" style="font-size:3rem;color:#1a6fc4;opacity:.5"></i>
                                    </div>
                                @endif
                                <div style="position:absolute;top:10px;left:10px">
                        <span class="badge rounded-pill fw-bold"
                              style="background:{{ $similaire->operation==='location'?'#17a876':'#e08c1a' }};color:#fff;font-size:.68rem;padding:.25rem .6rem">
                            {{ $similaire->operation==='location' ? 'Location' : 'Vente' }}
                        </span>
                                </div>
                                <div class="card-body" style="padding:.875rem 1rem .5rem">
                                    <h6 class="fw-bold mb-1" style="font-size:.875rem;color:#1f2937">
                                        {{ Str::limit($similaire->nom, 35) }}
                                    </h6>
                                    <p class="mb-1" style="font-size:.78rem;color:#6b7280">
                                        <i class="bi bi-geo-alt-fill me-1" style="color:#1a6fc4;font-size:.68rem"></i>
                                        {{ $similaire->ville }}
                                    </p>
                                    <div class="fw-bold" style="color:#1a6fc4;font-size:.95rem">{{ $similaire->prix_label }}</div>
                                </div>
                                <div class="card-footer d-flex justify-content-end"
                                     style="background:transparent;border-top:1px solid #f3f4f6;padding:.5rem 1rem">
                                    <a href="{{ route('biens.show', $similaire) }}"
                                       class="btn btn-sm rounded-3 fw-semibold px-3"
                                       style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.78rem">
                                        Voir le détail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    {{-- ════════════ LOCALISATION GOOGLE MAPS ════════════ --}}
    <div class="container mt-4 mb-4">
        <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
            <h4 class="fw-bold mb-3" style="font-size:1rem;color:#1f2937;letter-spacing:-.01em">
                <i class="bi bi-geo-alt-fill me-2" style="color:#1a6fc4"></i>Localisation
            </h4>
            <p class="text-muted mb-3" style="font-size:.875rem">
                <i class="bi bi-map me-1"></i>
                {{ $bien->adresse ? $bien->adresse.', ' : '' }}{{ $bien->quartier ? $bien->quartier.', ' : '' }}{{ $bien->ville }}
            </p>
            {{-- OpenStreetMap Embed (100% gratuit, sans clé) --}}
            <div class="rounded-3 overflow-hidden position-relative" style="height:350px;border:1.5px solid #e5e7eb" id="mapContainer">
                <div id="mapLoading" class="d-flex align-items-center justify-content-center h-100"
                     style="background:#f8f9fb;position:absolute;inset:0;z-index:2">
                    <div class="text-center">
                        <i class="bi bi-map" style="font-size:2.5rem;color:#9ca3af;display:block;margin-bottom:.5rem"></i>
                        <p class="text-muted mb-0" style="font-size:.875rem">Chargement de la carte...</p>
                    </div>
                </div>
                <iframe
                    id="osmMap"
                    width="100%"
                    height="100%"
                    frameborder="0"
                    style="border:0;display:none"
                    loading="lazy"
                    allowfullscreen
                    src="https://www.openstreetmap.org/export/embed.html?bbox=-17.5467%2C14.5928%2C-17.3467%2C14.7928&layer=mapnik&marker=14.6928%2C-17.4467"
                    data-ville="{{ $bien->ville }}"
                    data-quartier="{{ $bien->quartier ?? '' }}"
                    data-adresse="{{ $bien->adresse ?? '' }}"
                    onload="showMap(this)">
                </iframe>
            </div>
            {{-- Lien ouvrir dans Google Maps --}}
            <div class="mt-3 d-flex gap-2">
                <a id="osmLink"
                   href="https://www.openstreetmap.org/?mlat=14.6928&mlon=-17.4467#map=16/14.6928/-17.4467"
                   target="_blank"
                   class="btn btn-sm rounded-3 fw-semibold d-flex align-items-center gap-2"
                   style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.82rem;transition:all .2s"
                   onmouseover="this.style.background='#1a6fc4';this.style.color='#fff'"
                   onmouseout="this.style.background='#e8f2fd';this.style.color='#1a6fc4'">
                    <i class="bi bi-map"></i>Voir sur OpenStreetMap
                </a>
                <a id="osmDir"
                   href="https://www.openstreetmap.org/directions?to=14.6928%2C-17.4467"
                   target="_blank"
                   class="btn btn-sm rounded-3 fw-semibold d-flex align-items-center gap-2"
                   style="background:#e0f7ef;color:#17a876;border:none;font-size:.82rem;transition:all .2s"
                   onmouseover="this.style.background='#17a876';this.style.color='#fff'"
                   onmouseout="this.style.background='#e0f7ef';this.style.color='#17a876'">
                    <i class="bi bi-signpost-2"></i>Itinéraire
                </a>
            </div>
        </div>
    </div>


@endsection

@push('scripts')
    <script>
        // Changer image principale
        function setMainImg(thumb, url) {
            document.getElementById('mainImg').src = url;
            document.querySelectorAll('.gallery-thumb').forEach(t => {
                t.style.border = '2px solid transparent';
                t.style.opacity = '.65';
            });
            thumb.style.border = '2px solid #1a6fc4';
            thumb.style.opacity = '1';
        }

        // Copier le lien
        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Lien copié !');
            });
        }

        // Favori AJAX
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
                icon.className = (data.favori ? 'bi bi-heart-fill text-danger' : 'bi bi-heart') + ' me-1';
            });
        });

        // ── OpenStreetMap géocodage ──
        function showMap(iframe) {
            const ville    = iframe.dataset.ville || '';
            const quartier = iframe.dataset.quartier || '';
            const adresse  = iframe.dataset.adresse || '';
            const query    = encodeURIComponent([adresse, quartier, ville, 'Sénégal'].filter(Boolean).join(', '));

            // Géocodage via Nominatim (gratuit)
            fetch(`https://nominatim.openstreetmap.org/search?q=${query}&format=json&limit=1`)
                .then(r => r.json())
                .then(data => {
                    const loading = document.getElementById('mapLoading');
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        const delta = 0.02;
                        const bbox = `${lon-delta}%2C${lat-delta}%2C${lon+delta}%2C${lat+delta}`;
                        iframe.src = `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${lat}%2C${lon}`;

                        // Mettre à jour le lien
                        const link = document.getElementById('osmLink');
                        if (link) link.href = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lon}#map=16/${lat}/${lon}`;
                        const dir = document.getElementById('osmDir');
                        if (dir) dir.href = `https://www.openstreetmap.org/directions?to=${lat}%2C${lon}`;
                    }
                    iframe.style.display = 'block';
                    if (loading) loading.style.display = 'none';
                })
                .catch(() => {
                    // Fallback : Dakar centre
                    iframe.src = 'https://www.openstreetmap.org/export/embed.html?bbox=-17.5467%2C14.5928%2C-17.3467%2C14.7928&layer=mapnik&marker=14.6928%2C-17.4467';
                    iframe.style.display = 'block';
                    const loading = document.getElementById('mapLoading');
                    if (loading) loading.style.display = 'none';
                });
        }

    </script>
@endpush
{{-- Cette ligne ne sera pas ajoutée, on va réécrire le fichier --}}
