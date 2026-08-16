@extends('layouts.dashboard')
@section('title', 'Gestion des dépenses')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Gestion des dépenses
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $depenses->total() }} dépense{{ $depenses->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <button onclick="document.getElementById('modalCreate').style.display='flex'"
                class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Nouvelle dépense
        </button>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total dépenses ce mois', number_format($stats['total_mois'],0,',',' ').' FCFA', 'bi-calendar-month', '#c0392b','#fdecea'],
            ['Total général',          number_format($stats['total_general'],0,',',' ').' FCFA','bi-receipt',        '#e08c1a','#fef3dc'],
            ['Nombre de dépenses',     $stats['nombre'],                                       'bi-list-check',     '#6c5ce7','#f0effe'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-4">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='{{ $color }}'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:1.5rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">{{ $val }}</div>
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
        <form action="{{ route('comptable.depenses.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="categorie" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    <option value="loyer_bureau" {{ request('categorie')==='loyer_bureau' ? 'selected':'' }}>Loyer bureau</option>
                    <option value="salaires"     {{ request('categorie')==='salaires'     ? 'selected':'' }}>Salaires</option>
                    <option value="marketing"    {{ request('categorie')==='marketing'    ? 'selected':'' }}>Marketing</option>
                    <option value="entretien"    {{ request('categorie')==='entretien'    ? 'selected':'' }}>Entretien</option>
                    <option value="fournitures"  {{ request('categorie')==='fournitures'  ? 'selected':'' }}>Fournitures</option>
                    <option value="autre"        {{ request('categorie')==='autre'        ? 'selected':'' }}>Autre</option>
                </select>
            </div>
            @include('partials.periode-champs', ['periode' => $periode, 'uid' => 'depenses'])
            <div class="col-md-2">
                <button type="submit" class="btn rounded-3 fw-semibold w-100"
                        style="background:#1a6fc4;color:#fff;border:none;height:38px;font-size:.855rem">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
            </div>
            @if(request()->anyFilled(['categorie','periode']))
                <div class="col-md-2">
                    <a href="{{ route('comptable.depenses.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th>Libellé</th>
                    <th>Catégorie</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th style="width:80px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($depenses as $depense)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ $depense->libelle }}</div>
                            @if($depense->notes)
                                <div style="font-size:.72rem;color:#9ca3af">{{ Str::limit($depense->notes, 40) }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill" style="background:#fef3dc;color:#e08c1a;font-size:.68rem;font-weight:600">
                                {{ $depense->categorie_label }}
                            </span>
                        </td>
                        <td class="fw-bold" style="color:#c0392b;font-size:.9rem;white-space:nowrap">
                            {{ number_format($depense->montant, 0, ',', ' ') }} FCFA
                        </td>
                        <td style="font-size:.845rem;color:#374151">
                            {{ \Carbon\Carbon::parse($depense->date_depense)->format('d/m/Y') }}
                        </td>
                        <td>
                            <form action="{{ route('comptable.depenses.destroy', $depense) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cette dépense ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm rounded-2 px-2 py-1"
                                        style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-receipt" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucune dépense trouvée</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($depenses->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $depenses->links() }}
        </div>
    @endif

    {{-- Modal Nouvelle Dépense --}}
    <div id="modalCreate" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Nouvelle dépense</h5>
                <button onclick="document.getElementById('modalCreate').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <form action="{{ route('comptable.depenses.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Libellé <span class="text-danger">*</span></label>
                    <input type="text" name="libelle" class="form-control" placeholder="Ex: Loyer bureau août" required />
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Catégorie <span class="text-danger">*</span></label>
                        <select name="categorie" class="form-select" required>
                            <option value="loyer_bureau">Loyer bureau</option>
                            <option value="salaires">Salaires</option>
                            <option value="marketing">Marketing</option>
                            <option value="entretien">Entretien</option>
                            <option value="fournitures">Fournitures</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" name="montant" class="form-control" placeholder="150000" min="0" required />
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date_depense" class="form-control" value="{{ date('Y-m-d') }}" required />
                </div>
                <div class="mb-4">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Informations complémentaires..."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn flex-fill rounded-3 fw-bold"
                            style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none">
                        <i class="bi bi-check-lg me-2"></i>Enregistrer
                    </button>
                    <button type="button" onclick="document.getElementById('modalCreate').style.display='none'"
                            class="btn rounded-3 fw-semibold"
                            style="background:#f3f4f6;color:#6b7280;border:none;padding:.5rem 1.25rem">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
