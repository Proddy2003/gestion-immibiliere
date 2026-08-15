@extends('layouts.app')
@section('title', 'Contact')

@section('content')

    {{-- ════════════ HERO ════════════ --}}
    <section style="
    background:
        linear-gradient(135deg, rgba(13,40,80,.80) 0%, rgba(5,60,40,.70) 100%),
        url('https://images.unsplash.com/photo-1486325212027-8081e485255e?w=1600&q=80') center/cover no-repeat;
    padding:4rem 0 3.5rem;position:relative;overflow:hidden">
        <div class="container text-center" style="position:relative;z-index:1">
        <span class="badge rounded-pill px-3 py-2 mb-3 d-inline-block"
              style="background:rgba(255,255,255,.15);color:#fff;font-size:.78rem;font-weight:600;border:1px solid rgba(255,255,255,.2)">
            <i class="bi bi-telephone-fill me-1" style="color:#7dd3fc"></i>Contactez-nous
        </span>
            <h1 class="fw-bold mb-2" style="font-size:2.2rem;color:#fff;letter-spacing:-.03em">
                Nous sommes là pour vous
            </h1>
            <p style="font-size:.95rem;color:rgba(255,255,255,.8);max-width:450px;margin:0 auto">
                Une question, une demande ? Notre équipe vous répond dans les plus brefs délais.
            </p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-5 justify-content-center">

            {{-- ── Infos contact ── --}}
            <div class="col-lg-4">
                <h3 class="fw-bold mb-4" style="font-size:1.3rem;color:#1f2937;letter-spacing:-.02em">
                    Informations de contact
                </h3>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['bi-geo-alt-fill','#1a6fc4','#e8f2fd','Adresse','Institut Supérieur d\'Informatique<br>Dakar, Sénégal'],
                        ['bi-telephone-fill','#17a876','#e0f7ef','Téléphone','+221 33 800 00 00'],
                        ['bi-envelope-fill','#e08c1a','#fef3dc','Email','contact@jappoimmo.sn'],
                        ['bi-clock-fill','#6c5ce7','#f0effe','Horaires','Lun–Ven : 8h–18h<br>Sam : 9h–13h'],
                    ] as [$icon,$color,$bg,$title,$value])
                        <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                             style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 1px 4px rgba(0,0,0,.04)">
                            <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                 style="width:40px;height:40px;background:{{ $bg }}">
                                <i class="bi {{ $icon }}" style="font-size:.95rem;color:{{ $color }}"></i>
                            </div>
                            <div>
                                <div class="fw-bold mb-1" style="font-size:.82rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
                                    {{ $title }}
                                </div>
                                <div style="font-size:.875rem;color:#374151;line-height:1.6">{!! $value !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Réseaux sociaux --}}
                <div class="mt-4">
                    <p class="fw-bold mb-3" style="font-size:.82rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em">
                        Suivez-nous
                    </p>
                    <div class="d-flex gap-2">
                        @foreach([
                            ['bi-facebook','#1877F2'],
                            ['bi-twitter-x','#000'],
                            ['bi-instagram','#E1306C'],
                            ['bi-linkedin','#0A66C2'],
                            ['bi-whatsapp','#25D366'],
                        ] as [$icon,$color])
                            <a href="#" class="d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                               style="width:38px;height:38px;background:#f3f4f6;color:#6b7280;transition:all .2s;border:1.5px solid #e5e7eb;font-size:.9rem"
                               onmouseover="this.style.background='{{ $color }}';this.style.color='#fff';this.style.borderColor='{{ $color }}'"
                               onmouseout="this.style.background='#f3f4f6';this.style.color='#6b7280';this.style.borderColor='#e5e7eb'">
                                <i class="bi {{ $icon }}"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- ── Formulaire ── --}}
            <div class="col-lg-7">
                <div class="p-4 p-md-5 rounded-3" style="background:#fff;border:1.5px solid #e5e7eb;box-shadow:0 2px 12px rgba(0,0,0,.06)">
                    <h3 class="fw-bold mb-1" style="font-size:1.3rem;color:#1f2937;letter-spacing:-.02em">
                        Envoyez-nous un message
                    </h3>
                    <p class="text-muted mb-4" style="font-size:.875rem">
                        Nous vous répondrons dans les 24 heures.
                    </p>

                    @if(session('success'))
                        <div class="d-flex align-items-center gap-2 p-3 rounded-3 mb-4"
                             style="background:#dcfce7;border:1px solid #86efac">
                            <i class="bi bi-check-circle-fill" style="color:#16a34a"></i>
                            <span style="font-size:.875rem;color:#166534;font-weight:500">
                        {{ session('success') }}
                    </span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact') }}">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">
                                    Nom complet
                                </label>
                                <div class="d-flex align-items-center rounded-3 px-3"
                                     style="border:1.5px solid #e5e7eb;height:46px;transition:all .2s"
                                     onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                     onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                    <i class="bi bi-person me-2" style="color:#9ca3af;font-size:.9rem"></i>
                                    <input type="text" name="nom" class="border-0 w-100 bg-transparent"
                                           style="font-size:.875rem;outline:none;color:#1f2937"
                                           placeholder="Votre nom" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">
                                    Email
                                </label>
                                <div class="d-flex align-items-center rounded-3 px-3"
                                     style="border:1.5px solid #e5e7eb;height:46px;transition:all .2s"
                                     onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                     onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                    <i class="bi bi-envelope me-2" style="color:#9ca3af;font-size:.9rem"></i>
                                    <input type="email" name="email" class="border-0 w-100 bg-transparent"
                                           style="font-size:.875rem;outline:none;color:#1f2937"
                                           placeholder="votre@email.com" required />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">
                                Sujet
                            </label>
                            <div class="d-flex align-items-center rounded-3 px-3"
                                 style="border:1.5px solid #e5e7eb;height:46px;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                                <i class="bi bi-chat-dots me-2" style="color:#9ca3af;font-size:.9rem"></i>
                                <input type="text" name="sujet" class="border-0 w-100 bg-transparent"
                                       style="font-size:.875rem;outline:none;color:#1f2937"
                                       placeholder="Sujet de votre message" required />
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="d-block mb-1" style="font-size:.82rem;font-weight:600;color:#374151">
                                Message
                            </label>
                            <div class="rounded-3 px-3 py-2"
                                 style="border:1.5px solid #e5e7eb;transition:all .2s"
                                 onfocusin="this.style.borderColor='#1a6fc4';this.style.boxShadow='0 0 0 3px rgba(26,111,196,.12)'"
                                 onfocusout="this.style.borderColor='#e5e7eb';this.style.boxShadow='none'">
                            <textarea name="message" class="border-0 w-100 bg-transparent"
                                      style="font-size:.875rem;outline:none;color:#1f2937;resize:none;min-height:120px"
                                      placeholder="Décrivez votre demande..." required></textarea>
                            </div>
                        </div>

                        <button type="submit"
                                class="btn w-100 fw-bold rounded-3 d-flex align-items-center justify-content-center gap-2"
                                style="background:linear-gradient(135deg,#1a6fc4,#0d4f8f);color:#fff;border:none;height:48px;font-size:.95rem;box-shadow:0 4px 16px rgba(26,111,196,.35);transition:all .2s"
                                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(26,111,196,.5)'"
                                onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 16px rgba(26,111,196,.35)'">
                            <i class="bi bi-send-fill"></i>
                            Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
