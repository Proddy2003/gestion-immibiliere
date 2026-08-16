@extends('layouts.dashboard')
@section('title', 'Détail du reversement')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('proprietaire.reversements.index') }}"
           class="btn rounded-3 p-0 d-flex align-items-center justify-content-center flex-shrink-0"
           style="background:#f3f4f6;border:none;color:#374151;width:36px;height:36px">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                {{ $reversement->reference }}
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $reversement->transaction->bien->nom ?? 'Bien inconnu' }}
                @if($reversement->transaction_id)
                    — Contrat #{{ $reversement->transaction_id }}
                @endif
            </p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#1a6fc4'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.95rem;color:#1f2937">
                    <i class="bi bi-cash-coin me-2" style="color:#1a6fc4"></i>Détail
                </h6>
                <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f3f4f6">
                    <span style="font-size:.85rem;color:#6b7280">Propriétaire</span>
                    <span style="font-size:.85rem;color:#374151">{{ auth()->user()->nom_complet }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f3f4f6">
                    <span style="font-size:.85rem;color:#6b7280">Bien</span>
                    <span style="font-size:.85rem;color:#374151">{{ $reversement->transaction->bien->nom ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f3f4f6">
                    <span style="font-size:.85rem;color:#6b7280">Contrat</span>
                    <span style="font-size:.85rem;color:#374151">
                        @if($reversement->transaction)
                            #{{ $reversement->transaction_id }} — {{ $reversement->transaction->type === 'vente' ? 'Vente' : 'Location' }}
                        @else
                            —
                        @endif
                    </span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f3f4f6">
                    <span style="font-size:.85rem;color:#6b7280">Montant reversé</span>
                    <span class="fw-bold" style="font-size:.9rem;color:#1a6fc4">{{ $reversement->montant_formate }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f3f4f6">
                    <span style="font-size:.85rem;color:#6b7280">Statut</span>
                    @if($reversement->statut === 'effectue')
                        <span class="badge rounded-pill" style="background:#e0f7ef;color:#17a876;font-size:.72rem;font-weight:600;padding:.3rem .75rem">Effectué</span>
                    @else
                        <span class="badge rounded-pill" style="background:#fef3dc;color:#e08c1a;font-size:.72rem;font-weight:600;padding:.3rem .75rem">En attente</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:#f3f4f6">
                    <span style="font-size:.85rem;color:#6b7280">Date d'exécution</span>
                    <span style="font-size:.85rem;color:#374151">
                        {{ $reversement->date_execution ? \Carbon\Carbon::parse($reversement->date_execution)->format('d/m/Y') : 'Non effectué pour le moment' }}
                    </span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span style="font-size:.85rem;color:#6b7280">Effectué par</span>
                    <span style="font-size:.85rem;color:#374151">{{ $reversement->effectuePar->prenom ?? '—' }}</span>
                </div>

                <a href="{{ route('proprietaire.reversements.releve', $reversement) }}" target="_blank"
                   class="btn rounded-3 fw-semibold mt-3"
                   style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;padding:.55rem 1.5rem">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Télécharger le relevé
                </a>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);transition:all .2s"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.1)';this.style.borderColor='#17a876'"
                 onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 4px rgba(0,0,0,.04)';this.style.borderColor='#e5e7eb'">
                <h6 class="fw-bold mb-3" style="font-size:.95rem;color:#1f2937">
                    <i class="bi bi-building me-2" style="color:#17a876"></i>Bien concerné
                </h6>
                @if($reversement->transaction && $reversement->transaction->bien)
                    <div class="fw-semibold" style="font-size:.9rem;color:#1f2937">{{ $reversement->transaction->bien->nom }}</div>
                    <div style="font-size:.78rem;color:#9ca3af">{{ $reversement->transaction->bien->ville }}</div>
                    <div class="mt-3 pt-3 border-top" style="border-color:#f3f4f6 !important">
                        <div class="d-flex justify-content-between mb-1" style="font-size:.82rem">
                            <span class="text-muted">Client</span>
                            <span style="color:#374151">{{ $reversement->transaction->client->nom_complet ?? '—' }}</span>
                        </div>
                        <div class="d-flex justify-content-between" style="font-size:.82rem">
                            <span class="text-muted">Taux de commission appliqué</span>
                            <span style="color:#374151">{{ rtrim(rtrim(number_format($reversement->transaction->taux_commission, 2, ',', ' '), '0'), ',') }} %</span>
                        </div>
                    </div>
                @else
                    <p class="text-muted text-center py-3 mb-0" style="font-size:.85rem">Aucun contrat rattaché</p>
                @endif
            </div>
        </div>
    </div>
@endsection
