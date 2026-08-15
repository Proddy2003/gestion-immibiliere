<footer style="background:#0f172a;color:#cbd5e1;margin-top:4rem">
    <div style="line-height:0;overflow:hidden">
        <svg viewBox="0 0 1440 50" xmlns="http://www.w3.org/2000/svg"
             style="width:100%;height:50px;display:block;background:#f8f9fb">
            <path d="M0,25 C400,55 1040,0 1440,25 L1440,50 L0,50 Z" fill="#0f172a"/>
        </svg>
    </div>
    <div style="max-width:1200px;margin:0 auto;padding:3rem 1.5rem 0">
        <div class="row g-4 g-lg-5 pb-4" style="border-bottom:1px solid #1e293b">

            {{-- Brand --}}
            <div class="col-12 col-md-6 col-lg-4">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3">
                    <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:linear-gradient(135deg,#1a6fc4,#17a876)">
                        <i class="bi bi-building-fill text-white" style="font-size:.9rem"></i>
                    </div>
                    <span style="font-size:1.3rem;font-weight:800;letter-spacing:-.5px;color:#f1f5f9">
                        Jappo<span style="color:#17a876">Immo</span>
                    </span>
                </a>
                <p style="font-size:.875rem;color:#94a3b8;line-height:1.75;max-width:300px">
                    La plateforme immobilière de référence au Sénégal. Trouvez, louez ou vendez vos biens en toute simplicité et transparence.
                </p>
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                       style="width:36px;height:36px;background:#1e293b;color:#94a3b8;transition:all .2s;font-size:.9rem"
                       onmouseover="this.style.background='#1877F2';this.style.color='#fff'"
                       onmouseout="this.style.background='#1e293b';this.style.color='#94a3b8'">
                        <i class="bi bi-facebook"></i></a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                       style="width:36px;height:36px;background:#1e293b;color:#94a3b8;transition:all .2s;font-size:.9rem"
                       onmouseover="this.style.background='#000';this.style.color='#fff'"
                       onmouseout="this.style.background='#1e293b';this.style.color='#94a3b8'">
                        <i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                       style="width:36px;height:36px;background:#1e293b;color:#94a3b8;transition:all .2s;font-size:.9rem"
                       onmouseover="this.style.background='#E1306C';this.style.color='#fff'"
                       onmouseout="this.style.background='#1e293b';this.style.color='#94a3b8'">
                        <i class="bi bi-instagram"></i></a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                       style="width:36px;height:36px;background:#1e293b;color:#94a3b8;transition:all .2s;font-size:.9rem"
                       onmouseover="this.style.background='#0A66C2';this.style.color='#fff'"
                       onmouseout="this.style.background='#1e293b';this.style.color='#94a3b8'">
                        <i class="bi bi-linkedin"></i></a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                       style="width:36px;height:36px;background:#1e293b;color:#94a3b8;transition:all .2s;font-size:.9rem"
                       onmouseover="this.style.background='#25D366';this.style.color='#fff'"
                       onmouseout="this.style.background='#1e293b';this.style.color='#94a3b8'">
                        <i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            {{-- Navigation --}}
            <div class="col-6 col-md-3 col-lg-2">
                <h6 style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#475569;margin-bottom:1rem">Navigation</h6>
                <ul class="list-unstyled mb-0">
                    @foreach([['home','Accueil'],['biens.index','Annonces'],['login','Connexion'],['register','Inscription']] as [$r,$l])
                        <li class="mb-2">
                            <a href="{{ route($r) }}" class="text-decoration-none d-flex align-items-center gap-2"
                               style="font-size:.875rem;color:#94a3b8;transition:color .2s"
                               onmouseover="this.style.color='#17a876'" onmouseout="this.style.color='#94a3b8'">
                                <i class="bi bi-chevron-right" style="font-size:.65rem;color:#17a876"></i>{{ $l }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Catégories --}}
            <div class="col-6 col-md-3 col-lg-2">
                <h6 style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#475569;margin-bottom:1rem">Catégories</h6>
                <ul class="list-unstyled mb-0">
                    @foreach(['appartement'=>'Appartements','villa'=>'Villas','terrain'=>'Terrains','commerce'=>'Commerces','bureau'=>'Bureaux'] as $type => $label)
                        <li class="mb-2">
                            <a href="{{ route('biens.index', ['type' => $type]) }}"
                               class="text-decoration-none d-flex align-items-center gap-2"
                               style="font-size:.875rem;color:#94a3b8;transition:color .2s"
                               onmouseover="this.style.color='#17a876'" onmouseout="this.style.color='#94a3b8'">
                                <i class="bi bi-chevron-right" style="font-size:.65rem;color:#17a876"></i>{{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Contact --}}
            <div class="col-12 col-lg-4">
                <h6 style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#475569;margin-bottom:1rem">Contact</h6>
                <ul class="list-unstyled mb-3">
                    <li class="mb-3 d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:32px;height:32px;background:#1e293b">
                            <i class="bi bi-geo-alt-fill" style="color:#17a876;font-size:.85rem"></i>
                        </div>
                        <span style="font-size:.875rem;color:#94a3b8;line-height:1.5">
                            Institut Supérieur d'Informatique<br>Dakar, Sénégal
                        </span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:32px;height:32px;background:#1e293b">
                            <i class="bi bi-telephone-fill" style="color:#17a876;font-size:.85rem"></i>
                        </div>
                        <a href="tel:+221338000000" style="font-size:.875rem;color:#94a3b8;text-decoration:none">
                            +221 33 800 00 00
                        </a>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:32px;height:32px;background:#1e293b">
                            <i class="bi bi-envelope-fill" style="color:#17a876;font-size:.85rem"></i>
                        </div>
                        <a href="mailto:contact@jappoimmo.sn" style="font-size:.875rem;color:#94a3b8;text-decoration:none">
                            contact@jappoimmo.sn
                        </a>
                    </li>
                </ul>
                <div style="background:#1e293b;border-radius:.75rem;padding:1rem">
                    <p style="font-size:.8rem;color:#64748b;margin-bottom:.6rem;font-weight:500">
                        <i class="bi bi-envelope me-1" style="color:#17a876"></i>Recevoir nos nouvelles annonces
                    </p>
                    <div class="input-group">
                        <input type="email" class="form-control border-0"
                               style="background:#0f172a;color:#e2e8f0;font-size:.8rem;border-radius:.5rem 0 0 .5rem"
                               placeholder="votre@email.com" />
                        <button class="btn fw-semibold"
                                style="background:linear-gradient(135deg,#1a6fc4,#17a876);color:#fff;border:none;font-size:.8rem;padding:.5rem .875rem;border-radius:0 .5rem .5rem 0">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bas --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
            <p class="mb-0" style="font-size:.8rem;color:#475569">
                © {{ date('Y') }} <span style="color:#17a876;font-weight:700">JappoImmo</span>
                · Institut Supérieur d'Informatique · Tous droits réservés
            </p>
            <div class="d-flex gap-3 flex-wrap">
                <a href="#" style="font-size:.78rem;color:#475569;text-decoration:none"
                   onmouseover="this.style.color='#17a876'" onmouseout="this.style.color='#475569'">Confidentialité</a>
                <a href="#" style="font-size:.78rem;color:#475569;text-decoration:none"
                   onmouseover="this.style.color='#17a876'" onmouseout="this.style.color='#475569'">CGU</a>
                <a href="#" style="font-size:.78rem;color:#475569;text-decoration:none"
                   onmouseover="this.style.color='#17a876'" onmouseout="this.style.color='#475569'">Mentions légales</a>
            </div>
        </div>
    </div>
</footer>
