@extends('layouts.dashboard')
@section('title', 'Reversements propriétaires')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Reversements propriétaires
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $reversements->total() }} reversement{{ $reversements->total() > 1 ? 's' : '' }} au total
            </p>
        </div>
        <button onclick="document.getElementById('modalCreate').style.display='flex'"
                class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;box-shadow:0 2px 8px rgba(26,111,196,.3)">
            <i class="bi bi-plus-lg"></i>Nouveau reversement
        </button>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['En attente',        $stats['en_attente'],                                    'bi-hourglass-split', '#e08c1a','#fef3dc'],
            ['Montant dû',        number_format($stats['total_du'],0,',',' ').' FCFA',      'bi-cash-coin',       '#c0392b','#fdecea'],
            ['Total versé',       number_format($stats['total_verse'],0,',',' ').' FCFA',   'bi-check-circle-fill','#17a876','#e0f7ef'],
        ] as [$label,$val,$icon,$color,$bg])
            <div class="col-6 col-xl-4">
                <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1" style="font-size:.75rem;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">{{ $label }}</p>
                            <div style="font-size:1.4rem;font-weight:800;color:{{ $color }};line-height:1;letter-spacing:-.02em">{{ $val }}</div>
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
        <form action="{{ route('comptable.reversements.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="statut" class="form-select border-0 rounded-3" style="background:#f3f4f6;font-size:.855rem;height:38px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')==='en_attente' ? 'selected':'' }}>En attente</option>
                    <option value="effectue"   {{ request('statut')==='effectue'   ? 'selected':'' }}>Effectué</option>
                </select>
            </div>
            @if(request()->filled('statut'))
                <div class="col-md-2">
                    <a href="{{ route('comptable.reversements.index') }}" class="btn rounded-3 fw-semibold w-100"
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
                    <th>Propriétaire</th>
                    <th>Période</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th style="width:160px">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($reversements as $reversement)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                {{ $reversement->proprietaire->nom_complet ?? 'Propriétaire inconnu' }}
                            </div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $reversement->proprietaire->email ?? '' }}</div>
                        </td>
                        <td style="font-size:.845rem;color:#374151">
                            {{ \Carbon\Carbon::parse($reversement->periode_debut)->format('d/m/Y') }}
                            —
                            {{ \Carbon\Carbon::parse($reversement->periode_fin)->format('d/m/Y') }}
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">
                            {{ number_format($reversement->montant, 0, ',', ' ') }} FCFA
                        </td>
                        <td>
                            @if($reversement->statut === 'effectue')
                                <span class="badge rounded-pill" style="background:#e0f7ef;color:#17a876;font-size:.72rem;font-weight:600;padding:.3rem .75rem">Effectué</span>
                            @else
                                <span class="badge rounded-pill" style="background:#fef3dc;color:#e08c1a;font-size:.72rem;font-weight:600;padding:.3rem .75rem">En attente</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                @if($reversement->statut === 'en_attente')
                                    <form action="{{ route('comptable.reversements.marquer-effectue', $reversement) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                                style="background:#e0f7ef;color:#17a876;border:none;font-size:.75rem">
                                            <i class="bi bi-check-lg me-1"></i>Marquer versé
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('comptable.reversements.destroy', $reversement) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce reversement ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm rounded-2 px-2 py-1"
                                            style="background:#fdecea;color:#ef4444;border:none;font-size:.75rem">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-arrow-left-right" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun reversement trouvé</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($reversements->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $reversements->appends(request()->query())->links() }}
        </div>
    @endif

    {{-- Modal Nouveau Reversement --}}
    <div id="modalCreate" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center">
        <div class="rounded-3 p-4" style="background:#fff;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2)">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bold mb-0" style="color:#1f2937">Nouveau reversement</h5>
                <button onclick="document.getElementById('modalCreate').style.display='none'"
                        style="background:#f3f4f6;border:none;width:32px;height:32px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-x-lg" style="font-size:.8rem"></i>
                </button>
            </div>
            <form action="{{ route('comptable.reversements.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Propriétaire <span class="text-danger">*</span></label>
                    <select name="proprietaire_id" class="form-select" required>
                        <option value="">— Sélectionner un propriétaire —</option>
                        @foreach($proprietaires as $proprietaire)
                            <option value="{{ $proprietaire->id }}">{{ $proprietaire->nom_complet }} — {{ $proprietaire->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Début période <span class="text-danger">*</span></label>
                        <input type="date" name="periode_debut" class="form-control" required />
                    </div>
                    <div class="col-6">
                        <label class="form-label">Fin période <span class="text-danger">*</span></label>
                        <input type="date" name="periode_fin" class="form-control" required />
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                    <input type="number" name="montant" class="form-control" placeholder="350000" min="0" required />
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
