<div class="section-wrapper">
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">

            {{-- Image --}}
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="position-relative h-100" style="min-height:400px;">
                    <div class="position-absolute border border-primary rounded-3"
                         style="top:20px;left:20px;width:100%;height:100%;
                                border-width:3px !important;z-index:0;
                                border-color:rgba(46,134,193,0.4) !important;"></div>
                    <div class="position-absolute rounded-3 overflow-hidden shadow-lg"
                         style="top:0;left:0;width:calc(100% - 20px);
                                height:calc(100% - 20px);z-index:1;">
                        <img src="Front_template/img/about.jpg" alt="À propos"
                             class="w-100 h-100" style="object-fit:cover;">
                    </div>
                </div>
            </div>

            {{-- Texte --}}
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">

                <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-2"
                     style="background:rgba(46,134,193,0.08);
                            border:1px solid rgba(46,134,193,0.3);
                            border-radius:4px;">
                    <span class="rounded-circle d-inline-block"
                          style="width:6px;height:6px;background:#2e86c1;"></span>
                    <span class="fw-semibold"
                          style="font-size:0.72rem;letter-spacing:3px;
                                 text-transform:uppercase;color:#2e86c1;">
                        À propos de nous
                    </span>
                </div>

                <h2 class="fw-bold mb-4" style="color:#0a2d45;font-size:2rem;line-height:1.2;">
                    Bienvenue au
                    <span style="-webkit-text-stroke:1.5px #2e86c1;color:transparent;">
                        CFPTI Tozeur
                    </span>
                </h2>

                <p class="mb-3" style="color:#4a6080;line-height:1.8;font-size:0.95rem;
                                       border-left:3px solid #2e86c1;padding-left:16px;">
                    Nous vous accueillons au CFPTI Tozeur, un centre de formation dédié au
                    développement de vos compétences professionnelles. Nous proposons des
                    formations pratiques et de qualité adaptées aux besoins du marché.
                </p>

                <p class="mb-4" style="color:#4a6080;line-height:1.8;font-size:0.95rem;">
                    Grâce à une approche pédagogique moderne, nos formations vous permettent
                    d'acquérir des compétences solides en développement informatique et de
                    réussir votre insertion professionnelle.
                </p>

                <div class="row g-3 mb-4">
                    @foreach([
                        ['fa-chalkboard-teacher','Formateurs qualifiés'],
                        ['fa-certificate','Certificat reconnu'],
                        ['fa-laptop-code','Formations pratiques'],
                        ['fa-users','Suivi personnalisé'],
                    ] as $item)
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                 style="width:32px;height:32px;
                                        background:rgba(46,134,193,0.1);
                                        border:1px solid rgba(46,134,193,0.2);">
                                <i class="fa {{ $item[0] }}" style="color:#2e86c1;font-size:12px;"></i>
                            </div>
                            <span style="font-size:0.85rem;color:#0a2d45;font-weight:600;">
                                {{ $item[1] }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('about') }}"
                   class="btn fw-bold px-4 py-3 text-white"
                   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                          border:none;border-radius:6px;font-size:0.88rem;">
                    <i class="fa fa-arrow-right me-2"></i>Découvrir plus
                </a>
            </div>
        </div>
    </div>
</div>
</div>