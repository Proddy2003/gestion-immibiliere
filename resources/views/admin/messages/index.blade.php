@extends('layouts.dashboard')
@section('title', 'Messages de contact')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
                Messages de contact
            </h1>
            <p class="text-muted mb-0" style="font-size:.875rem">
                {{ $stats['non_lus'] }} message{{ $stats['non_lus'] > 1 ? 's' : '' }} non lu{{ $stats['non_lus'] > 1 ? 's' : '' }} sur {{ $stats['total'] }}
            </p>
        </div>
    </div>

    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        @forelse($messages as $message)
            <div class="p-4 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color:#f3f4f6;{{ !$message->lu ? 'background:#f8fbff' : '' }}">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        @if(!$message->lu)
                            <span class="rounded-circle flex-shrink-0" style="width:8px;height:8px;background:#1a6fc4"></span>
                        @endif
                        <div>
                            <div class="fw-bold" style="font-size:.9rem;color:#1f2937">{{ $message->nom }}</div>
                            <div style="font-size:.78rem;color:#9ca3af">
                                {{ $message->email }} @if($message->telephone) · {{ $message->telephone }} @endif
                                · {{ $message->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-1 flex-shrink-0">
                        @if(!$message->lu)
                            <form action="{{ route('admin.messages.lu', $message) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm rounded-2 px-2 py-1 fw-semibold"
                                        style="background:#e0f7ef;color:#17a876;border:none;font-size:.72rem">
                                    <i class="bi bi-check-lg me-1"></i>Marquer lu
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
                              onsubmit="return confirm('Supprimer ce message ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm rounded-2 px-2 py-1"
                                    style="background:#f3f4f6;color:#6b7280;border:none;font-size:.72rem">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="mb-0" style="font-size:.85rem;color:#374151;line-height:1.6;white-space:pre-line">{{ $message->message }}</p>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-envelope" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                <p class="text-muted mb-0" style="font-size:.875rem">Aucun message reçu</p>
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $messages->links() }}
        </div>
    @endif
@endsection
