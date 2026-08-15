@extends('layouts.dashboard')
@section('title', 'Mon profil')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">
            Mon profil
        </h1>
        <p class="text-muted mb-0" style="font-size:.875rem">
            Gérez vos informations personnelles, votre mot de passe et votre compte.
        </p>
    </div>

    <div class="row g-4">
        {{-- Informations personnelles --}}
        <div class="col-lg-7">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <h6 class="fw-bold mb-1" style="font-size:.95rem;color:#1f2937">
                    <i class="bi bi-person-fill me-2" style="color:#1a6fc4"></i>Informations personnelles
                </h6>
                <p class="text-muted mb-3" style="font-size:.8rem">Mettez à jour votre nom, prénom, téléphone et adresse email.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $user->prenom) }}" required autofocus />
                            @error('prenom') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom', $user->nom) }}" required />
                            @error('nom') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Téléphone</label>
                        <input type="tel" name="telephone" class="form-control" value="{{ old('telephone', $user->telephone) }}" placeholder="+221 77 000 00 00" />
                        @error('telephone') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Adresse email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required />
                        @error('email') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2" style="font-size:.8rem;color:#6b7280">
                                Votre adresse email n'est pas vérifiée.
                                <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 align-baseline" style="font-size:.8rem">
                                        Renvoyer le lien de vérification.
                                    </button>
                                </form>
                                @if (session('status') === 'verification-link-sent')
                                    <div class="text-success mt-1">Un nouveau lien de vérification a été envoyé.</div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <button type="submit" class="btn rounded-3 fw-semibold"
                                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;padding:.55rem 1.5rem">
                            <i class="bi bi-check-lg me-1"></i>Enregistrer
                        </button>
                        @if (session('status') === 'profile-updated')
                            <span style="font-size:.85rem;color:#17a876;font-weight:600">
                                <i class="bi bi-check-circle-fill me-1"></i>Enregistré.
                            </span>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Mot de passe --}}
            <div class="p-4 rounded-3 mt-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <h6 class="fw-bold mb-1" style="font-size:.95rem;color:#1f2937">
                    <i class="bi bi-lock-fill me-2" style="color:#1a6fc4"></i>Mot de passe
                </h6>
                <p class="text-muted mb-3" style="font-size:.8rem">Utilisez un mot de passe long et unique pour sécuriser votre compte.</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control" autocomplete="current-password" />
                        @error('current_password', 'updatePassword') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control" autocomplete="new-password" />
                            @error('password', 'updatePassword') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" style="font-size:.82rem;font-weight:600;color:#374151">Confirmation</label>
                            <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" />
                            @error('password_confirmation', 'updatePassword') <div class="text-danger mt-1" style="font-size:.78rem">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <button type="submit" class="btn rounded-3 fw-semibold"
                                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;font-size:.875rem;padding:.55rem 1.5rem">
                            <i class="bi bi-check-lg me-1"></i>Mettre à jour
                        </button>
                        @if (session('status') === 'password-updated')
                            <span style="font-size:.85rem;color:#17a876;font-weight:600">
                                <i class="bi bi-check-circle-fill me-1"></i>Enregistré.
                            </span>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Compte --}}
        <div class="col-lg-5">
            <div class="p-4 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <div class="text-center mb-3">
                    <img src="{{ $user->avatar_url }}" class="rounded-circle mb-2"
                         style="width:72px;height:72px;object-fit:cover;border:3px solid #e5e7eb" alt="" />
                    <div class="fw-bold" style="font-size:1rem;color:#1f2937">{{ $user->nom_complet }}</div>
                    <span class="badge rounded-pill mt-1" style="background:#e8f2fd;color:#1a6fc4;font-size:.72rem">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
            </div>

            <div class="p-4 rounded-3 mt-4" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                <h6 class="fw-bold mb-1" style="font-size:.95rem;color:#1f2937">
                    <i class="bi bi-info-circle-fill me-2" style="color:#6b7280"></i>Gestion du compte
                </h6>
                <p class="text-muted mb-0" style="font-size:.8rem">
                    La suppression d'un compte est une action réservée à l'administration. Contactez un administrateur si besoin.
                </p>
            </div>
        </div>
    </div>
@endsection
