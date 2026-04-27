<div class="section-wrapper">
<div class="container-xxl py-5">
    <div class="container">

        {{-- Titre --}}
        <div class="text-center wow fadeInUp mb-5" data-wow-delay="0.1s">
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-2"
                 style="background:rgba(46,134,193,0.08);
                        border:1px solid rgba(46,134,193,0.3);
                        border-radius:4px;">
                <span class="rounded-circle d-inline-block"
                      style="width:6px;height:6px;background:#2e86c1;"></span>
                <span class="fw-semibold"
                      style="font-size:0.72rem;letter-spacing:3px;
                             text-transform:uppercase;color:#2e86c1;">
                    Contact
                </span>
            </div>
            <h2 class="fw-bold" style="color:#0a2d45;font-size:2rem;">
                Contactez
                <span style="-webkit-text-stroke:1.5px #2e86c1;color:transparent;">nous</span>
            </h2>
            <p class="text-muted mx-auto mt-2" style="max-width:500px;font-size:0.92rem;">
                Une question ? Nous sommes là pour vous répondre.
            </p>
        </div>

        <div class="row g-5">

            {{-- Infos + Map --}}
            <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">

                {{-- Infos contact --}}
                <div class="mb-4">
                    @foreach([
                        ['fa-map-marker-alt','Adresse','Route de Nefta, Tozeur 2200, Tunisie'],
                        ['fa-phone-alt','Téléphone','+216 76 452 XXX'],
                        ['fa-envelope','Email','contact@cfpti-tozeur.tn'],
                        ['fa-clock','Horaires','Lun – Ven : 8h00 – 17h00'],
                    ] as $info)
                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                             style="width:42px;height:42px;
                                    background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.25);">
                            <i class="fa {{ $info[0] }}" style="color:#2e86c1;font-size:14px;"></i>
                        </div>
                        <div>
                            <div class="fw-bold" style="color:#0a2d45;font-size:0.85rem;">
                                {{ $info[1] }}
                            </div>
                            <div style="color:#4a6080;font-size:0.82rem;margin-top:2px;">
                                {{ $info[2] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Map --}}
                <div class="rounded-3 overflow-hidden"
                     style="border:1px solid rgba(46,134,193,0.2);height:220px;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3300.0!2d8.1335!3d33.9197!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzPCsDU1JzEwLjkiTiA4wrAwOCcwMC42IkU!5e0!3m2!1sfr!2stn!4v1620000000000!5m2!1sfr!2stn"
                        width="100%" height="220"
                        style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>

            {{-- Formulaire --}}
            <div class="col-lg-7 wow fadeInUp" data-wow-delay="0.3s">
                <div class="rounded-4 p-4 p-lg-5"
                     style="background:#ffffff;
                            border:1px solid rgba(46,134,193,0.12);
                            box-shadow:0 4px 24px rgba(10,45,69,0.06);">

                    @if(session('success'))
                        <div class="rounded-3 py-2 px-3 mb-4 small"
                             style="background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.3);
                                    color:#1a5276;">
                            <i class="fa fa-check-circle me-1"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact') }}">
                        @csrf

                        <div class="row g-3">

                            {{-- Nom --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"
                                       style="font-size:0.78rem;color:#4a6080;
                                              text-transform:uppercase;letter-spacing:1px;">
                                    Nom complet
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"
                                          style="background:rgba(46,134,193,0.06);
                                                 border:1px solid rgba(46,134,193,0.2);
                                                 border-right:none;color:#2e86c1;
                                                 border-radius:6px 0 0 6px;">
                                        <i class="fa fa-user" style="font-size:12px;"></i>
                                    </span>
                                    <input type="text" name="name"
                                           class="form-control"
                                           placeholder="Votre nom"
                                           style="border:1px solid rgba(46,134,193,0.2);
                                                  border-left:none;border-radius:0 6px 6px 0;
                                                  font-size:0.88rem;"
                                           required>
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold"
                                       style="font-size:0.78rem;color:#4a6080;
                                              text-transform:uppercase;letter-spacing:1px;">
                                    Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"
                                          style="background:rgba(46,134,193,0.06);
                                                 border:1px solid rgba(46,134,193,0.2);
                                                 border-right:none;color:#2e86c1;
                                                 border-radius:6px 0 0 6px;">
                                        <i class="fa fa-envelope" style="font-size:12px;"></i>
                                    </span>
                                    <input type="email" name="email"
                                           class="form-control"
                                           placeholder="votre@email.com"
                                           style="border:1px solid rgba(46,134,193,0.2);
                                                  border-left:none;border-radius:0 6px 6px 0;
                                                  font-size:0.88rem;"
                                           required>
                                </div>
                            </div>

                            {{-- Sujet --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold"
                                       style="font-size:0.78rem;color:#4a6080;
                                              text-transform:uppercase;letter-spacing:1px;">
                                    Sujet
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"
                                          style="background:rgba(46,134,193,0.06);
                                                 border:1px solid rgba(46,134,193,0.2);
                                                 border-right:none;color:#2e86c1;
                                                 border-radius:6px 0 0 6px;">
                                        <i class="fa fa-tag" style="font-size:12px;"></i>
                                    </span>
                                    <input type="text" name="subject"
                                           class="form-control"
                                           placeholder="Objet de votre message"
                                           style="border:1px solid rgba(46,134,193,0.2);
                                                  border-left:none;border-radius:0 6px 6px 0;
                                                  font-size:0.88rem;">
                                </div>
                            </div>

                            {{-- Message --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold"
                                       style="font-size:0.78rem;color:#4a6080;
                                              text-transform:uppercase;letter-spacing:1px;">
                                    Message
                                </label>
                                <textarea name="message" rows="5"
                                          class="form-control"
                                          placeholder="Écrivez votre message ici..."
                                          style="border:1px solid rgba(46,134,193,0.2);
                                                 border-radius:6px;font-size:0.88rem;
                                                 resize:none;"
                                          required></textarea>
                            </div>

                            {{-- Bouton --}}
                            <div class="col-12">
                                <button type="submit"
                                        class="btn fw-bold px-5 py-3 text-white w-100"
                                        style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                               border:none;border-radius:6px;
                                               font-size:0.88rem;letter-spacing:0.5px;">
                                    <i class="fa fa-paper-plane me-2"></i>
                                    Envoyer le message
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
</div>