<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — {{ $session->formation->titre }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Nunito', sans-serif; }

        body {
            min-height: 100vh;
            background-color: #0d1b2a;
            background-image:
                linear-gradient(rgba(46,134,193,0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(46,134,193,0.06) 1px, transparent 1px);
            background-size: 40px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
        }

        body::before {
            content:'';
            position:fixed;inset:0;
            background:
                radial-gradient(ellipse at 10% 20%, rgba(26,82,118,0.3) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 80%, rgba(46,134,193,0.15) 0%, transparent 50%);
            pointer-events:none;z-index:0;
        }

        .form-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1000px;
        }

        .form-card {
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
        }

        .form-left {
            background: linear-gradient(135deg, rgba(10,29,45,0.95), rgba(26,82,118,0.8));
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(46,134,193,0.15);
        }

        .form-left::before {
            content:'';
            position:absolute;
            width:300px;height:300px;border-radius:50%;
            border:1px solid rgba(46,134,193,0.15);
            bottom:-80px;right:-80px;
        }

        .form-left::after {
            content:'';
            position:absolute;
            width:180px;height:180px;border-radius:50%;
            border:1px solid rgba(46,134,193,0.1);
            top:-40px;left:-40px;
        }

        .form-right {
            background: rgba(10,29,45,0.85);
            padding: 3rem 2.5rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .input-group-text {
            background: rgba(46,134,193,0.1);
            border: 1px solid rgba(46,134,193,0.25);
            border-right: none;
            border-radius: 6px 0 0 6px;
            color: #2e86c1;
        }

        .form-control, .form-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(46,134,193,0.25);
            border-left: none;
            border-radius: 0 6px 6px 0;
            color: #ffffff;
            padding: 0.7rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,0.08);
            border-color: #2e86c1;
            box-shadow: 0 0 0 0.2rem rgba(46,134,193,0.2);
            color: #ffffff;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.25); }

        .form-select option { background: #0d1b2a; color: #fff; }

        .input-group:focus-within .input-group-text {
            border-color: #2e86c1;
        }

        .form-control-plain {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(46,134,193,0.25);
            border-radius: 6px;
            color: #ffffff;
            padding: 0.7rem 1rem;
            width: 100%;
        }

        .form-control-plain:focus {
            background: rgba(255,255,255,0.08);
            border-color: #2e86c1;
            box-shadow: 0 0 0 0.2rem rgba(46,134,193,0.2);
            color: #ffffff;
            outline: none;
        }

        .form-control-plain::placeholder { color: rgba(255,255,255,0.25); }

        .btn-submit {
            background: linear-gradient(135deg, #1a5276, #2e86c1);
            border: none;
            border-radius: 6px;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 0.92rem;
            color: white;
            transition: opacity 0.2s;
        }

        .btn-submit:hover { opacity: 0.88; color: white; }

        .divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 1.2rem 0;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 1.2rem;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(46,134,193,0.15);
            border: 1px solid rgba(46,134,193,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .back-link {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.4);
            text-decoration: none;
            margin-top: 1.2rem;
            position: relative;
            z-index: 1;
            transition: color 0.2s;
        }

        .back-link:hover { color: #2e86c1; }
    </style>
</head>
<body>

    <div class="form-wrapper">
        <div class="form-card">
            <div class="row g-0">

                {{-- Panneau gauche : infos formation --}}
                <div class="col-lg-5 form-left">

                    {{-- Logo --}}
                    <div class="d-flex align-items-center gap-3 mb-5"
                         style="position:relative;z-index:1;">
                        <img src="{{ asset('Front_template/img/logo.png') }}" alt="Logo"
                             style="height:42px;width:auto;object-fit:contain;">
                        <div class="lh-1">
                            <div class="fw-bold text-white" style="font-size:1rem;">CFPTI Tozeur</div>
                            <div style="font-size:0.62rem;letter-spacing:2px;
                                        text-transform:uppercase;color:rgba(46,134,193,0.85);">
                                Centre de Formation
                            </div>
                        </div>
                    </div>

                    {{-- Titre --}}
                    <div style="position:relative;z-index:1;" class="mb-4">
                        <h2 class="fw-bold text-white mb-1"
                            style="font-size:1.6rem;line-height:1.2;">
                            Inscription à la
                        </h2>
                        <h2 class="fw-bold mb-3"
                            style="font-size:1.6rem;line-height:1.2;
                                   -webkit-text-stroke:1.5px #2e86c1;color:transparent;">
                            formation
                        </h2>
                        <p class="fw-bold text-white" style="font-size:1rem;line-height:1.4;">
                            {{ $session->formation->titre }}
                        </p>
                    </div>

                    {{-- Infos session --}}
                    <div style="position:relative;z-index:1;">

                        <div style="font-size:0.68rem;letter-spacing:3px;
                                    text-transform:uppercase;color:#2e86c1;
                                    font-weight:600;margin-bottom:1.2rem;">
                            Détails de la session
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fa fa-calendar" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Date de début
                                </div>
                                <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin-top:2px;">
                                    {{ $session->date_debut->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fa fa-map-marker-alt" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Lieu
                                </div>
                                <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin-top:2px;">
                                    {{ $session->est_en_ligne ? 'En ligne' : ($session->lieu ?? 'CFPTI Tozeur') }}
                                </div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fa fa-users" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Places disponibles
                                </div>
                                <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin-top:2px;">
                                    {{ $session->placesRestantes() }} place(s) restante(s)
                                </div>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fa fa-tag" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Tarif
                                </div>
                                <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin-top:2px;">
                                    {{ $session->formation->tarif
                                        ? number_format($session->formation->tarif, 0, ',', ' ').' TND'
                                        : 'Gratuit' }}
                                </div>
                            </div>
                        </div>

                        @if($session->formation->duree_totale)
                        <div class="info-item mb-0">
                            <div class="info-icon">
                                <i class="fa fa-clock" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Durée
                                </div>
                                <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin-top:2px;">
                                    {{ $session->formation->duree_totale }}h de formation
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Panneau droit : formulaire --}}
                <div class="col-lg-7 form-right">

                    {{-- Tag --}}
                    <div class="d-inline-flex align-items-center gap-2 mb-4 px-3 py-2"
                         style="background:rgba(46,134,193,0.12);
                                border:1px solid rgba(46,134,193,0.3);
                                border-radius:4px;">
                        <span class="rounded-circle d-inline-block"
                              style="width:6px;height:6px;background:#2e86c1;"></span>
                        <span class="fw-semibold"
                              style="font-size:0.68rem;letter-spacing:3px;
                                     text-transform:uppercase;color:#2e86c1;">
                            Formulaire d'inscription
                        </span>
                    </div>

                    <h3 class="fw-bold text-white mb-1" style="font-size:1.5rem;">
                        Vos informations
                    </h3>
                    <p style="font-size:0.85rem;color:rgba(255,255,255,0.4);margin-bottom:1.8rem;">
                        Complétez le formulaire pour finaliser votre inscription
                    </p>

                    {{-- Erreurs --}}
                    @if ($errors->any())
                        <div class="rounded-3 py-2 px-3 mb-3 small"
                             style="background:rgba(220,53,69,0.1);
                                    border:1px solid rgba(220,53,69,0.3);
                                    color:#ff6b6b;">
                            <i class="fa fa-exclamation-circle me-1"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('apprenant.inscrire') }}">
                        @csrf
                        <input type="hidden" name="session_id" value="{{ $session->id }}">

                        <div class="row g-3">

                            {{-- Nom (pré-rempli) --}}
                            <div class="col-md-6">
                                <label class="form-label">Nom complet</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa fa-user" style="font-size:12px;"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control"
                                           value="{{ auth()->user()->name }}"
                                           disabled>
                                </div>
                            </div>

                            {{-- Email (pré-rempli) --}}
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa fa-envelope" style="font-size:12px;"></i>
                                    </span>
                                    <input type="email"
                                           class="form-control"
                                           value="{{ auth()->user()->email }}"
                                           disabled>
                                </div>
                            </div>

                            {{-- Téléphone --}}
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa fa-phone" style="font-size:12px;"></i>
                                    </span>
                                    <input type="text" name="telephone"
                                           class="form-control"
                                           value="{{ auth()->user()->apprenant?->telephone }}"
                                           placeholder="+216 XX XXX XXX">
                                </div>
                            </div>

                            {{-- Niveau d'études --}}
                            <div class="col-md-6">
                                <label class="form-label">Niveau d'études</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa fa-graduation-cap" style="font-size:12px;"></i>
                                    </span>
                                    <select name="niveau_etudes" class="form-select"
                                            style="border-left:none;">
                                        <option value="">-- Choisir --</option>
                                        @foreach(['Bac','Bac+2','Bac+3','Licence','Master','Autre'] as $n)
                                        <option value="{{ $n }}"
                                            {{ auth()->user()->apprenant?->niveau_etudes == $n ? 'selected' : '' }}>
                                            {{ $n }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
{{-- Spécialité --}}
<div class="col-md-6">
    <label class="form-label">Spécialité</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="fa fa-code" style="font-size:12px;"></i>
        </span>
        <input type="text" name="specialite"
               class="form-control"
               value="{{ auth()->user()->apprenant?->specialite }}"
               placeholder="Votre spécialité">
    </div>
</div>

{{-- Diplôme --}}
<div class="col-md-6">
    <label class="form-label">Diplôme</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="fa fa-award" style="font-size:12px;"></i>
        </span>
        <input type="text" name="diplome"
               class="form-control"
               value="{{ auth()->user()->apprenant?->diplome }}"
               placeholder="Votre diplôme">
    </div>
</div>
                            {{-- Adresse --}}
                            <div class="col-12">
                                <label class="form-label">Adresse</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fa fa-map-marker-alt" style="font-size:12px;"></i>
                                    </span>
                                    <input type="text" name="adresse"
                                           class="form-control"
                                           value="{{ auth()->user()->apprenant?->adresse }}"
                                           placeholder="Votre ville ou adresse">
                                </div>
                            </div>

                            {{-- Motivation --}}
                            <div class="col-12">
                                <label class="form-label">Message / Motivation</label>
                                <textarea name="motivation" rows="4"
                                          class="form-control-plain"
                                          placeholder="Pourquoi souhaitez-vous suivre cette formation ?"></textarea>
                            </div>

                            <div class="col-12">
                                <div class="divider"></div>
                            </div>

                            {{-- Récap session --}}
                            <div class="col-12">
                                <div class="rounded-3 p-3"
                                     style="background:rgba(46,134,193,0.08);
                                            border:1px solid rgba(46,134,193,0.2);">
                                    <div class="fw-semibold text-white mb-2"
                                         style="font-size:0.82rem;">
                                        <i class="fa fa-info-circle me-2" style="color:#2e86c1;"></i>
                                        Récapitulatif
                                    </div>
                                    <div class="d-flex flex-wrap gap-3"
                                         style="font-size:0.78rem;color:rgba(255,255,255,0.6);">
                                        <span>
                                            <i class="fa fa-book me-1" style="color:#2e86c1;"></i>
                                            {{ $session->formation->titre }}
                                        </span>
                                        <span>
                                            <i class="fa fa-calendar me-1" style="color:#2e86c1;"></i>
                                            {{ $session->date_debut->format('d/m/Y') }}
                                        </span>
                                        <span>
                                            <i class="fa fa-tag me-1" style="color:#2e86c1;"></i>
                                            {{ $session->formation->tarif
                                                ? number_format($session->formation->tarif,0,',',' ').' TND'
                                                : 'Gratuit' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Bouton --}}
                            <div class="col-12">
                                <button type="submit" class="btn btn-submit w-100">
                                    <i class="fa fa-check-circle me-2"></i>
                                    Confirmer mon inscription
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>
        </div>

        <a href="{{ route('course') }}" class="back-link d-flex align-items-center gap-2">
            <i class="fa fa-arrow-left" style="font-size:11px;"></i>
            Retour aux formations
        </a>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>