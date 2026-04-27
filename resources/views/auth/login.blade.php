<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — CFPTI Tozeur</title>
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
            overflow: hidden;
        }

        /* Lueurs --*/
        body::before {
            content:'';
            position:fixed;inset:0;
            background:
                radial-gradient(ellipse at 10% 20%, rgba(26,82,118,0.3) 0%, transparent 50%),
                radial-gradient(ellipse at 90% 80%, rgba(46,134,193,0.15) 0%, transparent 50%);
            pointer-events:none;z-index:0;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 960px;
        }

        .login-card {
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255,255,255,0.03);
        }

        /* Panneau gauche */
        .login-left {
            background: linear-gradient(135deg, rgba(10,29,45,0.95), rgba(26,82,118,0.8));
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(46,134,193,0.15);
        }

        .login-left::before {
            content:'';
            position:absolute;
            width:300px;height:300px;border-radius:50%;
            border:1px solid rgba(46,134,193,0.15);
            bottom:-80px;right:-80px;
        }

        .login-left::after {
            content:'';
            position:absolute;
            width:180px;height:180px;border-radius:50%;
            border:1px solid rgba(46,134,193,0.1);
            top:-40px;left:-40px;
        }

        /* Panneau droit */
        .login-right {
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

        .btn-connexion {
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

        .btn-connexion:hover {
            opacity: 0.88;
            color: white;
        }

        .form-check-input {
            background-color: rgba(255,255,255,0.05);
            border-color: rgba(46,134,193,0.4);
        }

        .form-check-input:checked {
            background-color: #2e86c1;
            border-color: #2e86c1;
        }

        .forgot-link {
            font-size: 0.82rem;
            color: #2e86c1;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: #ffffff;
        }

        .divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 1.5rem 0;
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

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.2rem;
        }

        .feature-icon {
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
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="row g-0">

                {{-- Panneau gauche --}}
                <div class="col-lg-5 login-left">

                    {{-- Logo --}}
                    <div class="d-flex align-items-center gap-3 mb-5" style="position:relative;z-index:1;">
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
                            style="font-size:1.8rem;line-height:1.2;">
                            Bienvenue
                        </h2>
                        <h2 class="fw-bold mb-3"
                            style="font-size:1.8rem;line-height:1.2;
                                   -webkit-text-stroke:1.5px #2e86c1;color:transparent;">
                            sur votre espace
                        </h2>
                        <p style="font-size:0.88rem;color:rgba(255,255,255,0.5);line-height:1.7;">
                            Accédez à vos formations, suivez votre progression
                            et développez vos compétences.
                        </p>
                    </div>

                    {{-- Features --}}
                    <div style="position:relative;z-index:1;">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fa fa-laptop-code" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">Formations pratiques</div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);">Web · Mobile · Base de données</div>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fa fa-users" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">Formateurs certifiés</div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);">Experts du terrain</div>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fa fa-certificate" style="color:#2e86c1;font-size:13px;"></i>
                            </div>
                            <div>
                                <div class="text-white fw-semibold" style="font-size:0.85rem;">Certificat reconnu</div>
                                <div style="font-size:0.72rem;color:rgba(255,255,255,0.4);">Valeur sur le marché</div>
                            </div>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="d-flex gap-4 mt-4" style="position:relative;z-index:1;">
                        <div>
                           
                            <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);
                                        text-transform:uppercase;letter-spacing:1px;"></div>
                        </div>
                        <div style="width:1px;background:rgba(255,255,255,0.1);"></div>
                        <div>
                           
                            <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);
                                        text-transform:uppercase;letter-spacing:1px;"></div>
                        </div>
                        <div style="width:1px;background:rgba(255,255,255,0.1);"></div>
                        <div>
                            
                            <div style="font-size:0.65rem;color:rgba(255,255,255,0.4);
                                        text-transform:uppercase;letter-spacing:1px;"></div>
                        </div>
                    </div>
                </div>

                {{-- Panneau droit --}}
                <div class="col-lg-7 login-right">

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
                            Espace Apprenant
                        </span>
                    </div>

                    <h3 class="fw-bold text-white mb-1" style="font-size:1.5rem;">
                        Connexion
                    </h3>
                    <p style="font-size:0.85rem;color:rgba(255,255,255,0.4);margin-bottom:1.8rem;">
                        Entrez vos identifiants pour accéder à votre espace
                    </p>

                    {{-- Status --}}
                    @if (session('status'))
                        <div class="alert rounded-3 py-2 mb-3 small"
                             style="background:rgba(46,134,193,0.1);
                                    border:1px solid rgba(46,134,193,0.3);
                                    color:#2e86c1;">
                            <i class="fa fa-check-circle me-1"></i>{{ session('status') }}
                        </div>
                    @endif

                    {{-- Erreurs --}}
                    @if ($errors->any())
                        <div class="alert rounded-3 py-2 mb-3 small"
                             style="background:rgba(220,53,69,0.1);
                                    border:1px solid rgba(220,53,69,0.3);
                                    color:#ff6b6b;">
                            <i class="fa fa-exclamation-circle me-1"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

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
                                       required autofocus autocomplete="username">
                            </div>
                        </div>

                        {{-- Mot de passe --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-lock" style="font-size:13px;"></i>
                                </span>
                                <input id="password" type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="••••••••"
                                       required autocomplete="current-password">
                            </div>
                        </div>

                        {{-- Remember + Forgot --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input id="remember_me" type="checkbox"
                                       class="form-check-input" name="remember">
                                <label for="remember_me" class="form-check-label"
                                       style="font-size:0.82rem;color:rgba(255,255,255,0.5);">
                                    Se souvenir de moi
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">
                                    Mot de passe oublié ?
                                </a>
                            @endif
                        </div>

                        {{-- Bouton --}}
                        <button type="submit" class="btn btn-connexion w-100 mb-3">
                            <i class="fa fa-sign-in-alt me-2"></i>Se connecter
                        </button>

                        <div class="divider"></div>

                        {{-- Footer form --}}
                        <div class="text-center">
                            <span style="font-size:0.85rem;color:rgba(255,255,255,0.4);">
                                Pas encore de compte ?
                            </span>
                            <a href="{{ route('register') }}"
                               class="fw-bold ms-1 text-decoration-none"
                               style="color:#2e86c1;font-size:0.85rem;">
                                S'inscrire maintenant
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