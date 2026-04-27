<!-- Courses Start -->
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
                    Formations
                </span>
            </div>
            <h2 class="fw-bold" style="color:#0a2d45;font-size:2rem;">
                Formations
                <span style="-webkit-text-stroke:1.5px #2e86c1;color:transparent;">
                    populaires
                </span>
            </h2>
            <p class="text-muted mx-auto mt-2" style="max-width:500px;font-size:0.92rem;">
                Choisissez parmi nos formations certifiantes et développez vos compétences professionnelles.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse($formations as $formation)

            @auth
                @php
                    $estInscrit = $sessionsInscrites->intersect(
                        $formation->sessionsActives->pluck('id')
                    )->isNotEmpty();

                    // Première session disponible (non complète)
                    $sessionDisponible = $formation->sessionsActives
                        ->first(fn($s) => !$s->estComplete());
                @endphp
            @endauth

            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="rounded-4 overflow-hidden h-100"
                     style="background:#ffffff;
                            border:1px solid rgba(46,134,193,0.12);
                            box-shadow:0 4px 20px rgba(10,45,69,0.06);
                            transition:0.3s;"
                     onmouseover="this.style.transform='translateY(-6px)';
                                  this.style.boxShadow='0 16px 40px rgba(10,45,69,0.12)'"
                     onmouseout="this.style.transform='translateY(0)';
                                 this.style.boxShadow='0 4px 20px rgba(10,45,69,0.06)'">

                    {{-- Image --}}
                    <div class="position-relative overflow-hidden" style="height:200px;">
                        <img src="{{ $formation->image_couverture
                                    ? asset('storage/'.$formation->image_couverture)
                                    : asset('Front_template/img/course-1.jpg') }}"
                             class="w-100 h-100"
                             style="object-fit:cover;transition:0.4s;"
                             onmouseover="this.style.transform='scale(1.05)'"
                             onmouseout="this.style.transform='scale(1)'"
                             alt="{{ $formation->titre }}">

                        {{-- Badge tarif --}}
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="fw-bold px-3 py-1 rounded-pill text-white"
                                  style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                         font-size:0.82rem;">
                                {{ $formation->tarif
                                    ? number_format($formation->tarif,0,',',' ').' TND'
                                    : 'Gratuit' }}
                            </span>
                        </div>

                        {{-- Badge sessions --}}
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="fw-semibold px-2 py-1 rounded-2"
                                  style="background:rgba(10,29,45,0.75);
                                         color:rgba(255,255,255,0.9);font-size:0.72rem;">
                                <i class="fa fa-calendar me-1" style="color:#2e86c1;"></i>
                                {{ $formation->sessionsActives->count() }} session(s)
                            </span>
                        </div>

                        {{-- Badge inscrit --}}
                        @auth
                            @if($estInscrit)
                            <div class="position-absolute bottom-0 start-0 w-100"
                                 style="background:linear-gradient(to top,rgba(25,135,84,0.85),transparent);
                                        padding:12px 12px 8px;">
                                <span style="font-size:0.75rem;color:#ffffff;font-weight:600;">
                                    <i class="fa fa-check-circle me-1"></i>Vous êtes inscrit
                                </span>
                            </div>
                            @endif
                        @endauth
                    </div>

                    {{-- Corps --}}
                    <div class="p-4">

                        {{-- Stars --}}
                        <div class="d-flex align-items-center gap-1 mb-2">
                            @for($s=0;$s<5;$s++)
                            <i class="fa fa-star" style="color:#f4c542;font-size:11px;"></i>
                            @endfor
                            <span style="font-size:0.75rem;color:#6c757d;margin-left:4px;">(123)</span>
                        </div>

                        {{-- Titre --}}
                        <h5 class="fw-bold mb-3" style="color:#0a2d45;font-size:1rem;line-height:1.4;">
                            {{ $formation->titre }}
                        </h5>

                        {{-- Infos --}}
                        <div class="d-flex align-items-center gap-3 mb-3"
                             style="font-size:0.78rem;color:#6c757d;">
                            <span>
                                <i class="fa fa-user-tie me-1" style="color:#2e86c1;"></i>
                                {{ $formation->formateurs->isNotEmpty()
                                    ? $formation->formateurs->first()->user->name
                                    : 'Non assigné' }}
                            </span>
                            <span>
                                <i class="fa fa-clock me-1" style="color:#2e86c1;"></i>
                                {{ $formation->duree_totale ?? '—' }}h
                            </span>
                        </div>

                        {{-- Sessions info --}}
                        @if($formation->sessionsActives->isNotEmpty())
                        <div class="rounded-2 px-3 py-2 mb-3"
                             style="background:rgba(46,134,193,0.05);
                                    border:1px solid rgba(46,134,193,0.12);">
                            <div style="font-size:0.75rem;color:#4a6080;">
                                <i class="fa fa-calendar-alt me-1" style="color:#2e86c1;"></i>
                                Prochaine session :
                                <span class="fw-semibold" style="color:#0a2d45;">
                                    {{ $formation->sessionsActives->first()->date_debut->format('d/m/Y') }}
                                </span>
                                @if($formation->sessionsActives->first()->est_en_ligne)
                                    <span class="ms-2" style="color:#2e86c1;">🌐 En ligne</span>
                                @else
                                    <span class="ms-2">📍 {{ $formation->sessionsActives->first()->lieu }}</span>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- Séparateur --}}
                        <div style="height:1px;background:rgba(46,134,193,0.1);" class="mb-3"></div>

                        {{-- Boutons --}}
                        <div class="d-flex gap-2">

                            {{-- Bouton Découvrir --}}
                           <a href="{{ route('formation.show', $formation->id) }}"
   class="btn fw-semibold flex-fill py-2 text-white"
   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
          border:none;border-radius:6px;font-size:0.82rem;">
    <i class="fa fa-info-circle me-1"></i>Découvrir
</a>

                            {{-- Bouton S'inscrire --}}
                            @auth
                                @if($estInscrit)
                                    <span class="btn fw-semibold flex-fill py-2"
                                          style="background:rgba(25,135,84,0.1);
                                                 border:1px solid rgba(25,135,84,0.3);
                                                 color:#198754;border-radius:6px;
                                                 font-size:0.82rem;cursor:default;">
                                        <i class="fa fa-check me-1"></i>Inscrit
                                    </span>

                                @elseif($sessionDisponible)
                                    {{-- 👇 Redirige vers le formulaire --}}
                                    <a href="{{ route('apprenant.inscrire.form', $sessionDisponible->id) }}"
                                       class="btn fw-semibold flex-fill py-2"
                                       style="background:rgba(46,134,193,0.08);
                                              border:1px solid rgba(46,134,193,0.3);
                                              color:#1a5276;border-radius:6px;font-size:0.82rem;">
                                        <i class="fa fa-user-plus me-1"></i>S'inscrire
                                    </a>

                                @else
                                    <span class="btn fw-semibold flex-fill py-2"
                                          style="background:rgba(108,117,125,0.08);
                                                 border:1px solid rgba(108,117,125,0.2);
                                                 color:#6c757d;border-radius:6px;
                                                 font-size:0.82rem;cursor:default;">
                                        <i class="fa fa-ban me-1"></i>Complet
                                    </span>
                                @endif

                            @else
                                {{-- Non connecté → login --}}
                                <a href="{{ route('login') }}"
                                   class="btn fw-semibold flex-fill py-2"
                                   style="background:rgba(46,134,193,0.08);
                                          border:1px solid rgba(46,134,193,0.3);
                                          color:#1a5276;border-radius:6px;font-size:0.82rem;">
                                    <i class="fa fa-sign-in-alt me-1"></i>Se connecter
                                </a>
                            @endauth

                        </div>

                        {{-- Si plusieurs sessions disponibles --}}
                        @auth
                            @if(!$estInscrit && $formation->sessionsActives->count() > 1)
                            <div class="text-center mt-2">
                                <button class="btn btn-link p-0"
                                        style="font-size:0.75rem;color:#2e86c1;text-decoration:none;"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#autres-sessions-{{ $formation->id }}">
                                    <i class="fa fa-list me-1"></i>
                                    Voir les {{ $formation->sessionsActives->count() }} sessions →
                                </button>
                            </div>

                            {{-- Liste des autres sessions --}}
                            <div class="collapse mt-2" id="autres-sessions-{{ $formation->id }}">
                                <div style="font-size:0.7rem;letter-spacing:2px;
                                            text-transform:uppercase;color:#2e86c1;
                                            font-weight:600;margin-bottom:8px;">
                                    Toutes les sessions
                                </div>
                                @foreach($formation->sessionsActives as $session)
                                <div class="d-flex align-items-center justify-content-between
                                            rounded-2 px-3 py-2 mb-1"
                                     style="background:rgba(46,134,193,0.05);
                                            border:1px solid rgba(46,134,193,0.12);">
                                    <div style="font-size:0.75rem;color:#4a6080;">
                                        <i class="fa fa-calendar me-1" style="color:#2e86c1;"></i>
                                        {{ $session->date_debut->format('d/m/Y') }}
                                        <span class="ms-2">
                                            {{ $session->est_en_ligne ? '🌐' : '📍 '.$session->lieu }}
                                        </span>
                                    </div>

                                    @if($sessionsInscrites->contains($session->id))
                                        <span style="font-size:0.72rem;color:#198754;font-weight:600;">
                                            <i class="fa fa-check me-1"></i>Inscrit
                                        </span>
                                    @elseif($session->estComplete())
                                        <span style="font-size:0.72rem;color:#6c757d;">Complet</span>
                                    @else
                                        <a href="{{ route('apprenant.inscrire.form', $session->id) }}"
                                           class="btn py-1 px-2 text-white fw-semibold"
                                           style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                                  border:none;border-radius:4px;font-size:0.72rem;">
                                            Choisir
                                        </a>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif
                        @endauth

                    </div>
                </div>
            </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="d-flex align-items-center justify-content-center rounded-3 mx-auto mb-3"
                         style="width:64px;height:64px;
                                background:rgba(46,134,193,0.08);
                                border:1px solid rgba(46,134,193,0.2);">
                        <i class="fa fa-book-open" style="font-size:24px;color:#2e86c1;"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="color:#0a2d45;">Aucune formation disponible</h5>
                    <p style="color:#6c757d;font-size:0.88rem;">
                        Revenez bientôt pour découvrir nos nouvelles formations.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($formations->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $formations->links() }}
            </div>
        @endif

    </div>
</div>
<!-- Courses End -->