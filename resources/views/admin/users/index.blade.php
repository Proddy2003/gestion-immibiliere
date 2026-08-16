@extends('layouts.dashboard')
@section('title', 'Gestion des utilisateurs')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Gestion des utilisateurs
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $users->total() }} utilisateur{{ $users->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Nouvel utilisateur
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total',         $stats['total'],     'bi-people-fill',       '#1a6fc4','#e8f2fd'],
            ['Clients',       $stats['clients'],   'bi-person-fill',       '#17a876','#e0f7ef'],
            ['Propriétaires', $stats['proprios'],  'bi-buildings-fill',    '#6c5ce7','#f0effe'],
            ['Suspendus',     $stats['suspendus'], 'bi-person-x-fill',     '#c0392b','#fdecea'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-3">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:1.75rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">{{ $val }}</div>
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
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px"
                       placeholder="Rechercher un nom ou email..." value="{{ request('q') }}" />
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les rôles</option>
                    @foreach(['client','proprietaire','agent','comptable','admin'] as $role)
                        <option value="{{ $role }}" {{ request('role')===$role ? 'selected':'' }}>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['q','role']))
                <div class="col-md-2">
                    <a href="{{ route('admin.users.index') }}" class="btn rounded-3 fw-semibold w-100"
                       style="background:#f3f4f6;color:#6b7280;border:none;height:38px;font-size:.855rem">
                        <i class="bi bi-x-lg me-1"></i>Réinitialiser
                    </a>
                </div>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Contact</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Dernière connexion</th>
                    <th style="width:220px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $user->avatar_url }}" class="rounded-circle" style="width:32px;height:32px;object-fit:cover" alt="" />
                                <div>
                                    <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ $user->nom_complet }}</div>
                                    <div style="font-size:.68rem;color:#9ca3af">Inscrit le {{ $user->created_at->format('d/m/Y') }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size:.82rem;color:#374151">{{ $user->email }}</div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $user->telephone ?? '—' }}</div>
                        </td>
                        <td>
                            @if($user->trashed() || $user->id === auth()->id())
                                <span class="badge rounded-pill" style="background:#f3f4f6;color:#6b7280;font-size:.72rem;font-weight:600">{{ ucfirst($user->role) }}</span>
                            @else
                                <form action="{{ route('admin.users.role', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="role" class="form-select form-select-sm border-0 rounded-3" style="background:#e8f2fd;color:#1a6fc4;font-size:.78rem;font-weight:600" onchange="this.form.submit()">
                                        @foreach(['client','proprietaire','agent','comptable','admin'] as $role)
                                            <option value="{{ $role }}" {{ $user->role===$role ? 'selected':'' }}>{{ ucfirst($role) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        </td>
                        <td>
                            @if($user->trashed())
                                <span class="badge rounded-pill" style="background:#fdecea;color:#ef4444;font-size:.72rem;font-weight:600;padding:.3rem .75rem">Suspendu</span>
                            @else
                                <span class="badge rounded-pill" style="background:#e0f7ef;color:#17a876;font-size:.72rem;font-weight:600;padding:.3rem .75rem">Actif</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;color:#6b7280;white-space:nowrap">
                            {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais connecté' }}
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap align-items-center">
                                @unless($user->trashed())
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn btn-sm rounded-2 px-2 py-1" style="background:#f3f4f6;color:#374151;border:none;font-size:.75rem" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endunless
                                @if($user->id === auth()->id())
                                    <span style="font-size:.75rem;color:#9ca3af">Vous</span>
                                @elseif($user->trashed())
                                    <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#e0f7ef;color:#17a876;border:none;font-size:.75rem">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i>Réactiver
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Suspendre ce compte ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem">
                                            <i class="bi bi-person-x me-1"></i>Suspendre
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-people" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun utilisateur trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $users->appends(request()->query())->links() }}
        </div>
    @endif
@endsection
