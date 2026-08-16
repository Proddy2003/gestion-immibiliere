@extends('layouts.dashboard')
@section('title', 'Aperçu des biens')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Aperçu des biens
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $biens->total() }} bien{{ $biens->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total',      $stats['total'],     'bi-buildings-fill',   '#1a6fc4','#e8f2fd'],
            ['Validés',    $stats['valides'],   'bi-check-circle-fill','#17a876','#e0f7ef'],
            ['À valider',  $stats['a_valider'], 'bi-patch-check-fill', '#e08c1a','#fef3dc'],
            ['Rejetés',    $stats['rejetes'],   'bi-x-circle-fill',    '#ef4444','#fdecea'],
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
        <form action="{{ route('admin.biens.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px"
                       placeholder="Nom, ville, référence..." value="{{ request('q') }}" />
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les types</option>
                    @foreach(['appartement','villa','terrain','commerce','bureau'] as $type)
                        <option value="{{ $type }}" {{ request('type')===$type ? 'selected':'' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="valide"     {{ request('statut')==='valide'     ? 'selected':'' }}>Validé</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="rejete"     {{ request('statut')==='rejete'     ? 'selected':'' }}>Rejeté</option>
                    <option value="desactive"  {{ request('statut')==='desactive'  ? 'selected':'' }}>Désactivé</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="proprietaire_id" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les propriétaires</option>
                    @foreach($proprietaires as $proprietaire)
                        <option value="{{ $proprietaire->id }}" {{ (string) request('proprietaire_id') === (string) $proprietaire->id ? 'selected' : '' }}>
                            {{ $proprietaire->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'biens'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['q','type','statut','proprietaire_id','periode']))
                <div class="col-md-2">
                    <a href="{{ route('admin.biens.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th>Bien</th>
                    <th>Propriétaire</th>
                    <th>Type</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th style="width:150px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($biens as $bien)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ Str::limit($bien->nom, 30) }}</div>
                            <div style="font-size:.72rem;color:#9ca3af"><i class="bi bi-geo-alt me-1"></i>{{ $bien->ville }}</div>
                        </td>
                        <td style="font-size:.82rem;color:#374151">{{ $bien->proprietaire->nom_complet ?? '—' }}</td>
                        <td>
                            <span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.68rem;font-weight:600">{{ $bien->type_label }}</span>
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.87rem;white-space:nowrap">{{ $bien->prix_label }}</td>
                        <td>
                            @php
                                $sv = ['en_attente'=>['#fef3dc','#e08c1a','En attente'],'valide'=>['#e0f7ef','#17a876','Validé'],'rejete'=>['#fdecea','#ef4444','Rejeté'],'desactive'=>['#f3f4f6','#6b7280','Désactivé']][$bien->statut_validation] ?? ['#f3f4f6','#6b7280',$bien->statut_validation];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $sv[0] }};color:{{ $sv[1] }};font-size:.72rem;font-weight:600;padding:.3rem .75rem" title="{{ $bien->estRejete() ? $bien->motif_rejet : '' }}">
                                {{ $sv[2] }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if(in_array($bien->statut_validation, ['valide','desactive']))
                                    @php
                                        $contratActif = $bien->estValide() ? $bien->transactionActive() : null;
                                        $confirmMsg = $contratActif
                                            ? "⚠️ Ce bien possède un contrat actif (#{$contratActif->id}). Sa désactivation empêchera sa publication et les nouvelles demandes de visite. Voulez-vous continuer ?"
                                            : ($bien->estValide() ? 'Désactiver ce bien ?' : 'Réactiver ce bien ?');
                                    @endphp
                                    <form action="{{ route('admin.biens.toggle-actif', $bien) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('{{ addslashes($confirmMsg) }}')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:{{ $bien->estValide() ? '#fdecea' : '#e0f7ef' }};color:{{ $bien->estValide() ? '#ef4444' : '#17a876' }};border:none;font-size:.72rem"
                                                title="{{ $bien->estValide() ? 'Désactiver' : 'Réactiver' }}">
                                            <i class="bi {{ $bien->estValide() ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.biens.destroy', $bien) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce bien ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm rounded-2 px-2 py-1"
                                            style="background:#f3f4f6;color:#6b7280;border:none;font-size:.72rem">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-buildings" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun bien trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($biens->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $biens->appends(request()->query())->links() }}
        </div>
    @endif
@endsection
