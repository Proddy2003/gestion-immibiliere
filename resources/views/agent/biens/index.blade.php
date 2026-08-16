@extends('layouts.dashboard')
@section('title', 'Gestion des biens')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Gestion des biens
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $biens->total() }} bien{{ $biens->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <a href="{{ route('agent.biens.create') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Ajouter un bien
        </a>
    </div>

    {{-- Filtres --}}
    <div class="p-3 rounded-3 mb-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
        <form action="{{ route('agent.biens.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <div class="d-flex align-items-center rounded-3 px-3"
                     style="background:#f3f4f6;height:38px;border:1.5px solid transparent;transition:all .2s"
                     onfocusin="this.style.borderColor='#1a6fc4'" onfocusout="this.style.borderColor='transparent'">
                    <i class="bi bi-search me-2" style="color:#9ca3af;font-size:.8rem"></i>
                    <input type="text" name="q" class="border-0 bg-transparent w-100"
                           style="font-size:.855rem;outline:none;color:#374151"
                           placeholder="Nom, ville, référence..." value="{{ request('q') }}" />
                </div>
            </div>
            <div class="col-md-2">
                <select name="type" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px">
                    <option value="">Tous types</option>
                    @foreach(['appartement','villa','terrain','commerce','bureau'] as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="operation" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px">
                    <option value="">Toutes opérations</option>
                    <option value="location" {{ request('operation') === 'location' ? 'selected' : '' }}>Location</option>
                    <option value="vente"    {{ request('operation') === 'vente'    ? 'selected' : '' }}>Vente</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px">
                    <option value="">Tous statuts</option>
                    <option value="libre"          {{ request('statut') === 'libre'          ? 'selected' : '' }}>Libre</option>
                    <option value="occupe"         {{ request('statut') === 'occupe'         ? 'selected' : '' }}>Occupé</option>
                    <option value="sous_compromis" {{ request('statut') === 'sous_compromis' ? 'selected' : '' }}>Sous compromis</option>
                </select>
            </div>
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'biens'])
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn rounded-3 fw-semibold flex-fill"
                        style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
                @if(request()->anyFilled(['q','type','operation','statut','periode']))
                    <a href="{{ route('agent.biens.index') }}" class="btn rounded-3 fw-semibold"
                       style="background:#f3f4f6;color:#6b7280;border:none;height:38px;font-size:.855rem">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th style="width:50px">Réf.</th>
                    <th>Bien</th>
                    <th>Type</th>
                    <th>Opération</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Validation</th>
                    <th>Vues</th>
                    <th style="width:130px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($biens as $bien)
                    <tr>
                        <td style="font-size:.78rem;color:#9ca3af;font-weight:600">{{ $bien->reference }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-2 flex-shrink-0 overflow-hidden d-flex align-items-center justify-content-center"
                                     style="width:40px;height:40px;background:#e8f2fd">
                                    @if($bien->images->isNotEmpty())
                                        <img src="{{ $bien->image_principale }}" style="width:40px;height:40px;object-fit:cover" alt="" />
                                    @else
                                        <i class="bi bi-building-fill" style="font-size:.9rem;color:#1a6fc4"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                        {{ Str::limit($bien->nom, 30) }}
                                    </div>
                                    <div style="font-size:.75rem;color:#9ca3af">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $bien->ville }}@if($bien->quartier), {{ $bien->quartier }}@endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                        <span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.68rem;font-weight:600">
                            {{ $bien->type_label }}
                        </span>
                        </td>
                        <td>
                        <span class="badge rounded-pill fw-semibold"
                              style="background:{{ $bien->operation==='location'?'#e0f7ef':'#fef3dc' }};
                                     color:{{ $bien->operation==='location'?'#17a876':'#e08c1a' }};font-size:.68rem">
                            {{ $bien->operation === 'location' ? '🔑 Location' : '🏠 Vente' }}
                        </span>
                        </td>
                        <td style="font-size:.845rem;font-weight:600;color:#1a6fc4;white-space:nowrap">
                            {{ $bien->prix_label }}
                        </td>
                        <td>
                        <span class="badge-{{ $bien->statut==='libre'?'libre':($bien->statut==='sous_compromis'?'compromis':($bien->statut==='occupe'?'occupe':'vendu')) }}">
                            {{ $bien->statut_label }}
                        </span>
                        </td>
                        <td>
                            @php
                                $sv = ['en_attente'=>['#fef3dc','#92400e','bi-clock'],'valide'=>['#dcfce7','#166534','bi-check2'],'rejete'=>['#fdecea','#991b1b','bi-x-lg'],'desactive'=>['#f3f4f6','#6b7280','bi-eye-slash']][$bien->statut_validation] ?? ['#f3f4f6','#6b7280','bi-question'];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $sv[0] }};color:{{ $sv[1] }};font-size:.68rem;font-weight:600" title="{{ $bien->estRejete() ? $bien->motif_rejet : '' }}">
                                <i class="bi {{ $sv[2] }}"></i> {{ $bien->statut_validation_label }}
                            </span>
                        </td>
                        <td style="font-size:.845rem;color:#6b7280">
                            <i class="bi bi-eye me-1"></i>{{ $bien->nb_vues }}
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                {{-- Voir --}}
                                <a href="{{ route('biens.show', $bien) }}" target="_blank"
                                   class="btn btn-sm rounded-2 p-1"
                                   style="background:#f3f4f6;color:#374151;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center"
                                   title="Voir">
                                    <i class="bi bi-eye" style="font-size:.75rem"></i>
                                </a>
                                {{-- Modifier --}}
                                <a href="{{ route('agent.biens.edit', $bien) }}"
                                   class="btn btn-sm rounded-2 p-1"
                                   style="background:#e8f2fd;color:#1a6fc4;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center"
                                   title="Modifier">
                                    <i class="bi bi-pencil" style="font-size:.75rem"></i>
                                </a>
                                {{-- Valider / Rejeter --}}
                                @if($bien->estEnAttente())
                                    <form action="{{ route('agent.biens.valider', $bien) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn btn-sm rounded-2 p-1"
                                                style="background:#dcfce7;color:#166534;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center"
                                                title="Valider">
                                            <i class="bi bi-check-lg" style="font-size:.75rem"></i>
                                        </button>
                                    </form>
                                    <button type="button"
                                            class="btn btn-sm rounded-2 p-1"
                                            style="background:#fdecea;color:#991b1b;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center"
                                            title="Rejeter"
                                            onclick="document.getElementById('rejectForm').action='{{ route('agent.biens.rejeter', $bien) }}';document.getElementById('rejectBienNom').textContent='{{ $bien->nom }}';new bootstrap.Modal(document.getElementById('rejectModal')).show()">
                                        <i class="bi bi-x-lg" style="font-size:.75rem"></i>
                                    </button>
                                @endif
                                {{-- Supprimer --}}
                                <form action="{{ route('agent.biens.destroy', $bien) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ce bien ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm rounded-2 p-1"
                                            style="background:#fdecea;color:#991b1b;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center"
                                            title="Supprimer">
                                        <i class="bi bi-trash" style="font-size:.75rem"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-building" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-2" style="font-size:.875rem">Aucun bien trouvé</p>
                            <a href="{{ route('agent.biens.create') }}" class="btn btn-sm rounded-3 fw-semibold px-3"
                               style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none">
                                Ajouter le premier bien
                            </a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($biens->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $biens->links() }}
        </div>
    @endif

    {{-- Modal Rejeter --}}
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-3">
                <form id="rejectForm" action="" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <h5 class="fw-bold mb-1" style="color:#1f2937">Rejeter ce bien</h5>
                        <p class="text-muted mb-3" style="font-size:.85rem">
                            <span id="rejectBienNom"></span> — le propriétaire verra ce motif et pourra corriger puis resoumettre.
                        </p>
                        <label class="form-label">Motif du rejet <span class="text-danger">*</span></label>
                        <textarea name="motif_rejet" class="form-control" rows="3" required
                                  placeholder="Ex : Photos insuffisantes, merci d'ajouter au moins 3 photos."></textarea>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn rounded-3 fw-semibold" data-bs-dismiss="modal"
                                style="background:#f3f4f6;color:#6b7280;border:none">Annuler</button>
                        <button type="submit" class="btn rounded-3 fw-semibold"
                                style="background:#ef4444;color:#fff;border:none">Rejeter le bien</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
