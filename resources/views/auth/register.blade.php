@extends('layouts.app')
@section('title', 'Inscription')

@section('content')
    <div style="min-height:100vh;display:flex;align-items:stretch">

        {{-- ══ GAUCHE — Image ══ --}}
        <div class="d-none d-lg-flex flex-column justify-content-end p-5"
             style="flex:1;background:url('https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&q=80') center/cover no-repeat;position:relative;overflow:hidden">

            <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,40,80,.88) 0%,rgba(13,40,80,.3) 50%,rgba(0,0,0,.1) 100%)"></div>

            <div style="position:relative;z-index:1">
                <h2 class="fw-bold mb-2" style="font-size:1.8rem;color:#fff;line-height:1.2;letter-spacing:-.02em">
                    Rejoignez JappoImmo<br>dès aujourd'hui
                </h2>
                <p style="color:rgba(255,255,255,.7);font-size:.875rem;margin-bottom:1.5rem;max-width:300px;line-height:1.6">
                    Accédez à des centaines de biens immobiliers vérifiés au Sénégal.
                </p>
                <div class="d-flex gap-4">
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#7dd3fc;line-height:1">5+</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.55);font-weight:500">Biens disponibles</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.2)"></div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#6ee7b7;line-height:1">Gratuit</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.55);font-weight:500">Inscription</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.2)"></div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#fcd34d;line-height:1">100%</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.55);font-weight:500">Sécurisé</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ DROITE — Formulaire ══ --}}
        <div class="d-flex align-items-center justify-content-center p-4 p-md-5"
             style="flex:0 0 520px;background:#fff;overflow-y:auto">
            <div style="width:100%;max-width:440px">

                {{-- Logo mobile --}}
                <div class="d-lg-none text-center mb-4">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                             style="width:36px;height:36px;background:linear-gradient(135deg,#1a6fc4,#17a876)">
                            <i class="bi bi-building-fill text-white" style="font-size:.85rem"></i>
                        </div>
                        <span style="font-size:1.25rem;font-weight:800;color:#1a6fc4;letter-spacing:-.5px">
                        ISI<span style="color:#17a876">IMMO</span>
                    </span>
                    </a>
                </div>

                {{-- Titre --}}
                <div class="mb-4">
                    <h1 class="fw-bold mb-1" style="font-size:1.5rem;color:#1f2937;letter-spacing:-.02em">
                        Créer un compte 🏠
                    </h1>
                    <p style="font-size:.9rem;color:#6b7280">
                        Rejoignez JappoImmo gratuitement
                    </p>
                </div>

                {{-- Erreurs --}}
                @if($errors->any())
                    <div class="d-flex align-items-start gap-2 p-3 rounded-3 mb-3"
                         style="background:#fdecea;border:1px solid #fca5a5">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0 mt-1" style="color:#ef4444;font-size:.9rem"></i>
                        <div style="font-size:.875rem;color:#991b1b">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    {{-- Nom + Prénom --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">Nom</label>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="border:1.5px solid {{ $errors->has('nom') ? '#ef4444' : '#e5e7eb' }};height:44px;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                <i class="bi bi-person me-2 flex-shrink-0" style="color:#9ca3af;font-size:.85rem"></i>
                                <input type="text" name="nom" class="border-0 w-100 bg-transparent"
                                       style="font-size:.875rem;outline:none;color:#1f2937"
                                       value="{{ old('nom') }}" placeholder="Votre nom" required />
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">Prénom</label>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="border:1.5px solid {{ $errors->has('prenom') ? '#ef4444' : '#e5e7eb' }};height:44px;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                <i class="bi bi-person me-2 flex-shrink-0" style="color:#9ca3af;font-size:.85rem"></i>
                                <input type="text" name="prenom" class="border-0 w-100 bg-transparent"
                                       style="font-size:.875rem;outline:none;color:#1f2937"
                                       value="{{ old('prenom') }}" placeholder="Votre prénom" required />
                            </div>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">Adresse email</label>
                        <div class="d-flex align-items-center rounded-3 px-3"
                             style="border:1.5px solid {{ $errors->has('email') ? '#ef4444' : '#e5e7eb' }};height:44px;transition:all .2s"
                             onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                             onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                            <i class="bi bi-envelope me-2 flex-shrink-0" style="color:#9ca3af;font-size:.85rem"></i>
                            <input type="email" name="email" class="border-0 w-100 bg-transparent"
                                   style="font-size:.875rem;outline:none;color:#1f2937"
                                   value="{{ old('email') }}" placeholder="votre@email.com" required />
                        </div>
                    </div>

                    {{-- Téléphone --}}
                    <div class="mb-3">
                        <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">Téléphone</label>
                        <div class="d-flex align-items-center rounded-3 px-3"
                             style="border:1.5px solid #e5e7eb;height:44px;transition:all .2s"
                             onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                             onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                            <i class="bi bi-telephone me-2 flex-shrink-0" style="color:#9ca3af;font-size:.85rem"></i>
                            <input type="tel" name="telephone" class="border-0 w-100 bg-transparent"
                                   style="font-size:.875rem;outline:none;color:#1f2937"
                                   value="{{ old('telephone') }}" placeholder="+221 77 000 00 00" />
                        </div>
                    </div>

                    {{-- Rôle --}}
                    <div class="mb-3">
                        <label class="d-block mb-2" style="font-size:.82rem;font-weight:600;color:#374151">
                            Je suis un...
                        </label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" name="role" id="role_client" value="client" class="d-none role-radio"
                                    {{ old('role','client') === 'client' ? 'checked' : '' }}>
                                <label for="role_client" class="d-flex align-items-center gap-2 p-3 rounded-3 cursor-pointer role-label"
                                       style="border:1.5px solid {{ old('role','client') === 'client' ? '#1a6fc4' : '#e5e7eb' }};background:{{ old('role','client') === 'client' ? '#e8f2fd' : '#fff' }};cursor:pointer;transition:all .2s">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                         style="width:32px;height:32px;background:{{ old('role','client') === 'client' ? '#1a6fc4' : '#f3f4f6' }}">
                                        <i class="bi bi-person-fill" style="font-size:.85rem;color:{{ old('role','client') === 'client' ? '#fff' : '#9ca3af' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="font-size:.82rem;color:#1f2937">Client</div>
                                        <div style="font-size:.72rem;color:#9ca3af">Cherche un bien</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" name="role" id="role_proprietaire" value="proprietaire" class="d-none role-radio"
                                    {{ old('role') === 'proprietaire' ? 'checked' : '' }}>
                                <label for="role_proprietaire" class="d-flex align-items-center gap-2 p-3 rounded-3 role-label"
                                       style="border:1.5px solid {{ old('role') === 'proprietaire' ? '#1a6fc4' : '#e5e7eb' }};background:{{ old('role') === 'proprietaire' ? '#e8f2fd' : '#fff' }};cursor:pointer;transition:all .2s">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                         style="width:32px;height:32px;background:{{ old('role') === 'proprietaire' ? '#1a6fc4' : '#f3f4f6' }}">
                                        <i class="bi bi-building-fill" style="font-size:.85rem;color:{{ old('role') === 'proprietaire' ? '#fff' : '#9ca3af' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="font-size:.82rem;color:#1f2937">Propriétaire</div>
                                        <div style="font-size:.72rem;color:#9ca3af">Publie des biens</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Mot de passe --}}
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">Mot de passe</label>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="border:1.5px solid #e5e7eb;height:44px;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                <i class="bi bi-lock me-2 flex-shrink-0" style="color:#9ca3af;font-size:.85rem"></i>
                                <input type="password" name="password" id="pwd1" class="border-0 w-100 bg-transparent"
                                       style="font-size:.875rem;outline:none;color:#1f2937"
                                       placeholder="••••••••" required />
                                <button type="button" onclick="toggle('pwd1','eye1')" class="border-0 bg-transparent p-0 ms-1 flex-shrink-0" style="color:#9ca3af;cursor:pointer">
                                    <i class="bi bi-eye" id="eye1" style="font-size:.85rem"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">Confirmation</label>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="border:1.5px solid #e5e7eb;height:44px;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                <i class="bi bi-lock me-2 flex-shrink-0" style="color:#9ca3af;font-size:.85rem"></i>
                                <input type="password" name="password_confirmation" id="pwd2" class="border-0 w-100 bg-transparent"
                                       style="font-size:.875rem;outline:none;color:#1f2937"
                                       placeholder="••••••••" required />
                                <button type="button" onclick="toggle('pwd2','eye2')" class="border-0 bg-transparent p-0 ms-1 flex-shrink-0" style="color:#9ca3af;cursor:pointer">
                                    <i class="bi bi-eye" id="eye2" style="font-size:.85rem"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Bouton --}}
                    <button type="submit"
                            class="btn w-100 fw-bold rounded-3 d-flex align-items-center justify-content-center gap-2"
                            style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:48px;font-size:.95rem;box-shadow:0 4px 16px rgba(26,111,196,.35);transition:all .2s"
                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(26,111,196,.5)'"
                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(26,111,196,.35)'">
                        <i class="bi bi-person-plus-fill"></i>
                        Créer mon compte
                    </button>
                </form>

                {{-- Séparateur --}}
                <div class="d-flex align-items-center gap-3 my-3">
                    <div style="flex:1;height:1px;background:#e5e7eb"></div>
                    <span style="font-size:.78rem;color:#9ca3af;font-weight:500">ou</span>
                    <div style="flex:1;height:1px;background:#e5e7eb"></div>
                </div>

                <p class="text-center mb-3" style="font-size:.875rem;color:#6b7280">
                    Déjà un compte ?
                    <a href="{{ route('login') }}"
                       style="color:#1a6fc4;font-weight:700;text-decoration:none"
                       onmouseover="this.style.textDecoration='underline'"
                       onmouseout="this.style.textDecoration='none'">
                        Se connecter
                    </a>
                </p>

                <div class="text-center">
                    <a href="{{ route('home') }}"
                       class="d-inline-flex align-items-center gap-1 text-decoration-none"
                       style="font-size:.82rem;color:#9ca3af;transition:color .2s"
                       onmouseover="this.style.color='#1a6fc4'"
                       onmouseout="this.style.color='#9ca3af'">
                        <i class="bi bi-arrow-left" style="font-size:.75rem"></i>
                        Retour à l'accueil
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle password
        function toggle(inputId, iconId) {
            const i = document.getElementById(inputId);
            const e = document.getElementById(iconId);
            i.type = i.type === 'password' ? 'text' : 'password';
            e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
        }

        // Rôle sélection
        document.querySelectorAll('.role-radio').forEach(radio => {
            radio.addEventListener('change', () => {
                document.querySelectorAll('.role-label').forEach(label => {
                    const isChecked = document.getElementById(label.getAttribute('for')).checked;
                    label.style.borderColor = isChecked ? '#1a6fc4' : '#e5e7eb';
                    label.style.background  = isChecked ? '#e8f2fd' : '#fff';
                    const icon = label.querySelector('i');
                    const box  = label.querySelector('.rounded-2');
                    box.style.background  = isChecked ? '#1a6fc4' : '#f3f4f6';
                    icon.style.color      = isChecked ? '#fff' : '#9ca3af';
                });
            });
        });
    </script>
@endpush
