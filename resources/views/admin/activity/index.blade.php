@extends('layouts.dashboard')
@section('title', 'Journal des activités')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Journal des activités
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            {{ $logs->total() }} action{{ $logs->total() > 1 ? 's' : '' }} enregistrée{{ $logs->total() > 1 ? 's' : '' }}
            &mdash; qui a fait quoi, quand, sur quel élément.
        </p>
    </div>

    <div class="rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;overflow:hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Élément</th>
                </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="font-size:.82rem;color:#6b7280;white-space:nowrap">
                            {{ $log->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.845rem;color:#1f2937">
                                {{ $log->user->nom_complet ?? 'Système' }}
                            </div>
                            @if($log->user)
                                <span class="badge rounded-pill" style="background:#f3f4f6;color:#6b7280;font-size:.65rem">{{ ucfirst($log->user->role) }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill" style="background:#e8f2fd;color:#1a6fc4;font-size:.72rem;font-weight:600;padding:.3rem .75rem">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td style="font-size:.845rem;color:#374151">{{ $log->subject_label }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-clock-history" style="font-size:2.5rem;color:#d1d5db;display:block;margin-bottom:.75rem"></i>
                            <p class="text-muted mb-0" style="font-size:.875rem">Aucune activité enregistrée pour le moment</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($logs->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $logs->links() }}
        </div>
    @endif
@endsection
