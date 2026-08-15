@extends('layouts.dashboard')
@section('title', 'Mes visites')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;color:#1f2937">Mes visites</h1>
            <p class="text-muted mb-0" style="font-size:.875rem">{{ $visites->total() }} visite{{ $visites->total()>1?'s':'' }}</p>
        </div>
        <a href="{{ route('biens.index') }}"
           class="btn rounded-3 fw-semibold d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
            <i class="bi bi-search"></i>Trouver un bien
        </a>
    </div>

    {{-- KPIs --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['En attente',  $stats['en_attente'], '#fef3dc','#e08c1a','bi-hourglass-split'],
            ['Confirmées',  $stats['confirmee'],  '#e0f7ef','#17a876','bi-calendar-check-fill'],
            ['Finalisées',  $stats['finalisee'],  '#e8f2fd','#1a6fc4','bi-check-circle-fill'],
            ['Annulées',    $stats['annulee'],    '#fdecea','#ef4444','bi-x-circle-fill'],
        ] as [$label,$count,$bg,$color,$icon])
            <div class="col-6 col-xl-3">
                <div class="p-3 rounded-3 text-center" style="background:{{ $bg }};border:1.5px solid {{ $color }}22">
                    <i class="bi {{ $icon }}" style="font-size:1.2rem;color:{{ $color }};display:block;margin-bottom:.25rem"></i>
                    <div style="font-size:1.5rem;font-weight:800;color:{{ $color }};line-height:1">{{ $count }}</div>
                    <div style="font-size:.75rem;font-weight:600;color:{{ $color }}">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Liste --}}
    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        @forelse($visites as $visite)
            @php
                $statusConfig = [
                    'en_attente' => ['#fef3dc','#e08c1a','En attente','bi-hourglass-split'],
                    'confirmee'  => ['#e0f7ef','#17a876','Confirmée','bi-calendar-check-fill'],
                    'finalisee'  => ['#e8f2fd','#1a6fc4','Finalisée','bi-check-circle-fill'],
                    'annulee'    => ['#fdecea','#ef4444','Annulée','bi-x-circle-fill'],
                ];
                [$bg,$color,$label,$icon] = $statusConfig[$visite->statut] ?? ['#f3f4f6','#6b7280',$visite->statut,'bi-question-circle'];
            @endphp
            <div class="d-flex align-items-center gap-3 p-3 {{ !$loop->last ? 'border-bottom' : '' }}"
                 style="border-color:#f3f4f6;transition:background .15s"
                 onmouseover="this.style.background='#f8f9fb'"
                 onmouseout="this.style.background='transparent'">

                {{-- Icône statut --}}
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:46px;height:46px;background:{{ $bg }}">
                    <i class="bi {{ $icon }}" style="font-size:1.1rem;color:{{ $color }}"></i>
                </div>

                {{-- Infos --}}
                <div class="flex-grow-1" style="min-width:0">
                    <div class="fw-bold text-truncate" style="font-size:.9rem;color:#1f2937">
                        {{ Str::limit($visite->bien->nom ?? 'Bien supprimé', 40) }}
                    </div>
                    <div class="d-flex flex-wrap gap-3 mt-1" style="font-size:.75rem;color:#9ca3af">
                        <span><i class="bi bi-geo-alt me-1"></i>{{ $visite->bien->ville ?? '' }}</span>
                        <span><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($visite->date_souhaitee)->format('d/m/Y à H:i') }}</span>
                        @if($visite->message)
                            <span class="text-truncate" style="max-width:200px">
                    <i class="bi bi-chat-dots me-1"></i>{{ Str::limit($visite->message, 30) }}
                </span>
                        @endif
                    </div>
                </div>

                {{-- Statut + action --}}
                <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0">
            <span class="badge rounded-pill"
                  style="background:{{ $bg }};color:{{ $color }};font-size:.72rem;font-weight:600;padding:.28rem .7rem">
                {{ $label }}
            </span>
                    @if($visite->statut === 'en_attente')
                        <form action="{{ route('client.visites.destroy', $visite) }}" method="POST"
                              onsubmit="return confirm('Annuler cette demande de visite ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm rounded-2 px-2 py-1"
                                    style="background:#fdecea;color:#ef4444;border:none;font-size:.72rem;font-weight:600">
                                <i class="bi bi-x-lg me-1"></i>Annuler
                            </button>
                        </form>
                    @elseif($visite->statut === 'confirmee')
                        <a href="{{ route('biens.show', $visite->bien) }}"
                           class="btn btn-sm rounded-2 px-2 py-1"
                           style="background:#e8f2fd;color:#1a6fc4;border:none;font-size:.72rem;font-weight:600">
                            <i class="bi bi-eye me-1"></i>Voir le bien
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-calendar-x" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                <h6 class="fw-bold mb-2" style="color:#6b7280">Aucune visite planifiée</h6>
                <p class="text-muted mb-3" style="font-size:.875rem">Trouvez un bien et demandez une visite !</p>
                <a href="{{ route('biens.index') }}" class="btn rounded-3 fw-semibold px-4"
                   style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem">
                    <i class="bi bi-search me-2"></i>Voir les annonces
                </a>
            </div>
        @endforelse
    </div>

    @if($visites->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $visites->links() }}</div>
    @endif
@endsection
