<nav style="background:#fff;border-bottom:1.5px solid #e5e7eb;padding:.75rem 0;position:sticky;top:0;z-index:1040;box-shadow:0 2px 12px rgba(0,0,0,.06)">
    <div class="container-fluid px-4 d-flex align-items-center" style="gap:1.5rem">

        {{-- ══ LOGO ══ --}}
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none flex-shrink-0">
            <div class="rounded-2 d-flex align-items-center justify-content-center"
                 style="width:36px;height:36px;background:linear-gradient(135deg,#1a6fc4,#17a876);box-shadow:0 2px 8px rgba(26,111,196,.3)">
                <i class="bi bi-building-fill text-white" style="font-size:.9rem"></i>
            </div>
            <div style="line-height:1">
                <span style="font-size:1.25rem;font-weight:800;letter-spacing:-.6px;color:#1a6fc4">Jappo</span><span style="font-size:1.25rem;font-weight:800;letter-spacing:-.6px;color:#17a876">Immo</span>
            </div>
        </a>

        {{-- ══ LIENS CENTRÉS ══ --}}
        <div class="d-flex align-items-center justify-content-center gap-2 flex-grow-1">

            {{-- Accueil --}}
            <a href="{{ route('home') }}"
               class="d-flex align-items-center gap-2 px-4 py-2 rounded-3 text-decoration-none fw-semibold position-relative"
               style="font-size:.875rem;transition:all .2s;color:{{ request()->routeIs('home') ? '#1a6fc4' : '#374151' }};background:{{ request()->routeIs('home') ? '#e8f2fd' : 'transparent' }}"
               onmouseover="this.style.color='#1a6fc4';this.style.background='#f3f4f6'"
               onmouseout="this.style.color='{{ request()->routeIs('home') ? '#1a6fc4' : '#374151' }}';this.style.background='{{ request()->routeIs('home') ? '#e8f2fd' : 'transparent' }}'">
                <i class="bi bi-house-fill" style="font-size:.9rem"></i>
                Accueil
                @if(request()->routeIs('home'))
                    <span style="position:absolute;bottom:-2px;left:50%;transform:translateX(-50%);width:20px;height:2.5px;background:#1a6fc4;border-radius:2px"></span>
                @endif
            </a>

            {{-- Annonces --}}
            <a href="{{ route('biens.index') }}"
               class="d-flex align-items-center gap-2 px-4 py-2 rounded-3 text-decoration-none fw-semibold position-relative"
               style="font-size:.875rem;transition:all .2s;color:{{ request()->routeIs('biens.*') ? '#1a6fc4' : '#374151' }};background:{{ request()->routeIs('biens.*') ? '#e8f2fd' : 'transparent' }}"
               onmouseover="this.style.color='#1a6fc4';this.style.background='#f3f4f6'"
               onmouseout="this.style.color='{{ request()->routeIs('biens.*') ? '#1a6fc4' : '#374151' }}';this.style.background='{{ request()->routeIs('biens.*') ? '#e8f2fd' : 'transparent' }}'">
                <i class="bi bi-buildings" style="font-size:.9rem"></i>
                Annonces
                @if(request()->routeIs('biens.*'))
                    <span style="position:absolute;bottom:-2px;left:50%;transform:translateX(-50%);width:20px;height:2.5px;background:#1a6fc4;border-radius:2px"></span>
                @endif
            </a>

            {{-- APRÈS À propos --}}
            <a href="{{ route('about') }}"
               class="d-flex align-items-center gap-2 px-4 py-2 rounded-3 text-decoration-none fw-semibold position-relative"
               style="font-size:.875rem;transition:all .2s;color:{{ request()->routeIs('about') ? '#1a6fc4' : '#374151' }};background:{{ request()->routeIs('about') ? '#e8f2fd' : 'transparent' }}"
               onmouseover="this.style.color='#1a6fc4';this.style.background='#f3f4f6'"
               onmouseout="this.style.color='{{ request()->routeIs('about') ? '#1a6fc4' : '#374151' }}';this.style.background='{{ request()->routeIs('about') ? '#e8f2fd' : 'transparent' }}'">
                <i class="bi bi-info-circle" style="font-size:.9rem"></i>
                À propos
                @if(request()->routeIs('about'))
                    <span style="position:absolute;bottom:-2px;left:50%;transform:translateX(-50%);width:20px;height:2.5px;background:#1a6fc4;border-radius:2px"></span>
                @endif
            </a>

            {{-- Contact --}}
            <a href="{{ route('contact') }}"
               class="d-flex align-items-center gap-2 px-4 py-2 rounded-3 text-decoration-none fw-semibold"
               style="font-size:.875rem;color:#374151;transition:all .2s"
               onmouseover="this.style.color='#1a6fc4';this.style.background='#f3f4f6'"
               onmouseout="this.style.color='#374151';this.style.background='transparent'">
                <i class="bi bi-telephone" style="font-size:.9rem"></i>
                Contact
            </a>

        </div>

        {{-- ══ DROITE ══ --}}
        <div class="d-flex align-items-center gap-2 flex-shrink-0">

            @guest
                <div style="width:1px;height:24px;background:#e5e7eb;margin:0 .25rem"></div>
                <a href="{{ route('login') }}"
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none fw-semibold"
                   style="font-size:.855rem;color:#374151;border:1.5px solid #e5e7eb;transition:all .2s;white-space:nowrap"
                   onmouseover="this.style.borderColor='#1a6fc4';this.style.color='#1a6fc4';this.style.background='#e8f2fd'"
                   onmouseout="this.style.borderColor='#e5e7eb';this.style.color='#374151';this.style.background='transparent'">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Connexion
                </a>
                <a href="{{ route('register') }}"
                   class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-decoration-none fw-semibold text-white"
                   style="font-size:.855rem;background:linear-gradient(135deg,#1a6fc4,#0d4f8f);box-shadow:0 2px 8px rgba(26,111,196,.35);transition:all .2s;white-space:nowrap"
                   onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 16px rgba(26,111,196,.5)'"
                   onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(26,111,196,.35)'">
                    <i class="bi bi-person-plus"></i>
                    Inscription
                </a>
            @endguest

            @auth
                {{-- Recherche --}}
                <form action="{{ route('biens.index') }}" method="GET" class="d-none d-xl-flex">
                    <div class="d-flex align-items-center rounded-3 px-2"
                         style="background:#f3f4f6;border:1.5px solid #e5e7eb;width:180px;height:34px;transition:all .2s"
                         onfocusin="this.style.borderColor='#1a6fc4';this.style.background='#e8f2fd'"
                         onfocusout="this.style.borderColor='#e5e7eb';this.style.background='#f3f4f6'">
                        <i class="bi bi-search" style="font-size:.75rem;color:#9ca3af;flex-shrink:0"></i>
                        <input type="text" name="q"
                               class="border-0 bg-transparent ms-2 w-100"
                               style="font-size:.8rem;outline:none;color:#374151"
                               placeholder="Rechercher un bien..." />
                    </div>
                </form>

                {{-- Séparateur --}}
                <div style="width:1px;height:24px;background:#e5e7eb"></div>

                {{-- Cloche --}}
                <button class="d-flex align-items-center justify-content-center rounded-circle position-relative flex-shrink-0"
                        style="width:36px;height:36px;background:#f3f4f6;border:1.5px solid #e5e7eb;cursor:pointer;transition:all .2s"
                        onmouseover="this.style.background='#e8f2fd';this.style.borderColor='#1a6fc4'"
                        onmouseout="this.style.background='#f3f4f6';this.style.borderColor='#e5e7eb'">
                    <i class="bi bi-bell" style="font-size:.9rem;color:#4b5563"></i>
                    <span class="position-absolute rounded-circle d-flex align-items-center justify-content-center"
                          style="width:16px;height:16px;background:#ef4444;font-size:.5rem;color:#fff;font-weight:700;top:-3px;right:-3px;border:2px solid #fff">
                    3
                </span>
                </button>

                {{-- Profil --}}
                <div class="dropdown">
                    <button class="d-flex align-items-center gap-2 rounded-3 px-2 py-1 dropdown-toggle"
                            data-bs-toggle="dropdown"
                            style="background:#f9fafb;border:1.5px solid #e5e7eb;cursor:pointer;transition:all .2s"
                            onmouseover="this.style.borderColor='#1a6fc4';this.style.background='#e8f2fd'"
                            onmouseout="this.style.borderColor='#e5e7eb';this.style.background='#f9fafb'">
                        <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle flex-shrink-0"
                             style="width:30px;height:30px;object-fit:cover;border:2px solid #e5e7eb" alt="" />
                        <div class="d-none d-lg-flex flex-column text-start" style="line-height:1.1">
                        <span class="fw-bold" style="font-size:.8rem;color:#1f2937;max-width:80px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis">
                            {{ auth()->user()->prenom }}
                        </span>
                            <span style="font-size:.62rem;color:#9ca3af;font-weight:500">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                        </div>
                        <i class="bi bi-chevron-down d-none d-lg-block" style="font-size:.6rem;color:#9ca3af"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end border-0 rounded-3 mt-2 p-2"
                        style="min-width:250px;box-shadow:0 16px 48px rgba(0,0,0,.14)">

                        {{-- Header --}}
                        <li class="mb-2">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-2"
                                 style="background:linear-gradient(135deg,#e8f2fd,#e0f7ef)">
                                <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle flex-shrink-0"
                                     style="width:44px;height:44px;object-fit:cover;border:2px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.1)" alt="" />
                                <div style="min-width:0">
                                    <div class="fw-bold text-truncate" style="font-size:.9rem;color:#1f2937">
                                        {{ auth()->user()->nom_complet }}
                                    </div>
                                    <div class="text-truncate" style="font-size:.72rem;color:#6b7280">
                                        {{ auth()->user()->email }}
                                    </div>
                                    <span class="badge rounded-pill mt-1"
                                          style="background:#1a6fc4;color:#fff;font-size:.65rem;font-weight:600">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                                </div>
                            </div>
                        </li>

                        <li><hr class="dropdown-divider my-1" style="border-color:#f3f4f6"></li>

                        {{-- Dashboard --}}
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                               href="{{ route('dashboard') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e8f2fd">
                                <i class="bi bi-grid-1x2" style="font-size:.85rem;color:#1a6fc4"></i>
                            </span>
                                Tableau de bord
                            </a>
                        </li>

                        @if(auth()->user()->isAdmin())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('admin.users.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e8f2fd">
                                <i class="bi bi-people-fill" style="font-size:.85rem;color:#1a6fc4"></i>
                            </span>
                                    Utilisateurs
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('admin.messages.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#fdecea">
                                <i class="bi bi-envelope-fill" style="font-size:.85rem;color:#c0392b"></i>
                            </span>
                                    Messages
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isClient())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('client.favoris.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#fde8e8">
                                <i class="bi bi-heart-fill" style="font-size:.85rem;color:#ef4444"></i>
                            </span>
                                    Mes favoris
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('client.visites.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e0f7ef">
                                <i class="bi bi-calendar-check-fill" style="font-size:.85rem;color:#17a876"></i>
                            </span>
                                    Mes visites
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isProprietaire())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('proprietaire.biens.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e8f2fd">
                                <i class="bi bi-buildings-fill" style="font-size:.85rem;color:#1a6fc4"></i>
                            </span>
                                    Mes biens
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('proprietaire.biens.create') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e0f7ef">
                                <i class="bi bi-plus-circle-fill" style="font-size:.85rem;color:#17a876"></i>
                            </span>
                                    Ajouter un bien
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isAgent())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('agent.biens.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e8f2fd">
                                <i class="bi bi-buildings-fill" style="font-size:.85rem;color:#1a6fc4"></i>
                            </span>
                                    Gestion biens
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('agent.visites.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#e0f7ef">
                                <i class="bi bi-calendar-check-fill" style="font-size:.85rem;color:#17a876"></i>
                            </span>
                                    Visites
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isComptable())
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('comptable.paiements.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#fef3dc">
                                <i class="bi bi-credit-card-fill" style="font-size:.85rem;color:#e08c1a"></i>
                            </span>
                                    Paiements
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('comptable.depenses.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#fdecea">
                                <i class="bi bi-receipt" style="font-size:.85rem;color:#c0392b"></i>
                            </span>
                                    Dépenses
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                                   href="{{ route('comptable.reversements.index') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#f0effe">
                                <i class="bi bi-arrow-left-right" style="font-size:.85rem;color:#6c5ce7"></i>
                            </span>
                                    Reversements
                                </a>
                            </li>
                        @endif

                        <li><hr class="dropdown-divider my-1" style="border-color:#f3f4f6"></li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold"
                               href="{{ route('profile.edit') }}" style="font-size:.845rem">
                            <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                  style="width:30px;height:30px;background:#f3f4f6">
                                <i class="bi bi-gear-fill" style="font-size:.85rem;color:#6b7280"></i>
                            </span>
                                Mon profil
                            </a>
                        </li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 fw-semibold w-100 border-0 bg-transparent"
                                        style="font-size:.845rem;color:#ef4444">
                                <span class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                      style="width:30px;height:30px;background:#fde8e8">
                                    <i class="bi bi-box-arrow-right" style="font-size:.85rem;color:#ef4444"></i>
                                </span>
                                    Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

        </div>
    </div>
</nav>
