@extends('Front.layout.layout')
@section('title', $formation->titre)
@section('content')

<div style="padding-top:80px;background:#f0f4f8;min-height:100vh;">

    {{-- Hero Section --}}
    <div class="position-relative overflow-hidden"
         style="background:linear-gradient(135deg,#0a2d45 0%,#1a5276 60%,#2e86c1 100%);
                min-height:320px;">

        {{-- Points décoratifs --}}
        <div class="position-absolute d-none d-lg-grid"
             style="right:5%;top:15%;
                    display:grid !important;
                    grid-template-columns:repeat(8,1fr);gap:18px;z-index:0;">
            @for($i=0;$i<40;$i++)
                <div class="rounded-circle"
                     style="width:3px;height:3px;background:rgba(255,255,255,0.2);"></div>
            @endfor
        </div>

        {{-- Ligne décorative gauche --}}
        <div class="position-absolute top-0 bottom-0 start-0"
             style="width:4px;
                    background:linear-gradient(to bottom,transparent,rgba(46,134,193,0.8),transparent);
                    z-index:1;"></div>

        <div class="container position-relative" style="z-index:2;padding:3rem 1rem 5rem;">

            {{-- Breadcrumb --}}
            <nav class="mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('index') }}"
                           style="color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.82rem;">
                            Accueil
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('course') }}"
                           style="color:rgba(255,255,255,0.6);text-decoration:none;font-size:0.82rem;">
                            Formations
                        </a>
                    </li>
                    <li class="breadcrumb-item active"
                        style="color:rgba(255,255,255,0.9);font-size:0.82rem;">
                        {{ Str::limit($formation->titre, 30) }}
                    </li>
                </ol>
            </nav>

            {{-- Tag --}}
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-2"
                 style="background:rgba(46,134,193,0.2);
                        border:1px solid rgba(46,134,193,0.5);
                        border-radius:4px;">
                <span class="rounded-circle d-inline-block"
                      style="width:6px;height:6px;background:#2e86c1;"></span>
                <span class="fw-semibold"
                      style="font-size:0.68rem;letter-spacing:3px;
                             text-transform:uppercase;color:#7ec8e3;">
                    Formation Professionnelle
                </span>
            </div>

            {{-- Titre --}}
            <h1 class="fw-bold text-white mb-4"
                style="font-size:clamp(1.8rem,4vw,2.8rem);line-height:1.2;max-width:700px;">
                {{ $formation->titre }}
            </h1>

            {{-- Stats badges --}}
            <div class="d-flex flex-wrap gap-3">
                <span class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                      style="background:rgba(255,255,255,0.1);
                             border:1px solid rgba(255,255,255,0.2);
                             color:rgba(255,255,255,0.9);font-size:0.82rem;">
                    <i class="fa fa-clock" style="color:#2e86c1;"></i>
                    {{ $formation->duree_totale ?? '—' }}h
                </span>
                <span class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                      style="background:rgba(255,255,255,0.1);
                             border:1px solid rgba(255,255,255,0.2);
                             color:rgba(255,255,255,0.9);font-size:0.82rem;">
                    <i class="fa fa-signal" style="color:#2e86c1;"></i>
                    {{ ucfirst($formation->niveau) }}
                </span>
                <span class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                      style="background:rgba(255,255,255,0.1);
                             border:1px solid rgba(255,255,255,0.2);
                             color:rgba(255,255,255,0.9);font-size:0.82rem;">
                    <i class="fa fa-calendar" style="color:#2e86c1;"></i>
                    {{ $formation->sessionsActives->count() }} session(s)
                </span>
                <span class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill fw-bold"
                      style="background:linear-gradient(135deg,rgba(26,82,118,0.6),rgba(46,134,193,0.6));
                             border:1px solid rgba(46,134,193,0.5);
                             color:#ffffff;font-size:0.82rem;">
                    <i class="fa fa-tag"></i>
                    {{ $formation->tarif
                        ? number_format($formation->tarif,0,',',' ').' TND'
                        : 'Gratuit' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Contenu principal --}}
    <div class="container" style="margin-top:-60px;position:relative;z-index:3;padding-bottom:3rem;">
        <div class="row g-4">

            {{-- ═══════════════════════════════════
                 Colonne gauche
            ═══════════════════════════════════ --}}
            <div class="col-lg-8">

                {{-- Image --}}
                <div class="rounded-4 overflow-hidden shadow mb-4" style="height:380px;">
                    <img src="{{ $formation->image_couverture
                                ? asset('storage/'.$formation->image_couverture)
                                : asset('Front_template/img/course-1.jpg') }}"
                         class="w-100 h-100"
                         style="object-fit:cover;">
                </div>

                {{-- Description --}}
                @if($formation->description)
                <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 mb-4"
                     style="border:1px solid rgba(46,134,193,0.1);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                             style="width:42px;height:42px;
                                    background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.2);">
                            <i class="fa fa-align-left" style="color:#2e86c1;font-size:15px;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color:#0a2d45;font-size:1.1rem;">
                                Description
                            </h4>
                            <div style="width:30px;height:2px;
                                        background:linear-gradient(135deg,#1a5276,#2e86c1);
                                        border-radius:2px;margin-top:4px;"></div>
                        </div>
                    </div>
                    <p class="mb-0" style="color:#4a6080;line-height:1.9;font-size:0.95rem;">
                        {{ $formation->description }}
                    </p>
                </div>
                @endif

                {{-- Prérequis --}}
                @if($formation->prerequis)
                <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 mb-4"
                     style="border:1px solid rgba(46,134,193,0.1);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                             style="width:42px;height:42px;
                                    background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.2);">
                            <i class="fa fa-list-ul" style="color:#2e86c1;font-size:15px;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color:#0a2d45;font-size:1.1rem;">
                                Prérequis
                            </h4>
                            <div style="width:30px;height:2px;
                                        background:linear-gradient(135deg,#1a5276,#2e86c1);
                                        border-radius:2px;margin-top:4px;"></div>
                        </div>
                    </div>
                    <div class="rounded-3 p-4"
                         style="background:rgba(46,134,193,0.04);
                                border:1px solid rgba(46,134,193,0.12);
                                border-left:3px solid #2e86c1;">
                        <p class="mb-0" style="color:#4a6080;line-height:1.9;font-size:0.95rem;">
                            {{ $formation->prerequis }}
                        </p>
                    </div>
                </div>
                @endif

                {{-- Formateurs --}}
                @if($formation->formateurs->isNotEmpty())
                <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 mb-4"
                     style="border:1px solid rgba(46,134,193,0.1);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                             style="width:42px;height:42px;
                                    background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.2);">
                            <i class="fa fa-chalkboard-teacher"
                               style="color:#2e86c1;font-size:15px;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color:#0a2d45;font-size:1.1rem;">
                                Formateurs
                            </h4>
                            <div style="width:30px;height:2px;
                                        background:linear-gradient(135deg,#1a5276,#2e86c1);
                                        border-radius:2px;margin-top:4px;"></div>
                        </div>
                    </div>
                    <div class="row g-3">
                        @foreach($formation->formateurs as $formateur)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3 rounded-3 p-3"
                                 style="background:rgba(46,134,193,0.04);
                                        border:1px solid rgba(46,134,193,0.12);
                                        transition:0.3s;"
                                 onmouseover="this.style.background='rgba(46,134,193,0.08)'"
                                 onmouseout="this.style.background='rgba(46,134,193,0.04)'">
                                <div class="d-flex align-items-center justify-content-center
                                            rounded-circle fw-bold text-white flex-shrink-0"
                                     style="width:48px;height:48px;font-size:16px;
                                            background:linear-gradient(135deg,#1a5276,#2e86c1);">
                                    {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold" style="color:#0a2d45;font-size:0.9rem;">
                                        {{ $formateur->user->name }}
                                    </div>
                                    @if($formateur->specialite)
                                    <div style="font-size:0.75rem;color:#2e86c1;margin-top:2px;">
                                        <i class="fa fa-code me-1"></i>{{ $formateur->specialite }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Sessions --}}
                <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 mb-4"
                     style="border:1px solid rgba(46,134,193,0.1);">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                             style="width:42px;height:42px;
                                    background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.2);">
                            <i class="fa fa-calendar-alt" style="color:#2e86c1;font-size:15px;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color:#0a2d45;font-size:1.1rem;">
                                Sessions disponibles
                            </h4>
                            <div style="width:30px;height:2px;
                                        background:linear-gradient(135deg,#1a5276,#2e86c1);
                                        border-radius:2px;margin-top:4px;"></div>
                        </div>
                    </div>

                    @if($formation->sessionsActives->isNotEmpty())
                        @foreach($formation->sessionsActives as $index => $session)
                        <div class="rounded-3 p-4 mb-3"
                             style="background:{{ $index % 2 == 0
                                ? 'rgba(46,134,193,0.04)'
                                : '#ffffff' }};
                                    border:1px solid rgba(46,134,193,0.12);">
                            <div class="row align-items-center g-3">

                                {{-- Numéro session --}}
                                <div class="col-auto d-none d-md-block">
                                    <div class="d-flex align-items-center justify-content-center
                                                rounded-3 fw-bold"
                                         style="width:40px;height:40px;
                                                background:linear-gradient(135deg,#1a5276,#2e86c1);
                                                color:white;font-size:0.85rem;">
                                        {{ str_pad($index+1, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>

                                {{-- Infos --}}
                                <div class="col-md-7">
                                    <div class="d-flex flex-wrap gap-3 mb-2">
                                        <span style="font-size:0.82rem;color:#0a2d45;font-weight:600;">
                                            <i class="fa fa-calendar me-1" style="color:#2e86c1;"></i>
                                            {{ $session->date_debut->format('d/m/Y') }}
                                            @if($session->date_fin)
                                                → {{ $session->date_fin->format('d/m/Y') }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-3">
                                        <span style="font-size:0.78rem;color:#4a6080;">
                                            <i class="fa fa-map-marker-alt me-1"
                                               style="color:#2e86c1;"></i>
                                            {{ $session->est_en_ligne
                                                ? '🌐 En ligne'
                                                : '📍 '.($session->lieu ?? 'CFPTI Tozeur') }}
                                        </span>
                                        <span style="font-size:0.78rem;color:#4a6080;">
                                            <i class="fa fa-users me-1" style="color:#2e86c1;"></i>
                                            {{ $session->placesRestantes() }} place(s)
                                        </span>
                                    </div>
                                </div>

                                {{-- Bouton --}}
                                <div class="col-md-3 text-md-end">
                                    @auth
                                        @if($sessionsInscrites->contains($session->id))
                                            <span class="d-inline-flex align-items-center gap-1
                                                         px-3 py-2 rounded-pill fw-semibold"
                                                  style="background:rgba(25,135,84,0.1);
                                                         border:1px solid rgba(25,135,84,0.3);
                                                         color:#198754;font-size:0.78rem;">
                                                <i class="fa fa-check-circle"></i>Inscrit
                                            </span>
                                        @elseif($session->estComplete())
                                            <span class="d-inline-flex align-items-center gap-1
                                                         px-3 py-2 rounded-pill fw-semibold"
                                                  style="background:rgba(108,117,125,0.08);
                                                         border:1px solid rgba(108,117,125,0.2);
                                                         color:#6c757d;font-size:0.78rem;">
                                                <i class="fa fa-ban"></i>Complet
                                            </span>
                                        @else
                                            <a href="{{ route('apprenant.inscrire.form', $session->id) }}"
                                               class="d-inline-flex align-items-center gap-1
                                                      px-3 py-2 rounded-pill fw-semibold text-white"
                                               style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                                      border:none;font-size:0.78rem;
                                                      text-decoration:none;">
                                                <i class="fa fa-user-plus"></i>S'inscrire
                                            </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="d-inline-flex align-items-center gap-1
                                                  px-3 py-2 rounded-pill fw-semibold text-white"
                                           style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                                  border:none;font-size:0.78rem;
                                                  text-decoration:none;">
                                            <i class="fa fa-sign-in-alt"></i>Connexion
                                        </a>
                                    @endauth
                                </div>

                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 rounded-3"
                             style="background:rgba(46,134,193,0.04);
                                    border:1px solid rgba(46,134,193,0.12);">
                            <i class="fa fa-calendar-times d-block mb-3"
                               style="font-size:2.5rem;color:rgba(46,134,193,0.3);"></i>
                            <p class="fw-semibold mb-1" style="color:#0a2d45;">
                                Aucune session disponible
                            </p>
                            <p class="mb-0 small text-muted">
                                Revenez bientôt pour les prochaines dates.
                            </p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- ═══════════════════════════════════
                 Colonne droite sticky
            ═══════════════════════════════════ --}}
            <div class="col-lg-4">
                <div class="sticky-top" style="top:100px;">

                    {{-- Carte principale --}}
                    <div class="rounded-4 overflow-hidden shadow mb-3"
                         style="border:1px solid rgba(46,134,193,0.15);">

                        {{-- Header carte --}}
                        <div class="p-4 text-center text-white"
                             style="background:linear-gradient(135deg,#0a2d45,#1a5276);">
                            <div class="fw-bold mb-1" style="font-size:2.2rem;line-height:1;">
                                {{ $formation->tarif
                                    ? number_format($formation->tarif,0,',',' ').' TND'
                                    : 'Gratuit' }}
                            </div>
                            <div style="font-size:0.75rem;opacity:0.65;">par formation</div>
                        </div>

                        {{-- Body carte --}}
                        <div class="bg-white p-4">

                            {{-- Infos récap --}}
                            <div class="d-flex flex-column gap-3 mb-4">
                                <div class="d-flex justify-content-between align-items-center
                                            pb-3"
                                     style="border-bottom:1px solid rgba(46,134,193,0.08);">
                                    <span class="d-flex align-items-center gap-2"
                                          style="font-size:0.85rem;color:#6c757d;">
                                        <i class="fa fa-clock" style="color:#2e86c1;"></i>Durée
                                    </span>
                                    <span class="fw-bold" style="font-size:0.85rem;color:#0a2d45;">
                                        {{ $formation->duree_totale ?? '—' }}h
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pb-3"
                                     style="border-bottom:1px solid rgba(46,134,193,0.08);">
                                    <span class="d-flex align-items-center gap-2"
                                          style="font-size:0.85rem;color:#6c757d;">
                                        <i class="fa fa-signal" style="color:#2e86c1;"></i>Niveau
                                    </span>
                                    <span class="fw-bold" style="font-size:0.85rem;color:#0a2d45;">
                                        {{ ucfirst($formation->niveau) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pb-3"
                                     style="border-bottom:1px solid rgba(46,134,193,0.08);">
                                    <span class="d-flex align-items-center gap-2"
                                          style="font-size:0.85rem;color:#6c757d;">
                                        <i class="fa fa-calendar" style="color:#2e86c1;"></i>Sessions
                                    </span>
                                    <span class="fw-bold" style="font-size:0.85rem;color:#0a2d45;">
                                        {{ $formation->sessionsActives->count() }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="d-flex align-items-center gap-2"
                                          style="font-size:0.85rem;color:#6c757d;">
                                        <i class="fa fa-user-tie" style="color:#2e86c1;"></i>Formateur
                                    </span>
                                    <span class="fw-bold" style="font-size:0.85rem;color:#0a2d45;">
                                        {{ $formation->formateurs->isNotEmpty()
                                            ? $formation->formateurs->first()->user->name
                                            : 'Non assigné' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Bouton principal --}}
                            @auth
                                @php
                                    $premierSession = $formation->sessionsActives
                                        ->first(fn($s) => !$s->estComplete());
                                    $dejaInscrit = $sessionsInscrites->intersect(
                                        $formation->sessionsActives->pluck('id')
                                    )->isNotEmpty();
                                @endphp

                                @if($dejaInscrit)
                                    <div class="text-center rounded-3 py-3 mb-3"
                                         style="background:rgba(25,135,84,0.08);
                                                border:1px solid rgba(25,135,84,0.2);">
                                        <i class="fa fa-check-circle d-block mb-1 text-success"
                                           style="font-size:1.5rem;"></i>
                                        <span class="fw-bold text-success small">
                                            Vous êtes déjà inscrit
                                        </span>
                                    </div>
                                    <a href="{{ route('apprenant.mes-inscriptions') }}"
                                       class="btn w-100 fw-semibold py-3 mb-2"
                                       style="background:rgba(46,134,193,0.08);
                                              border:1px solid rgba(46,134,193,0.3);
                                              color:#1a5276;border-radius:8px;">
                                        <i class="fa fa-list me-2"></i>Mes inscriptions
                                    </a>

                                @elseif($premierSession)
                                    <a href="{{ route('apprenant.inscrire.form', $premierSession->id) }}"
                                       class="btn w-100 fw-bold py-3 text-white mb-2"
                                       style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                              border:none;border-radius:8px;font-size:0.95rem;">
                                        <i class="fa fa-user-plus me-2"></i>S'inscrire maintenant
                                    </a>

                                @else
                                    <button class="btn w-100 fw-semibold py-3 mb-2" disabled
                                            style="background:rgba(108,117,125,0.08);
                                                   border:1px solid rgba(108,117,125,0.2);
                                                   color:#6c757d;border-radius:8px;">
                                        Aucune session disponible
                                    </button>
                                @endif

                            @else
                                <a href="{{ route('login') }}"
                                   class="btn w-100 fw-bold py-3 text-white mb-2"
                                   style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                                          border:none;border-radius:8px;font-size:0.95rem;">
                                    <i class="fa fa-sign-in-alt me-2"></i>
                                    Se connecter pour s'inscrire
                                </a>
                            @endauth

                            <a href="{{ route('course') }}"
                               class="btn w-100 fw-semibold py-2"
                               style="background:transparent;
                                      border:1px solid rgba(46,134,193,0.2);
                                      color:#6c757d;border-radius:8px;font-size:0.82rem;">
                                <i class="fa fa-arrow-left me-2"></i>Retour aux formations
                            </a>
                        </div>
                    </div>

                    {{-- Carte partage --}}
                    <div class="bg-white rounded-4 p-4 shadow-sm"
                         style="border:1px solid rgba(46,134,193,0.1);">
                        <div class="fw-semibold mb-3"
                             style="font-size:0.72rem;letter-spacing:2px;
                                    text-transform:uppercase;color:#2e86c1;">
                            Partager cette formation
                        </div>
                        <div class="d-flex gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="btn flex-fill py-2 fw-semibold text-white"
                               style="background:#1877f2;border:none;border-radius:6px;
                                      font-size:0.78rem;">
                                <i class="fab fa-facebook-f me-1"></i>Facebook
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="btn flex-fill py-2 fw-semibold text-white"
                               style="background:#0a66c2;border:none;border-radius:6px;
                                      font-size:0.78rem;">
                                <i class="fab fa-linkedin-in me-1"></i>LinkedIn
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($formation->titre.' - '.request()->url()) }}"
                               target="_blank"
                               class="btn flex-fill py-2 fw-semibold text-white"
                               style="background:#25d366;border:none;border-radius:6px;
                                      font-size:0.78rem;">
                                <i class="fab fa-whatsapp me-1"></i>WhatsApp
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection