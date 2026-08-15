@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Vue d'ensemble
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </p>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Utilisateurs',       $stats['utilisateurs_total'],                              'bi-people-fill',      '#1a6fc4','#e8f2fd', route('admin.users.index')],
            ['Biens publiés',      $stats['biens_total'],                                     'bi-buildings-fill',   '#17a876','#e0f7ef', route('admin.biens.index')],
            ['Visites totales',    $stats['visites_total'],                                   'bi-calendar-check-fill','#6c5ce7','#f0effe', '#'],
            ['Total encaissé',     number_format($stats['paiements_valides'],0,',',' ').' FCFA','bi-cash-stack',      '#e08c1a','#fef3dc', '#'],
            ['Messages non lus',   $stats['messages_non_lus'],                                'bi-envelope-fill',    '#c0392b','#fdecea', route('admin.messages.index')],
        ] as [$label,$val,$icon,$color,$bg,$link])
            <div class="col-6 col-xl">
                <a href="{{ $link }}" class="text-decoration-none d-block">
                    <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;transition:all .2s"
                         onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none';this.style.borderColor='#e5e7eb'">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <p class="mb-0" style="font-size:.72rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em">{{ $label }}</p>
                            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                 style="width:36px;height:36px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:1rem;color:{{ $color }}"></i>
                            </div>
                        </div>
                        <div style="font-size:{{ strlen((string)$val) > 9 ? '1.05rem' : '1.5rem' }};font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">
                            {{ $val }}
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        {{-- Répartition par rôle --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <h6 class="fw-bold mb-3" style="font-size:.875rem;color:#1f2937">
                    <i class="bi bi-pie-chart-fill me-2" style="color:#1a6fc4"></i>Utilisateurs par rôle
                </h6>
                @foreach(['client','proprietaire','agent','comptable','admin'] as $role)
                    <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <span style="font-size:.845rem;color:#374151">{{ ucfirst($role) }}</span>
                        <span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.75rem;font-weight:700">
                            {{ $utilisateursParRole[$role] ?? 0 }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Derniers utilisateurs --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-person-plus-fill me-2" style="color:#17a876"></i>Derniers inscrits
                    </h6>
                    <a href="{{ route('admin.users.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($derniersUtilisateurs as $u)
                    <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.83rem;color:#1f2937">{{ $u->nom_complet }}</div>
                            <div class="text-truncate" style="font-size:.72rem;color:#9ca3af">{{ $u->email }}</div>
                        </div>
                        <span class="badge rounded-pill flex-shrink-0" style="background:#f3f4f6;color:#6b7280;font-size:.65rem">{{ ucfirst($u->role) }}</span>
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0" style="font-size:.85rem">Aucun utilisateur</p>
                @endforelse
            </div>
        </div>

        {{-- Derniers messages --}}
        <div class="col-lg-4">
            <div class="p-4 rounded-3 h-100" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0" style="font-size:.875rem;color:#1f2937">
                        <i class="bi bi-envelope-fill me-2" style="color:#c0392b"></i>Derniers messages
                    </h6>
                    <a href="{{ route('admin.messages.index') }}" style="font-size:.78rem;color:#1a6fc4;text-decoration:none;font-weight:600">Voir tout →</a>
                </div>
                @forelse($derniersMessages as $m)
                    <div class="d-flex align-items-center gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6">
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="fw-semibold text-truncate" style="font-size:.83rem;color:#1f2937">{{ $m->nom }}</div>
                            <div class="text-truncate" style="font-size:.72rem;color:#9ca3af">{{ Str::limit($m->message, 30) }}</div>
                        </div>
                        @if(!$m->lu)
                            <span class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:#ef4444"></span>
                        @endif
                    </div>
                @empty
                    <p class="text-muted text-center py-3 mb-0" style="font-size:.85rem">Aucun message</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
