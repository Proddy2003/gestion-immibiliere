@extends('layouts.app')
@section('title', 'À propos')

@section('content')

    {{-- ════════════ HERO ════════════ --}}
    <section style="
    background:
        linear-gradient(135deg, rgba(13,40,80,.80) 0%, rgba(5,60,40,.70) 100%),
        url('https://images.unsplash.com/photo-1486325212027-8081e485255e?w=1600&q=80') center/cover no-repeat;
    padding:5rem 0 4rem;position:relative;overflow:hidden;min-height:420px;display:flex;align-items:center">

        <div style="position:absolute;inset:0;pointer-events:none">
            <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.04)"></div>
            <div style="position:absolute;bottom:-60px;left:-60px;width:250px;height:250px;border-radius:50%;background:rgba(23,168,118,.06)"></div>
        </div>

        <div class="container text-center" style="position:relative;z-index:1">
        <span class="badge rounded-pill px-3 py-2 mb-3 d-inline-block"
              style="background:rgba(255,255,255,.15);color:#fff;font-size:.78rem;font-weight:600;border:1px solid rgba(255,255,255,.2)">
            <i class="bi bi-info-circle-fill me-1" style="color:#7dd3fc"></i>À propos de nous
        </span>
            <h1 class="fw-bold mb-3" style="font-size:clamp(2rem,4vw,3rem);color:#fff;letter-spacing:-.03em;text-shadow:0 2px 16px rgba(0,0,0,.3)">
                JappoImmo — Votre partenaire<br>immobilier de confiance
            </h1>
            <p style="font-size:1rem;color:rgba(255,255,255,.8);max-width:560px;margin:0 auto;line-height:1.7">
                Une plateforme moderne et transparente pour la gestion immobilière au Sénégal, développée par les étudiants de l'Institut Supérieur d'Informatique.
            </p>
            <div class="d-flex gap-3 justify-content-center mt-4 flex-wrap">
                <a href="{{ route('biens.index') }}"
                   class="btn fw-bold px-4 py-2 rounded-3"
                   style="background:#fff;color:#1a6fc4;font-size:.9rem;transition:all .2s"
                   onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.2)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    <i class="bi bi-buildings me-2"></i>Voir les annonces
                </a>
                <a href="{{ route('register') }}"
                   class="btn fw-bold px-4 py-2 rounded-3"
                   style="background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.35);font-size:.9rem;transition:all .2s"
                   onmouseover="this.style.background='rgba(255,255,255,.25)'"
                   onmouseout="this.style.background='rgba(255,255,255,.15)'">
                    <i class="bi bi-person-plus me-2"></i>Nous rejoindre
                </a>
            </div>
        </div>
    </section>

    {{-- ════════════ STATS ════════════ --}}
    <section style="background:#fff;border-bottom:1px solid #e5e7eb;padding:2rem 0">
        <div class="container">
            <div class="row g-0 text-center">
                @foreach([
                    ['5+','#1a6fc4','bi-buildings-fill','Biens disponibles'],
                    ['2+','#17a876','bi-people-fill','Clients satisfaits'],
                    ['1','#e08c1a','bi-person-badge-fill','Agent actif'],
                    ['100%','#6c5ce7','bi-shield-check-fill','Biens vérifiés'],
                ] as [$val,$color,$icon,$label])
                    <div class="col-6 col-md-3 py-3 {{ !$loop->first ? 'border-start' : '' }}">
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                            <i class="bi {{ $icon }}" style="font-size:1.25rem;color:{{ $color }}"></i>
                            <span style="font-size:2rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.03em">
                        {{ $val }}
                    </span>
                        </div>
                        <div class="text-muted" style="font-size:.82rem;font-weight:500">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ════════════ MISSION ════════════ --}}
    <section style="padding:5rem 0;background:#f8f9fb">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                <span class="badge rounded-pill px-3 py-2 mb-3 d-inline-block"
                      style="background:#e8f2fd;color:#1a6fc4;font-size:.78rem;font-weight:600">
                    <i class="bi bi-bullseye me-1"></i>Notre mission
                </span>
                    <h2 class="fw-bold mb-4" style="font-size:1.8rem;letter-spacing:-.03em;color:#1f2937">
                        Simplifier l'accès à<br>l'immobilier au Sénégal
                    </h2>
                    <p style="font-size:.95rem;color:#6b7280;line-height:1.8;margin-bottom:1.25rem">
                        JappoImmo a été conçu pour répondre à un besoin simple : rendre la recherche immobilière au Sénégal plus rapide, plus claire et plus fiable. Notre objectif est de créer une plateforme moderne, transparente et accessible pour connecter propriétaires, agents et clients immobiliers.
                    </p>
                    <p style="font-size:.95rem;color:#6b7280;line-height:1.8;margin-bottom:2rem">
                        Nous croyons que la recherche d'un bien immobilier doit être simple, sécurisée et rapide. C'est pourquoi nous avons développé un système complet de gestion des annonces, visites et transactions.
                    </p>
                    <div class="d-flex flex-column gap-3">
                        @foreach([
                            ['bi-check-circle-fill','#17a876','Annonces vérifiées et à jour'],
                            ['bi-check-circle-fill','#17a876','Interface simple et intuitive'],
                            ['bi-check-circle-fill','#17a876','Application mobile disponible'],
                            ['bi-check-circle-fill','#17a876','Support client réactif'],
                        ] as [$icon,$color,$text])
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi {{ $icon }} flex-shrink-0" style="font-size:1.1rem;color:{{ $color }}"></i>
                                <span style="font-size:.9rem;color:#374151;font-weight:500">{{ $text }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80"
                             class="rounded-3 w-100"
                             style="height:420px;object-fit:cover;box-shadow:0 20px 60px rgba(0,0,0,.15)"
                             alt="JappoImmo Mission" />
                        {{-- Badge flottant --}}
                        <div class="position-absolute p-3 rounded-3"
                             style="bottom:24px;left:-20px;background:#fff;box-shadow:0 8px 32px rgba(0,0,0,.12);min-width:180px">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:40px;height:40px;background:#e8f2fd">
                                    <i class="bi bi-award-fill" style="color:#1a6fc4;font-size:1.1rem"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="font-size:.875rem;color:#1f2937">Plateforme certifiée</div>
                                    <div style="font-size:.72rem;color:#9ca3af">Dakar — 2026</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ════════════ VALEURS ════════════ --}}
    <section style="padding:5rem 0;background:#fff">
        <div class="container">
            <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3 d-inline-block"
                  style="background:#e0f7ef;color:#17a876;font-size:.78rem;font-weight:600">
                <i class="bi bi-heart-fill me-1"></i>Nos valeurs
            </span>
                <h2 class="fw-bold mb-2" style="font-size:1.8rem;letter-spacing:-.03em;color:#1f2937">
                    Ce qui nous définit
                </h2>
                <p class="text-muted" style="font-size:.9rem;max-width:450px;margin:0 auto">
                    Des principes fondamentaux qui guident chaque décision
                </p>
            </div>
            <div class="row g-4">
                @foreach([
                    ['bi-shield-check-fill','#e8f2fd','#1a6fc4','Transparence','Toutes nos annonces sont vérifiées et validées par notre équipe avant publication.'],
                    ['bi-lightning-charge-fill','#e0f7ef','#17a876','Rapidité','Trouvez le bien idéal en quelques minutes grâce à nos filtres avancés.'],
                    ['bi-people-fill','#f0effe','#6c5ce7','Proximité','Une équipe locale qui connaît le marché immobilier sénégalais.'],
                    ['bi-lock-fill','#dcfce7','#166534','Sécurité','Vos données personnelles sont protégées et vos transactions sécurisées.'],
                    ['bi-phone-fill','#fef3dc','#e08c1a','Mobilité','Application mobile pour gérer vos biens et visites depuis votre téléphone.'],
                    ['bi-star-fill','#fdecea','#c0392b','Excellence','Un service premium accessible à tous les Sénégalais.'],
                ] as [$icon,$bg,$color,$title,$desc])
                    <div class="col-md-6 col-lg-4">
                        <div class="p-4 rounded-3 h-100"
                             style="background:#f8f9fb;border:1.5px solid #e5e7eb;transition:all .25s"
                             onmouseover="this.style.borderColor='{{ $color }}';this.style.background='{{ $bg }}';this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,.08)'"
                             onmouseout="this.style.borderColor='#e5e7eb';this.style.background='#f8f9fb';this.style.transform='translateY(0)';this.style.boxShadow='none'">
                            <div class="d-flex align-items-center justify-content-center rounded-3 mb-3"
                                 style="width:52px;height:52px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:1.4rem;color:{{ $color }}"></i>
                            </div>
                            <h5 class="fw-bold mb-2" style="font-size:1rem;color:#1f2937">{{ $title }}</h5>
                            <p class="mb-0" style="font-size:.875rem;color:#6b7280;line-height:1.6">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ════════════ COMMENT ÇA MARCHE ════════════ --}}
    <section style="padding:5rem 0;background:#f8f9fb">
        <div class="container">
            <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3 d-inline-block"
                  style="background:#fef3dc;color:#e08c1a;font-size:.78rem;font-weight:600">
                <i class="bi bi-signpost-split-fill me-1"></i>Comment ça marche
            </span>
                <h2 class="fw-bold mb-2" style="font-size:1.8rem;letter-spacing:-.03em;color:#1f2937">
                    Votre projet immobilier en 3 étapes
                </h2>
                <p class="text-muted" style="font-size:.9rem;max-width:450px;margin:0 auto">
                    Une expérience simple, du premier clic jusqu'aux clés en main
                </p>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach([
                    ['1','bi-search','#e8f2fd','#1a6fc4','Recherchez','Filtrez par ville, type et budget parmi des centaines d\'annonces vérifiées.'],
                    ['2','bi-calendar-check-fill','#e0f7ef','#17a876','Visitez','Planifiez une visite en quelques clics, notre équipe confirme sous 24h.'],
                    ['3','bi-key-fill','#f0effe','#6c5ce7','Concluez','Signez votre contrat de location ou de vente en toute sérénité.'],
                ] as [$step,$icon,$bg,$color,$title,$desc])
                    <div class="col-md-4">
                        <div class="p-4 rounded-3 text-center h-100"
                             style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 2px 12px rgba(0,0,0,.05);transition:all .25s"
                             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,.1)'"
                             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,.05)'">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                 style="width:64px;height:64px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:1.5rem;color:{{ $color }}"></i>
                            </div>
                            <div class="fw-bold mb-1" style="font-size:.72rem;color:{{ $color }};text-transform:uppercase;letter-spacing:.08em">Étape {{ $step }}</div>
                            <h5 class="fw-bold mb-2" style="font-size:1.1rem;color:#1f2937">{{ $title }}</h5>
                            <p class="mb-0 text-muted" style="font-size:.85rem;line-height:1.6">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ════════════ CTA ════════════ --}}
    <section style="background:linear-gradient(135deg,#0d2840 0%,#1a6fc4 50%,#17a876 100%);padding:5rem 0;position:relative;overflow:hidden">
        <div style="position:absolute;top:-80px;right:-80px;width:350px;height:350px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
        <div style="position:absolute;bottom:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
        <div class="container text-center text-white" style="position:relative;z-index:1">
            <h2 class="fw-bold mb-3" style="font-size:2rem;letter-spacing:-.03em">
                Prêt à trouver votre bien idéal ?
            </h2>
            <p class="mb-4" style="opacity:.82;font-size:1rem;max-width:400px;margin:0 auto 2rem;line-height:1.7">
                Rejoignez JappoImmo et accédez à des centaines d'annonces vérifiées au Sénégal.
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ route('biens.index') }}"
                   class="btn btn-light fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2"
                   style="color:#1a6fc4;font-size:.9rem;transition:all .2s"
                   onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.3)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    <i class="bi bi-buildings"></i>Voir les annonces
                </a>
                @guest
                    <a href="{{ route('register') }}"
                       class="btn fw-bold px-4 py-2 rounded-3 d-flex align-items-center gap-2"
                       style="background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.35);font-size:.9rem;transition:all .2s"
                       onmouseover="this.style.background='rgba(255,255,255,.25)'"
                       onmouseout="this.style.background='rgba(255,255,255,.15)'">
                        <i class="bi bi-person-plus-fill"></i>Créer un compte
                    </a>
                @endguest
            </div>
        </div>
    </section>

@endsection
