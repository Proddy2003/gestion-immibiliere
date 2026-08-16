<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') — JappoImmo</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

    <style>
        body { background:#f8f9fb; font-family:'Plus Jakarta Sans',sans-serif; }
        .dashboard-wrapper { display:flex; min-height:100vh; padding-top:58px; }

        /* Sidebar */
        .dash-sidebar {
            width:220px;flex-shrink:0;background:#fff;
            border-right:1.5px solid #e5e7eb;
            position:fixed;top:58px;left:0;
            height:calc(100vh - 58px);
            overflow-y:auto;z-index:100;
            transition:transform .3s;
        }
        .dash-sidebar .nav-label {
            font-size:.62rem;font-weight:700;text-transform:uppercase;
            letter-spacing:.1em;color:#9ca3af;
            padding:.875rem 1.25rem .25rem;
        }
        .dash-sidebar .nav-link {
            display:flex;align-items:center;gap:.6rem;
            padding:.55rem 1rem;margin:1px 8px;
            border-radius:.5rem;font-size:.845rem;
            font-weight:500;color:#4b5563;
            text-decoration:none;transition:all .18s;
        }
        .dash-sidebar .nav-link i { width:18px;text-align:center;font-size:.95rem;opacity:.8 }
        .dash-sidebar .nav-link:hover { background:#e8f2fd;color:#1a6fc4 }
        .dash-sidebar .nav-link.active {
            background:#e8f2fd;color:#1a6fc4;font-weight:700;
            position:relative;
        }
        .dash-sidebar .nav-link.active::before {
            content:'';position:absolute;left:-8px;top:50%;transform:translateY(-50%);
            width:3px;height:60%;background:#1a6fc4;border-radius:0 3px 3px 0;
        }

        /* Main content */
        .dash-main { flex:1;margin-left:220px;min-height:calc(100vh - 58px);padding:1.5rem; }

        @media(max-width:991px) {
            .dash-sidebar { transform:translateX(-100%) }
            .dash-sidebar.show { transform:translateX(0) }
            .dash-main { margin-left:0 }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ══ NAVBAR ══ --}}
<nav style="background:#fff;border-bottom:1.5px solid #e5e7eb;padding:.6rem 0;position:fixed;top:0;left:0;right:0;z-index:1040;box-shadow:0 1px 8px rgba(0,0,0,.06)">
    <div class="container-fluid px-4 d-flex align-items-center gap-3">

        {{-- Toggle mobile --}}
        <button class="btn p-1 d-lg-none border-0" id="sidebarToggle"
                style="background:#f3f4f6;border-radius:.5rem">
            <i class="bi bi-list" style="font-size:1.2rem;color:#374151"></i>
        </button>

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none flex-shrink-0">
            <div class="rounded-2 d-flex align-items-center justify-content-center"
                 style="width:30px;height:30px;background:linear-gradient(135deg,#1a6fc4,#17a876)">
                <i class="bi bi-building-fill text-white" style="font-size:.75rem"></i>
            </div>
            <span style="font-size:1.1rem;font-weight:800;letter-spacing:-.5px;color:#1a6fc4">
                Jappo<span style="color:#17a876">Immo</span>
            </span>
        </a>

        {{-- Titre page --}}
        <div class="d-none d-md-block" style="width:1px;height:20px;background:#e5e7eb"></div>
        <span class="d-none d-md-block fw-semibold" style="font-size:.875rem;color:#6b7280">
            @yield('title', 'Dashboard')
        </span>

        <div class="ms-auto d-flex align-items-center gap-2">
            {{-- Notifications --}}
            <button class="btn p-0 d-flex align-items-center justify-content-center rounded-circle position-relative"
                    style="width:34px;height:34px;background:#f3f4f6;border:1.5px solid #e5e7eb;transition:all .2s"
                    onmouseover="this.style.background='#e8f2fd';this.style.borderColor='#1a6fc4'"
                    onmouseout="this.style.background='#f3f4f6';this.style.borderColor='#e5e7eb'">
                <i class="bi bi-bell" style="font-size:.85rem;color:#4b5563"></i>
            </button>

            {{-- Profil --}}
            <div class="dropdown">
                <button class="d-flex align-items-center gap-2 rounded-3 px-2 py-1 dropdown-toggle"
                        data-bs-toggle="dropdown"
                        style="background:#f9fafb;border:1.5px solid #e5e7eb;transition:all .2s;cursor:pointer"
                        onmouseover="this.style.background='#e8f2fd';this.style.borderColor='#1a6fc4'"
                        onmouseout="this.style.background='#f9fafb';this.style.borderColor='#e5e7eb'">
                    <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle"
                         style="width:26px;height:26px;object-fit:cover" alt="" />
                    <span class="fw-bold d-none d-md-block" style="font-size:.8rem;color:#1f2937">
                        {{ auth()->user()->prenom }}
                    </span>
                    <i class="bi bi-chevron-down" style="font-size:.6rem;color:#9ca3af"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 rounded-3 mt-2 p-2"
                    style="min-width:200px;box-shadow:0 10px 32px rgba(0,0,0,.12)">
                    <li>
                        <div class="px-3 py-2 rounded-2 mb-1" style="background:#f9fafb">
                            <div class="fw-bold" style="font-size:.875rem;color:#1f2937">
                                {{ auth()->user()->nom_complet }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ auth()->user()->email }}</div>
                            <span class="badge rounded-pill mt-1" style="background:#e8f2fd;color:#1a6fc4;font-size:.65rem">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider my-1" style="border-color:#f3f4f6"></li>
                    <li>
                        <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 fw-semibold"
                           href="{{ route('home') }}" style="font-size:.845rem">
                            <i class="bi bi-house" style="color:#1a6fc4"></i>Accueil
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 fw-semibold w-100 border-0 bg-transparent"
                                    style="font-size:.845rem;color:#ef4444">
                                <i class="bi bi-box-arrow-right"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="dashboard-wrapper">

    {{-- ══ SIDEBAR ══ --}}
    <aside class="dash-sidebar" id="dashSidebar">

        {{-- Profil mini --}}
        <div class="p-3 mb-1" style="border-bottom:1px solid #f3f4f6">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ auth()->user()->avatar_url }}" class="rounded-circle flex-shrink-0"
                     style="width:36px;height:36px;object-fit:cover;border:2px solid #e5e7eb" alt="" />
                <div style="min-width:0">
                    <div class="fw-bold text-truncate" style="font-size:.82rem;color:#1f2937">
                        {{ auth()->user()->nom_complet }}
                    </div>
                    <div style="font-size:.68rem;color:#9ca3af">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </div>
        </div>

        {{-- Navigation selon rôle --}}
        @if(auth()->user()->isAdmin())
            <div class="nav-label">Principal</div>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>Tableau de bord
            </a>

            <div class="nav-label">Administration</div>
            <a href="{{ route('admin.users.index') }}"
               class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>Utilisateurs
            </a>
            <a href="{{ route('admin.biens.index') }}"
               class="nav-link {{ request()->routeIs('admin.biens.*') ? 'active' : '' }}">
                <i class="bi bi-buildings-fill"></i>Biens
            </a>
            <a href="{{ route('admin.messages.index') }}"
               class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="bi bi-envelope-fill"></i>Messages
            </a>
            <a href="{{ route('admin.parametres.edit') }}"
               class="nav-link {{ request()->routeIs('admin.parametres.*') ? 'active' : '' }}">
                <i class="bi bi-gear-fill"></i>Paramètres
            </a>
            <a href="{{ route('admin.activity.index') }}"
               class="nav-link {{ request()->routeIs('admin.activity.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>Journal des activités
            </a>

            <div class="nav-label">Supervision</div>
            <a href="{{ route('admin.visites.index') }}"
               class="nav-link {{ request()->routeIs('admin.visites.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check-fill"></i>Visites
            </a>
            <a href="{{ route('admin.transactions.index') }}"
               class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>Contrats
            </a>
            <a href="{{ route('admin.paiements.index') }}"
               class="nav-link {{ request()->routeIs('admin.paiements.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i>Paiements
            </a>
            <a href="{{ route('admin.reversements.index') }}"
               class="nav-link {{ request()->routeIs('admin.reversements.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>Reversements
            </a>

        @elseif(auth()->user()->isAgent())
            <div class="nav-label">Principal</div>
            <a href="{{ route('agent.dashboard') }}"
               class="nav-link {{ request()->routeIs('agent.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>Tableau de bord
            </a>

            <div class="nav-label">Gestion</div>
            <a href="{{ route('agent.biens.index') }}"
               class="nav-link {{ request()->routeIs('agent.biens.*') ? 'active' : '' }}">
                <i class="bi bi-buildings-fill"></i>Biens
            </a>
            <a href="{{ route('agent.visites.index') }}"
               class="nav-link {{ request()->routeIs('agent.visites.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check-fill"></i>Visites
            </a>
            <a href="{{ route('agent.transactions.index') }}"
               class="nav-link {{ request()->routeIs('agent.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>Contrats
            </a>

        @elseif(auth()->user()->isComptable())
            <div class="nav-label">Principal</div>
            <a href="{{ route('comptable.dashboard') }}"
               class="nav-link {{ request()->routeIs('comptable.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>Tableau de bord
            </a>

            <div class="nav-label">Finance</div>
            <a href="{{ route('comptable.paiements.index') }}"
               class="nav-link {{ request()->routeIs('comptable.paiements.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i>Paiements
            </a>
            <a href="{{ route('comptable.depenses.index') }}"
               class="nav-link {{ request()->routeIs('comptable.depenses.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>Dépenses
            </a>
            <a href="{{ route('comptable.reversements.index') }}"
               class="nav-link {{ request()->routeIs('comptable.reversements.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>Reversements
            </a>
            <a href="{{ route('comptable.transactions.index') }}"
               class="nav-link {{ request()->routeIs('comptable.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>Contrats <span class="badge rounded-pill" style="background:#f3f4f6;color:#9ca3af;font-size:.6rem">lecture</span>
            </a>

        @elseif(auth()->user()->isProprietaire())
            <div class="nav-label">Principal</div>
            <a href="{{ route('proprietaire.dashboard') }}"
               class="nav-link {{ request()->routeIs('proprietaire.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>Tableau de bord
            </a>

            <div class="nav-label">Mes biens</div>
            <a href="{{ route('proprietaire.biens.index') }}"
               class="nav-link {{ request()->routeIs('proprietaire.biens.*') ? 'active' : '' }}">
                <i class="bi bi-buildings-fill"></i>Mes biens
            </a>
            <a href="{{ route('proprietaire.biens.create') }}"
               class="nav-link {{ request()->routeIs('proprietaire.biens.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i>Ajouter un bien
            </a>
            <a href="{{ route('proprietaire.contrats.index') }}"
               class="nav-link {{ request()->routeIs('proprietaire.contrats.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>Contrats
            </a>
            <a href="{{ route('proprietaire.reversements.index') }}"
               class="nav-link {{ request()->routeIs('proprietaire.reversements.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>Mes reversements
            </a>
            <a href="{{ route('proprietaire.paiements.index') }}"
               class="nav-link {{ request()->routeIs('proprietaire.paiements.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i>Paiements reçus
            </a>
            <a href="{{ route('proprietaire.visites.index') }}"
               class="nav-link {{ request()->routeIs('proprietaire.visites.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check-fill"></i>Visites sur mes biens
            </a>

        @elseif(auth()->user()->isClient())
            <div class="nav-label">Principal</div>
            <a href="{{ route('client.dashboard') }}"
               class="nav-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>Tableau de bord
            </a>

            <div class="nav-label">Mon espace</div>
            <a href="{{ route('client.visites.index') }}"
               class="nav-link {{ request()->routeIs('client.visites.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check-fill"></i>Mes visites
            </a>
            <a href="{{ route('client.favoris.index') }}"
               class="nav-link {{ request()->routeIs('client.favoris.*') ? 'active' : '' }}">
                <i class="bi bi-heart-fill"></i>Mes favoris
            </a>
            <a href="{{ route('client.contrats.index') }}"
               class="nav-link {{ request()->routeIs('client.contrats.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text-fill"></i>Mes contrats
            </a>
            <a href="{{ route('client.paiements.index') }}"
               class="nav-link {{ request()->routeIs('client.paiements.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card-fill"></i>Mes paiements
            </a>
        @endif

        <div class="nav-label">Compte</div>
        <a href="{{ route('profile.edit') }}"
           class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>Mon profil
        </a>
        <a href="{{ route('home') }}" class="nav-link">
            <i class="bi bi-house-fill"></i>Accueil site
        </a>
        <a href="{{ route('biens.index') }}" class="nav-link">
            <i class="bi bi-search"></i>Annonces
        </a>
        <form action="{{ route('logout') }}" method="POST" class="px-2 mt-1">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start"
                    style="color:#ef4444">
                <i class="bi bi-box-arrow-right" style="color:#ef4444"></i>Déconnexion
            </button>
        </form>

    </aside>

    {{-- ══ CONTENU PRINCIPAL ══ --}}
    <main class="dash-main">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3 rounded-3 d-flex align-items-center gap-2"
                 style="background:#dcfce7;border:none;color:#166534">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3 rounded-3 d-flex align-items-center gap-2"
                 style="background:#fdecea;border:none;color:#991b1b">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle sidebar mobile
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('dashSidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('show'));
    }
</script>
@stack('scripts')
</body>
</html>
