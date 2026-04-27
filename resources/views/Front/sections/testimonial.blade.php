<div class="section-wrapper">
<div class="container-xxl py-5">
    <div class="container">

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
                    Témoignages
                </span>
            </div>
            <h2 class="fw-bold" style="color:#0a2d45;font-size:2rem;">
                Ce que disent nos
                <span style="-webkit-text-stroke:1.5px #2e86c1;color:transparent;">apprenants</span>
            </h2>
            <p class="text-muted mx-auto mt-2" style="max-width:500px;font-size:0.92rem;">
                Découvrez les retours d'expérience de nos anciens apprenants.
            </p>
        </div>

        <div class="owl-carousel testimonial-carousel position-relative">

            @foreach([
                ['testimonial-1.jpg','Sana Ben Ali','Développeuse Web',
                 'La formation en développement web m\'a beaucoup aidée à comprendre les bases du front-end et du back-end. Les cours sont clairs et les formateurs très disponibles.'],
                ['testimonial-2.jpg','Yassine Trabelsi','Développeur Mobile',
                 'J\'ai appris à créer des applications mobiles de A à Z grâce à cette formation. Les projets pratiques m\'ont vraiment permis de progresser rapidement.'],
                ['testimonial-3.jpg','Mariem Khelil','Chef de projet IT',
                 'Grâce à cette formation, j\'ai pu changer de carrière et entrer dans le domaine du développement web. L\'accompagnement est excellent et très motivant.'],
                ['testimonial-4.jpg','Khalil Mansouri','Freelance Dev',
                 'Les cours de développement full-stack sont très complets. J\'ai maintenant les compétences pour travailler en freelance et gérer mes propres projets clients.'],
            ] as $t)
            <div class="testimonial-item px-2">
                <div class="rounded-4 p-4 h-100"
                     style="background:#ffffff;
                            border:1px solid rgba(46,134,193,0.12);
                            box-shadow:0 4px 20px rgba(10,45,69,0.06);">

                    {{-- Quote icon --}}
                    <div class="mb-3">
                        <i class="fa fa-quote-left" style="font-size:1.5rem;color:rgba(46,134,193,0.2);"></i>
                    </div>

                    <p class="mb-4" style="color:#4a6080;font-size:0.88rem;line-height:1.8;">
                        {{ $t[3] }}
                    </p>

                    {{-- Stars --}}
                    <div class="mb-3">
                        @for($s=0;$s<5;$s++)
                        <i class="fa fa-star" style="color:#f4c542;font-size:12px;"></i>
                        @endfor
                    </div>

                    {{-- Auteur --}}
                    <div class="d-flex align-items-center gap-3">
                        <img src="Front_template/img/{{ $t[0] }}" alt="{{ $t[1] }}"
                             class="rounded-circle flex-shrink-0"
                             style="width:44px;height:44px;object-fit:cover;
                                    border:2px solid rgba(46,134,193,0.3);">
                        <div>
                            <div class="fw-bold" style="color:#0a2d45;font-size:0.88rem;">
                                {{ $t[1] }}
                            </div>
                            <div style="font-size:0.75rem;color:#2e86c1;">{{ $t[2] }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
</div>