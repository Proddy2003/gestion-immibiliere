@extends('layouts.dashboard')
@section('title', "Paramètres de l'agence")

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Paramètres de l'agence
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            Ces informations apparaissent sur les documents générés (quittances, contrats).
        </p>
    </div>

    <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);max-width:640px;margin:0 auto">
        <form method="POST" action="{{ route('admin.parametres.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Nom de l'agence</label>
                <input type="text" name="nom_agence" class="form-control" value="{{ old('nom_agence', $parametres->nom_agence) }}" required />
                @error('nom_agence') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Email de contact</label>
                    <input type="email" name="email_contact" class="form-control" value="{{ old('email_contact', $parametres->email_contact) }}" />
                    @error('email_contact') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                </div>
                <div class="col-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $parametres->telephone) }}" />
                    @error('telephone') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-8">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Adresse</label>
                    <input type="text" name="adresse" class="form-control" value="{{ old('adresse', $parametres->adresse) }}" />
                    @error('adresse') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                </div>
                <div class="col-4">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Ville</label>
                    <input type="text" name="ville" class="form-control" value="{{ old('ville', $parametres->ville) }}" />
                    @error('ville') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Taux de commission (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="taux_commission" class="form-control"
                       value="{{ old('taux_commission', $parametres->taux_commission) }}" style="max-width:160px" required />
                @error('taux_commission') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $parametres->description) }}</textarea>
                @error('description') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn rounded-3 fw-semibold"
                        style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;padding:.55rem 1.5rem">
                    <i class="bi bi-check-lg me-1"></i>Enregistrer
                </button>
                @if(session('success'))
                    <span style="font-size:.85rem;color:#17a876;font-weight:600">
                        <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                    </span>
                @endif
            </div>
        </form>
    </div>
@endsection
