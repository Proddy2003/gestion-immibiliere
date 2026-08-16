@extends('layouts.dashboard')
@section('title', 'Mes contrats')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Mes contrats
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $transactions->total() }} contrat{{ $transactions->total() > 1 ? 's' : '' }}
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
                @forelse($transactions as $transaction)
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">{{ Str::limit($transaction->bien->nom ?? '-', 28) }}</div>
                            <div style="font-size:.72rem;color:#9ca3af"><i class="bi bi-geo-alt me-1"></i>{{ $transaction->bien->ville ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill" style="background:{{ $transaction->type==='vente' ? '#e0f7ef':'#e8f2fd' }};color:{{ $transaction->type==='vente' ? '#17a876':'#1a6fc4' }};font-size:.68rem;font-weight:600">
                                {{ $transaction->type === 'vente' ? 'Vente' : 'Location' }}
                            </span>
                        </td>
                        <td class="fw-bold" style="color:#1a6fc4;font-size:.9rem;white-space:nowrap">{{ $transaction->montant_formate }}</td>
                        <td style="font-size:.845rem;color:#374151">{{ \Carbon\Carbon::parse($transaction->date_transaction)->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $sConfig = ['en_cours'=>['#fef3dc','#e08c1a','En cours'],'finalisee'=>['#e0f7ef','#17a876','Finalisé'],'annulee'=>['#fdecea','#ef4444','Annulé']];
                                [$sbg,$sc,$sl] = $sConfig[$transaction->statut] ?? ['#f3f4f6','#6b7280',$transaction->statut];
                            @endphp
                            <span class="badge rounded-pill" style="background:{{ $sbg }};color:{{ $sc }};font-size:.72rem;font-weight:600;padding:.3rem .75rem">{{ $sl }}</span>
                        </td>
                        <td>
                            <a href="{{ route('client.contrats.document', $transaction) }}" target="_blank"
                               class="btn btn-sm rounded-2 px-2 py-1" style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.75rem" title="Voir le contrat">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-file-earmark-text" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Vous n'avez aucun contrat pour le moment</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($transactions->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $transactions->links() }}
        </div>
    @endif
@endsection
