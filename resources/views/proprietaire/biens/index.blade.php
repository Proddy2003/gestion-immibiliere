@extends('layouts.dashboard')
@section('title', 'Mes biens')
@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;color:#1f2937">Mes biens</h1>
            <p class="text-muted mb-0" style="font-size:.875rem">{{ $biens->total() }} bien{{ $biens->total()>1?'s':'' }}</p>
        </div>
        <a href="{{ route('proprietaire.biens.create') }}" class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
            <i class="bi bi-plus-lg"></i>Ajouter
        </a>
    </div>
    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Bien</th><th>Type</th><th>Prix</th><th>Statut</th><th>Validé</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($biens as $bien)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ Str::limit($bien->nom,30) }}</div>
                            <div style="font-size:.75rem;color:#9ca3af"><i class="bi bi-geo-alt me-1"></i>{{ $bien->ville }}</div>
                        </td>
                        <td><span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.68rem;font-weight:600">{{ $bien->type_label }}</span></td>
                        <td style="font-size:.845rem;font-weight:600;color:#1a6fc4;white-space:nowrap">{{ $bien->prix_label }}</td>
                        <td><span class="badge-{{ $bien->statut==='libre'?'libre':($bien->statut==='sous_compromis'?'compromis':'vendu') }}">{{ $bien->statut_label }}</span></td>
                        <td>
                            @if($bien->valide)
                                <span class="badge rounded-pill" style="background:#dcfce7;color:#166534;font-size:.68rem"><i class="bi bi-check2"></i> Oui</span>
                            @else
                                <span class="badge rounded-pill" style="background:#fef3dc;color:#92400e;font-size:.68rem"><i class="bi bi-clock"></i> En attente</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('biens.show', $bien) }}" target="_blank" class="btn btn-sm rounded-2 p-1"
                                   style="background:#f3f4f6;color:#374151;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center">
                                    <i class="bi bi-eye" style="font-size:.75rem"></i></a>
                                <a href="{{ route('proprietaire.biens.edit', $bien) }}" class="btn btn-sm rounded-2 p-1"
                                   style="background:#e8f2fd;color:#1a6fc4;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center">
                                    <i class="bi bi-pencil" style="font-size:.75rem"></i></a>
                                <form action="{{ route('proprietaire.biens.destroy', $bien) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm rounded-2 p-1"
                                            style="background:#fdecea;color:#991b1b;border:none;width:28px;height:28px;display:flex;align-items:center;justify-content:center">
                                        <i class="bi bi-trash" style="font-size:.75rem"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-5 text-muted">Aucun bien — <a href="{{ route('proprietaire.biens.create') }}">Ajouter le premier</a></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($biens->hasPages())<div class="d-flex justify-content-center mt-4">{{ $biens->links() }}</div>@endif
@endsection
