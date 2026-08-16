@extends('layouts.dashboard')
@section('title', 'Mes paiements')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Mes paiements
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $paiements->total() }} paiement{{ $paiements->total() > 1 ? 's' : '' }}
        </p>
    </div>

    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Bien</th>
                    <th>Type</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th style="width:60px"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($paiements as $paiement)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ Str::limit($paiement->bien->nom ?? '-', 25) }}</div>
                            <div style="font-size:.72rem;color:#9ca3af">{{ $paiement->bien->ville ?? '' }}</div>
                        </td>
                        <td style="font-size:.82rem;color:#6b7280">{{ $paiement->type_frais_label }}</td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">{{ number_format($paiement->montant,0,',',' ') }} FCFA</td>
                        <td style="font-size:.845rem;color:#374151">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $s = ['en_attente'=>['#fef3dc','#e08c1a','En attente'],'valide'=>['#e0f7ef','#17a876','Validé'],'annule'=>['#fdecea','#ef4444','Annulé']];
                                [$bg,$c,$l] = $s[$paiement->statut] ?? ['#f3f4f6','#6b7280',$paiement->statut];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $bg }};color:{{ $c }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">{{ $l }}</span>
                        </td>
                        <td>
                            @if($paiement->statut === 'valide')
                                <a href="{{ route('client.paiements.quittance', $paiement) }}" target="_blank"
                                   class="btn btn-sm rounded-2 px-2 py-1" style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem" title="Télécharger la quittance">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-credit-card" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucun paiement pour le moment</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($paiements->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $paiements->links() }}</div>
    @endif
@endsection
