<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — CFPTI Tozeur</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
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
            overflow-x: hidden;
        }

        body::before {
            content:'';
            position:fixed;inset:0;
            background:
                radial-gradient(ellipse at 10% 20%, rgba(26,82,118,0.3) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 80%, rgba(46,134,193,0.15) 0%, transparent 50%);
            pointer-events:none;z-index:0;
        }

        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1000px;
        }

        .register-card {
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255,255,255,0.03);
        }

        .register-left {
            background: linear-gradient(135deg, rgba(10,29,45,0.95), rgba(26,82,118,0.8));
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(46,134,193,0.15);
        }

        .register-left::before {
            content:'';
            position:absolute;
            width:300px;height:300px;border-radius:50%;
            border:1px solid rgba(46,134,193,0.15);
            bottom:-80px;right:-80px;
        }

        .register-left::after {
            content:'';
            position:absolute;
            width:180px;height:180px;border-radius:50%;
            border:1px solid rgba(46,134,193,0.1);
            top:-40px;left:-40px;
        }

        .register-right {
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

        .input-group .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(46,134,193,0.25);
            border-left: none;
            border-radius: 0 6px 6px 0;
            color: #ffffff;
            padding: 0.7rem 1rem;
        }

        .input-group .form-control::placeholder {
            color: rgba(255,255,255,0.25);
        }

        .input-group .form-control:focus {
            background: rgba(255,255,255,0.08);
            border-color: #2e86c1;
            box-shadow: 0 0 0 0.2rem rgba(46,134,193,0.2);
            color: #ffffff;
        }

        .input-group:focus-within .input-group-text {
            border-color: #2e86c1;
        }

        .error-msg {
            font-size: 0.78rem;
            color: #ff6b6b;
            margin-top: 5px;
        }

        .btn-inscrire {
            background: linear-gradient(135deg, #1a5276, #2e86c1);
            border: none;
            border-radius: 6px;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 0.92rem;
            letter-spacing: 0.5px;
            color: white;
            transition: opacity 0.2s;
        }

        .btn-inscrire:hover {
            opacity: 0.88;
            color: white;
        }

        .divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 1.2rem 0;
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

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 1.4rem;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            background: rgba(46,134,193,0.15);
            border: 1px solid rgba(46,134,193,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.75rem;
            font-weight: 700;
            color: #2e86c1;
        }
    </style>
</head>
<body>

    <div class="register-wrapper">
        <div class="register-card">
            <div class="row g-0">

                {{-- Panneau gauche --}}
                <div class="col-lg-5 register-left">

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
                    <div style="position:relative;z-index:1;" class="mb-5">
                        <h2 class="fw-bold text-white mb-1"
                            style="font-size:1.8rem;line-height:1.2;">
                            Rejoignez
                        </h2>
                        <h2 class="fw-bold mb-3"
                            style="font-size:1.8rem;line-height:1.2;
                                   -webkit-text-stroke:1.5px #2e86c1;color:transparent;">
                            notre communauté
                        </h2>
                        <p style="font-size:0.88rem;color:rgba(255,255,255,0.5);line-height:1.7;">
                            Créez votre compte en quelques étapes et commencez
                            votre parcours de formation dès aujourd'hui.
                        </p>
                    </div>

                    {{-- Étapes --}}
                    <div style="position:relative;z-index:1;">

                        <div style="font-size:0.68rem;letter-spacing:3px;
                                    text-transform:uppercase;color:#2e86c1;
                                    font-weight:600;margin-bottom:1.2rem;">
                            Comment ça marche
                        </div>

                        <div class="step-item">
                            <div class="step-number">01</div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Créez votre compte
                                </div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);margin-top:2px;">
                                    Remplissez le formulaire d'inscription
                                </div>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">02</div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Choisissez une formation
                                </div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);margin-top:2px;">
                                    Parcourez notre catalogue de formations
                                </div>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">03</div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Inscrivez-vous
                                </div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);margin-top:2px;">
                                    Confirmez votre inscription à la session
                                </div>
                            </div>
                        </div>

                        <div class="step-item mb-0">
                            <div class="step-number">04</div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">
                                    Obtenez votre certificat
                                </div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);margin-top:2px;">
                                    Validez votre formation et décrochez votre diplôme
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Panneau droit --}}
                <div class="col-lg-7 register-right">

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
                            Nouveau compte
                        </span>
                    </div>

                    <h3 class="fw-bold text-white mb-1" style="font-size:1.5rem;">
                        Inscription
                    </h3>
                    <p style="font-size:0.85rem;color:rgba(255,255,255,0.4);margin-bottom:1.8rem;">
                        Remplissez les informations ci-dessous pour créer votre espace
                    </p>

                    {{-- Erreurs --}}
                    @if ($errors->any())
                        <div class="rounded-3 py-2 px-3 mb-3 small"
                             style="background:rgba(220,53,69,0.1);
                                    border:1px solid rgba(220,53,69,0.3);
                                    color:#ff6b6b;">
                            <i class="fa fa-exclamation-circle me-1"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nom --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom complet</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-user" style="font-size:13px;"></i>
                                </span>
                                <input id="name" type="text" name="name"
                                       value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Prénom et Nom"
                                       required autofocus autocomplete="name">
                            </div>
                            @error('name')
                                <div class="error-msg">
                                    <i class="fa fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-envelope" style="font-size:13px;"></i>
                                </span>
                                <input id="email" type="email" name="email"
                                       value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="exemple@email.com"
                                       required autocomplete="username">
                            </div>
                            @error('email')
                                <div class="error-msg">
                                    <i class="fa fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="divider"></div>

                        {{-- Mot de passe --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-lock" style="font-size:13px;"></i>
                                </span>
                                <input id="password" type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimum 8 caractères"
                                       required autocomplete="new-password">
                            </div>
                            @error('password')
                                <div class="error-msg">
                                    <i class="fa fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Confirmation --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                Confirmer le mot de passe
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-lock" style="font-size:13px;"></i>
                                </span>
                                <input id="password_confirmation" type="password"
                                       name="password_confirmation"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       placeholder="Répétez le mot de passe"
                                       required autocomplete="new-password">
                            </div>
                            @error('password_confirmation')
                                <div class="error-msg">
                                    <i class="fa fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Bouton --}}
                        <button type="submit" class="btn btn-inscrire w-100 mb-3">
                            <i class="fa fa-user-plus me-2"></i>Créer mon compte
                        </button>

                        <div class="divider"></div>

                        {{-- Footer form --}}
                        <div class="text-center">
                            <span style="font-size:0.85rem;color:rgba(255,255,255,0.4);">
                                Déjà inscrit ?
                            </span>
                            <a href="{{ route('login') }}"
                               class="fw-bold ms-1 text-decoration-none"
                               style="color:#2e86c1;font-size:0.85rem;">
                                Se connecter
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        {{-- Retour au site --}}
        <a href="{{ route('index') }}" class="back-link d-flex align-items-center gap-2">
            <i class="fa fa-arrow-left" style="font-size:11px;"></i>
            Retour au site
        </a>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>