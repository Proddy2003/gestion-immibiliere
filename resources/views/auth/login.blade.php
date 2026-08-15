@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
    <div style="min-height:100vh;display:flex;align-items:stretch">

        {{-- ══ GAUCHE — Image ══ --}}
        <div class="d-none d-lg-flex flex-column justify-content-end p-5"
             style="flex:1;background:url('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80') center/cover no-repeat;position:relative;overflow:hidden">

            {{-- Overlay dégradé bas --}}
            <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(13,40,80,.85) 0%,rgba(13,40,80,.3) 50%,rgba(0,0,0,.1) 100%)"></div>

            {{-- Texte en bas --}}
            <div style="position:relative;z-index:1">
                <h2 class="fw-bold mb-2" style="font-size:1.8rem;color:#fff;line-height:1.2;letter-spacing:-.02em">
                    Votre bien idéal<br>vous attend ici
                </h2>
                <p style="color:rgba(255,255,255,.7);font-size:.875rem;margin-bottom:1.5rem;max-width:300px;line-height:1.6">
                    Des centaines de biens vérifiés à louer ou acheter au Sénégal.
                </p>
                {{-- Stats --}}
                <div class="d-flex gap-4">
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#7dd3fc;line-height:1">5+</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.55);font-weight:500">Biens disponibles</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.2)"></div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#6ee7b7;line-height:1">2+</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.55);font-weight:500">Clients satisfaits</div>
                    </div>
                    <div style="width:1px;background:rgba(255,255,255,.2)"></div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:#fcd34d;line-height:1">1</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.55);font-weight:500">Agent actif</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ DROITE — Formulaire ══ --}}
        <div class="d-flex align-items-center justify-content-center p-4 p-md-5"
             style="flex:0 0 460px;background:#fff;overflow-y:auto">
            <div style="width:100%;max-width:380px">

                {{-- Titre --}}
                <div class="mb-4">
                    <h1 class="fw-bold mb-1" style="font-size:1.6rem;color:#1f2937;letter-spacing:-.02em">
                        Bon retour ! 👋
                    </h1>
                    <p style="font-size:.9rem;color:#6b7280">
                        Connectez-vous à votre espace JappoImmo
                    </p>
                </div>

                {{-- Erreurs --}}
                @if($errors->any())
                    <div class="d-flex align-items-start gap-2 p-3 rounded-3 mb-4"
                         style="background:#fdecea;border:1px solid #fca5a5">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0 mt-1" style="color:#ef4444;font-size:.9rem"></i>
                        <div style="font-size:.875rem;color:#991b1b">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">
                            Adresse email
                        </label>
                        <div class="d-flex align-items-center rounded-3 px-3"
                             style="border:1.5px solid #e5e7eb;height:46px;transition:all .2s"
                             onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                             onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                            <i class="bi bi-envelope me-2 flex-shrink-0" style="color:#9ca3af;font-size:.9rem"></i>
                            <input type="email" name="email"
                                   class="border-0 w-100 bg-transparent"
                                   style="font-size:.9rem;outline:none;color:#1f2937"
                                   value="{{ old('email') }}"
                                   placeholder="votre@email.com"
                                   autofocus required />
                        </div>
                    </div>

                    {{-- Mot de passe --}}
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label style="font-size:.82rem;font-weight:600;color:#374151">Mot de passe</label>
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   style="font-size:.8rem;color:#1a6fc4;text-decoration:none;font-weight:500">
                                    Oublié ?
                                </a>
                            @endif
                        </div>
                        <div class="d-flex align-items-center rounded-3 px-3"
                             style="border:1.5px solid #e5e7eb;height:46px;transition:all .2s"
                             onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                             onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                            <i class="bi bi-lock me-2 flex-shrink-0" style="color:#9ca3af;font-size:.9rem"></i>
                            <input type="password" name="password" id="pwdInput"
                                   class="border-0 w-100 bg-transparent"
                                   style="font-size:.9rem;outline:none;color:#1f2937"
                                   placeholder="••••••••" required />
                            <button type="button" onclick="togglePwd()"
                                    class="border-0 bg-transparent p-0 ms-2 flex-shrink-0"
                                    style="color:#9ca3af;cursor:pointer;line-height:1">
                                <i class="bi bi-eye" id="eyeIcon" style="font-size:.9rem"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Se souvenir --}}
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <input type="checkbox" name="remember" id="remember"
                               class="form-check-input m-0"
                               style="width:16px;height:16px;cursor:pointer"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" style="font-size:.85rem;color:#6b7280;cursor:pointer;margin-bottom:0">
                            Se souvenir de moi
                        </label>
                    </div>

                    {{-- Bouton --}}
                    <button type="submit"
                            class="btn w-100 fw-bold rounded-3 d-flex align-items-center justify-content-center gap-2"
                            style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:48px;font-size:.95rem;box-shadow:0 4px 16px rgba(26,111,196,.35);transition:all .2s"
                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(26,111,196,.5)'"
                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(26,111,196,.35)'">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Se connecter
                    </button>
                </form>

                {{-- Séparateur --}}
                <div class="d-flex align-items-center gap-3 my-4">
                    <div style="flex:1;height:1px;background:#e5e7eb"></div>
                    <span style="font-size:.78rem;color:#9ca3af;font-weight:500">ou</span>
                    <div style="flex:1;height:1px;background:#e5e7eb"></div>
                </div>

                {{-- Inscription --}}
                <p class="text-center mb-4" style="font-size:.875rem;color:#6b7280">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}"
                       style="color:#1a6fc4;font-weight:700;text-decoration:none"
                       onmouseover="this.style.textDecoration='underline'"
                       onmouseout="this.style.textDecoration='none'">
                        Créer un compte gratuit
                    </a>
                </p>

                {{-- Retour --}}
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
        function togglePwd() {
            const i = document.getElementById('pwdInput');
            const e = document.getElementById('eyeIcon');
            i.type = i.type === 'password' ? 'text' : 'password';
            e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
        }
    </script>
@endpush
