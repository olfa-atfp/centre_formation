<!-- Carousel Start -->
<div class="position-relative overflow-hidden" style="min-height:100vh;">
    <div class="owl-carousel header-carousel">

        {{-- Slide 1 --}}
        <div class="position-relative" style="min-height:100vh;">

            {{-- Image fond --}}
            <img src="Front_template/img/carousel-1.jpg" alt=""
                 class="w-100 h-100 position-absolute top-0 start-0"
                 style="object-fit:cover;min-height:100vh;filter:brightness(0.55) saturate(1.2);">

            {{-- Overlay --}}
            <div class="position-absolute top-0 start-0 w-100 h-100"
                 style="background:linear-gradient(135deg,
                            rgba(10,29,45,0.80) 0%,
                            rgba(10,29,45,0.50) 50%,
                            rgba(46,134,193,0.10) 100%);
                        z-index:1;"></div>

            {{-- Ligne décorative gauche --}}
            <div class="position-absolute top-0 bottom-0 start-0"
                 style="width:4px;
                        background:linear-gradient(to bottom,transparent,#2e86c1,transparent);
                        z-index:2;"></div>

            {{-- Grille de points --}}
            <div class="position-absolute d-none d-lg-grid"
                 style="right:5%;top:15%;z-index:2;
                        display:grid !important;
                        grid-template-columns:repeat(6,1fr);gap:18px;">
                @for($i=0;$i<36;$i++)
                    <div class="rounded-circle"
                         style="width:3px;height:3px;background:rgba(46,134,193,0.4);"></div>
                @endfor
            </div>

            {{-- Contenu --}}
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="z-index:3;padding-top:80px;">
                <div class="container">
                    <div class="row align-items-center g-5">

                        {{-- Gauche --}}
                        <div class="col-lg-7">

                            {{-- Tag --}}
                            <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-2"
                                 style="background:rgba(46,134,193,0.12);
                                        border:1px solid rgba(46,134,193,0.4);
                                        border-radius:4px;">
                                <span class="rounded-circle d-inline-block"
                                      style="width:6px;height:6px;background:#2e86c1;"></span>
                                <span class="fw-semibold"
                                      style="font-size:0.72rem;letter-spacing:3px;
                                             text-transform:uppercase;color:#2e86c1;">
                                    Formations Professionnelles
                            </div>

                            {{-- Titre --}}
                            <div class="overflow-hidden mb-2">
                                <h1 class="text-white fw-bold animated slideInDown mb-0"
                                    style="font-size:clamp(2.2rem,5vw,4.5rem);
                                           line-height:1;letter-spacing:-2px;">
                                    Développez
                                </h1>
                            </div>
                            <div class="overflow-hidden mb-2">
                                <h1 class="fw-bold animated slideInDown mb-0"
                                    style="font-size:clamp(2.2rem,5vw,4.5rem);
                                           line-height:1;letter-spacing:-2px;
                                           -webkit-text-stroke:2px #2e86c1;
                                           color:transparent;">
                                    Vos Compétences
                                </h1>
                            </div>
                            <div class="overflow-hidden mb-4">
                                <h1 class="text-white fw-bold animated slideInDown mb-0"
                                    style="font-size:clamp(2.2rem,5vw,4.5rem);
                                           line-height:1;letter-spacing:-2px;opacity:0.25;">
                                    Avec Nous
                                </h1>
                            </div>

                            {{-- Description --}}
                            <p class="mb-4"
                               style="font-size:0.95rem;color:rgba(255,255,255,0.65);
                                      max-width:460px;line-height:1.9;
                                      border-left:2px solid #2e86c1;padding-left:16px;">
                                Le CFPTI Tozeur vous propose des formations pratiques
                                et encadrées pour maîtriser les métiers du développement
                                informatique et réussir votre insertion professionnelle.
                            </p>

                            {{-- Boutons --}}
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                                <a href="{{ route('about') }}"
                                   class="btn fw-bold px-4 py-3 text-white"
                                   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                          border:none;border-radius:4px;
                                          font-size:0.88rem;letter-spacing:0.5px;">
                                    <i class="fa fa-graduation-cap me-2"></i>Découvrir plus
                                </a>
                                <a href="{{ route('register') }}"
                                   class="btn fw-semibold px-4 py-3"
                                   style="background:transparent;
                                          border:1px solid rgba(255,255,255,0.3);
                                          color:rgba(255,255,255,0.85);
                                          border-radius:4px;font-size:0.88rem;">
                                    <i class="fa fa-user-plus me-2"></i>S'inscrire maintenant
                                </a>
                            </div>

                            {{-- Stats --}}
                            <div class="d-flex align-items-center gap-4">
                                <div>
                                    
                                    <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);
                                                text-transform:uppercase;letter-spacing:2px;margin-top:4px;">
                                        
                                    </div>
                                </div>
                                <div style="width:1px;height:32px;background:rgba(255,255,255,0.12);"></div>
                                <div>
                                    
                                    <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);
                                                text-transform:uppercase;letter-spacing:2px;margin-top:4px;">
                                       
                                    </div>
                                </div>
                                <div style="width:1px;height:32px;background:rgba(255,255,255,0.12);"></div>
                                <div>
                                   
                                    <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);
                                                text-transform:uppercase;letter-spacing:2px;margin-top:4px;">
                                       
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Carte droite --}}
                        <div class="col-lg-5 d-none d-lg-block">
                            <div class="rounded-3 p-4"
                                 style="background:rgba(255,255,255,0.05);
                                        border:1px solid rgba(255,255,255,0.08);">

                                <div class="fw-semibold mb-3"
                                     style="font-size:0.68rem;letter-spacing:3px;
                                            text-transform:uppercase;color:#2e86c1;">
                                    Nos programmes
                                </div>

                                @foreach([
                                    ['fa-laptop-code','Développement Web','HTML · CSS · JS · PHP · Laravel'],
                                    ['fa-database','Base de Données','MySQL · PostgreSQL · MongoDB'],
                                    ['fa-mobile-alt','Développement Mobile','Android · React Native · Flutter'],
                                    
                                ] as $i => $prog)
                                <div class="d-flex align-items-center gap-3 rounded-3 p-3 mb-2"
                                     style="background:rgba(46,134,193,{{ max(0.05, 0.15 - $i*0.03) }});
                                            border:1px solid rgba(46,134,193,{{ max(0.05, 0.2 - $i*0.03) }});">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 flex-shrink-0"
                                         style="width:36px;height:36px;background:rgba(46,134,193,0.25);">
                                        <i class="fa {{ $prog[0] }}" style="color:#2e86c1;font-size:13px;"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="text-white fw-semibold" style="font-size:0.83rem;">
                                            {{ $prog[1] }}
                                        </div>
                                        <div style="color:rgba(255,255,255,0.4);font-size:0.7rem;margin-top:2px;">
                                            {{ $prog[2] }}
                                        </div>
                                    </div>
                                    <i class="fa fa-chevron-right" style="color:rgba(46,134,193,0.5);font-size:10px;"></i>
                                </div>
                                @endforeach

                                <a href="{{ route('course') }}"
                                   class="btn w-100 fw-semibold text-white mt-2 py-2"
                                   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                          border:none;border-radius:6px;font-size:0.85rem;">
                                    Voir toutes les formations
                                    <i class="fa fa-arrow-right ms-2" style="font-size:11px;"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Slide 2 --}}
        <div class="position-relative" style="min-height:100vh;">

            <img src="Front_template/img/carousel-2.jpg" alt=""
                 class="w-100 h-100 position-absolute top-0 start-0"
                 style="object-fit:cover;min-height:85vh;filter:brightness(0.55) saturate(1.2);">

            <div class="position-absolute top-0 start-0 w-100 h-100"
                 style="background:linear-gradient(135deg,
                            rgba(10,29,45,0.80) 0%,
                            rgba(10,29,45,0.50) 50%,
                            rgba(46,134,193,0.10) 100%);
                        z-index:1;"></div>

            <div class="position-absolute top-0 bottom-0 start-0"
                 style="width:4px;
                        background:linear-gradient(to bottom,transparent,#2e86c1,transparent);
                        z-index:2;"></div>

            <div class="position-absolute d-none d-lg-grid"
                 style="right:5%;top:15%;z-index:2;
                        display:grid !important;
                        grid-template-columns:repeat(6,1fr);gap:18px;">
                @for($i=0;$i<36;$i++)
                    <div class="rounded-circle"
                         style="width:3px;height:3px;background:rgba(46,134,193,0.4);"></div>
                @endfor
            </div>

            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                 style="z-index:3;padding-top:80px;">
                <div class="container">
                    <div class="row align-items-center g-5">

                        <div class="col-lg-7">

                            <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-2"
                                 style="background:rgba(46,134,193,0.12);
                                        border:1px solid rgba(46,134,193,0.4);
                                        border-radius:4px;">
                                <span class="rounded-circle d-inline-block"
                                      style="width:6px;height:6px;background:#2e86c1;"></span>
                                <span class="fw-semibold"
                                      style="font-size:0.72rem;letter-spacing:3px;
                                             text-transform:uppercase;color:#2e86c1;">
                                    Formateurs Expérimentés
                                </span>
                            </div>

                            <div class="overflow-hidden mb-2">
                                <h1 class="text-white fw-bold animated slideInDown mb-0"
                                    style="font-size:clamp(2.2rem,5vw,4.5rem);
                                           line-height:1;letter-spacing:-2px;">
                                    Apprenez avec
                                </h1>
                            </div>
                            <div class="overflow-hidden mb-2">
                                <h1 class="fw-bold animated slideInDown mb-0"
                                    style="font-size:clamp(2.2rem,5vw,4.5rem);
                                           line-height:1;letter-spacing:-2px;
                                           -webkit-text-stroke:2px #2e86c1;
                                           color:transparent;">
                                    Les Meilleurs
                                </h1>
                            </div>
                            <div class="overflow-hidden mb-4">
                                <h1 class="text-white fw-bold animated slideInDown mb-0"
                                    style="font-size:clamp(2.2rem,5vw,4.5rem);
                                           line-height:1;letter-spacing:-2px;opacity:0.25;">
                                    Experts
                                </h1>
                            </div>

                            <p class="mb-4"
                               style="font-size:0.95rem;color:rgba(255,255,255,0.65);
                                      max-width:460px;line-height:1.9;
                                      border-left:2px solid #2e86c1;padding-left:16px;">
                                Apprenez en présentiel avec des formateurs certifiés
                                et développez des compétences recherchées sur le
                                marché du travail tunisien et international.
                            </p>

                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                                <a href="{{ route('about') }}"
                                   class="btn fw-bold px-4 py-3 text-white"
                                   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                          border:none;border-radius:4px;
                                          font-size:0.88rem;letter-spacing:0.5px;">
                                    <i class="fa fa-graduation-cap me-2"></i>Découvrir plus
                                </a>
                                <a href="{{ route('register') }}"
                                   class="btn fw-semibold px-4 py-3"
                                   style="background:transparent;
                                          border:1px solid rgba(255,255,255,0.3);
                                          color:rgba(255,255,255,0.85);
                                          border-radius:4px;font-size:0.88rem;">
                                    <i class="fa fa-user-plus me-2"></i>S'inscrire maintenant
                                </a>
                            </div>

                            <div class="d-flex align-items-center gap-4">
                                <div>
                                    
                                    <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);
                                                text-transform:uppercase;letter-spacing:2px;margin-top:4px;">
                                       
                                    </div>
                                </div>
                                <div style="width:1px;height:32px;background:rgba(255,255,255,0.12);"></div>
                                <div>
                                   
                                    <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);
                                                text-transform:uppercase;letter-spacing:2px;margin-top:4px;">
                                       
                                    </div>
                                </div>
                                <div style="width:1px;height:32px;background:rgba(255,255,255,0.12);"></div>
                                <div>
                                    
                                    <div style="font-size:0.68rem;color:rgba(255,255,255,0.4);
                                                text-transform:uppercase;letter-spacing:2px;margin-top:4px;">
                                       
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Carte formateurs --}}
                        <div class="col-lg-5 d-none d-lg-block">
                            <div class="rounded-3 p-4"
                                 style="background:rgba(255,255,255,0.05);
                                        border:1px solid rgba(255,255,255,0.08);">

                                <div class="fw-semibold mb-3"
                                     style="font-size:0.68rem;letter-spacing:3px;
                                            text-transform:uppercase;color:#2e86c1;">
                                    Notre équipe
                                </div>

                                @foreach([
                                    ['O','Olfa Talbi','Développement Web'],
                                    ['M','Mohamed Sarsout','Développement Web'],
                                    ['M','Mohamed Bouneb','Développement Web'],
                                    ['R','Ramzi Hadhri','Développement Web'],
                                ] as $f)
                                <div class="d-flex align-items-center gap-3 rounded-3 p-3 mb-2"
                                     style="border:1px solid rgba(255,255,255,0.06);">
                                    <div class="d-flex align-items-center justify-content-center rounded-2 fw-bold text-white flex-shrink-0"
                                         style="width:36px;height:36px;font-size:13px;
                                                background:linear-gradient(135deg,#1a5276,#2e86c1);">
                                        {{ $f[0] }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="text-white fw-semibold" style="font-size:0.83rem;">
                                            {{ $f[1] }}
                                        </div>
                                        <div style="color:rgba(255,255,255,0.4);font-size:0.7rem;margin-top:2px;">
                                            {{ $f[2] }}
                                        </div>
                                    </div>
                                    <i class="fa fa-chevron-right"
                                       style="color:rgba(46,134,193,0.5);font-size:10px;"></i>
                                </div>
                                @endforeach

                                <a href="{{ route('team') }}"
                                   class="btn w-100 fw-semibold text-white mt-2 py-2"
                                   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                          border:none;border-radius:6px;font-size:0.85rem;">
                                    Voir notre équipe
                                    <i class="fa fa-arrow-right ms-2" style="font-size:11px;"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- Carousel End -->