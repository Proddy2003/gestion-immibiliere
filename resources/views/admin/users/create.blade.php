@extends('layouts.dashboard')
@section('title', 'Nouvel utilisateur')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Nouvel utilisateur
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            Créer un compte pour n'importe quel rôle, y compris Agent, Comptable ou Admin.
        </p>
    </div>

    <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04);max-width:560px;margin:0 auto">
        @if($errors->any())
            <div class="alert alert-danger rounded-3" style="font-size:.85rem">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Prénom</label>
                    <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required autofocus />
                </div>
                <div class="col-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Nom</label>
                    <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required />
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required />
            </div>

            <div class="mb-3">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="+221 77 000 00 00" />
            </div>

            <div class="mb-3">
                <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Rôle</label>
                <select name="role" class="form-select" required>
                    <option value="">— Sélectionner un rôle —</option>
                    @foreach(['client'=>'Client','proprietaire'=>'Propriétaire','agent'=>'Agent','comptable'=>'Comptable','admin'=>'Administrateur'] as $value => $label)
                        <option value="{{ $value }}" {{ old('role')===$value ? 'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Mot de passe</label>
                    <input type="password" name="password" class="form-control" required autocomplete="new-password" />
                </div>
                <div class="col-6">
                    <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Confirmation</label>
                    <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" />
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn rounded-3 fw-semibold"
                        style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;padding:.55rem 1.5rem">
                    <i class="bi bi-check-lg me-1"></i>Créer l'utilisateur
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn rounded-3 fw-semibold"
                   style="background:#f3f4f6;color:#6b7280;border:none;font-size:.875rem;padding:.55rem 1.5rem">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection
