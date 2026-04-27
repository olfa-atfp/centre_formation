<!-- Navbar Start -->
<nav id="mainNavbar" class="navbar navbar-expand-lg px-0 py-0"
     style="position:absolute;top:0;left:0;right:0;width:100%;z-index:999;
            background:transparent;border-bottom:1px solid rgba(255,255,255,0.1);
            transition:all 0.4s ease;">

    <div class="container-fluid px-4 px-lg-5">

        {{-- Brand + Logo --}}
        <a href="{{ route('index') }}" class="navbar-brand d-flex align-items-center gap-2">
    
    <img src="{{ asset('Front_template/img/logo.png') }}" 
     alt="Logo CFPT"
     class="rounded-circle border border-2 border-primary p-1"
     style="height:40px;width:40px;object-fit:cover;transform:scale(1.2);">

    <div class="d-flex flex-column lh-1">
        <span class="fw-bold brand-name text-white" style="font-size:1rem;">
            CFPTI Tozeur
        </span>
        <span class="text-uppercase" 
              style="font-size:0.62rem;letter-spacing:2px;color:rgba(46,134,193,0.9);">
            Centre de Formation
        </span>
    </div>
</a>

        <button type="button" class="navbar-toggler border-0 ms-auto me-3"
                data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <i class="fa fa-bars text-white"></i>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">

            {{-- Capsule centrale blanche --}}
            <div class="navbar-capsule d-none d-lg-flex align-items-center gap-1 px-3 py-2 mx-auto"
                 style="background:rgba(255,255,255,0.95);
                        border:1px solid rgba(255,255,255,0.3);
                        border-radius:50px;">

                <a href="{{ route('index') }}"
                   class="nav-link px-3 py-1 fw-semibold rounded-pill"
                   style="background:#2e86c1;color:#ffffff;font-size:0.85rem;">
                    Accueil
                </a>
                <a href="{{ route('about') }}"
                   class="nav-link px-3 py-1 fw-semibold nav-pill-link"
                   style="color:#0a2d45;font-size:0.85rem;border-radius:50px;">
                    À propos
                </a>
                <a href="{{ route('course') }}"
                   class="nav-link px-3 py-1 fw-semibold nav-pill-link"
                   style="color:#0a2d45;font-size:0.85rem;border-radius:50px;">
                    Formations
                </a>

                

                <a href="{{ route('contact') }}"
                   class="nav-link px-3 py-1 fw-semibold nav-pill-link"
                   style="color:#0a2d45;font-size:0.85rem;border-radius:50px;">
                    Contact
                </a>
            </div>

            {{-- Mobile liens --}}
            <div class="d-lg-none navbar-nav p-3"
                 style="background:rgba(10,29,45,0.95);border-radius:12px;margin:8px;">
                <a href="{{ route('index') }}" class="nav-link text-white py-2">Accueil</a>
                <a href="{{ route('about') }}" class="nav-link text-white py-2">À propos</a>
                <a href="{{ route('course') }}" class="nav-link text-white py-2">Formations</a>
                <a href="{{ route('team') }}" class="nav-link text-white py-2">Notre équipe</a>
                <a href="{{ route('testimonial') }}" class="nav-link text-white py-2">Testimonial</a>
                <a href="{{ route('contact') }}" class="nav-link text-white py-2">Contact</a>
            </div>

            {{-- Boutons auth --}}
            <div class="d-flex align-items-center gap-2 p-3 p-lg-0">
                @auth
                    @php $apprenant = auth()->user()->apprenant; @endphp

                    <a href="{{ route('apprenant.profil') }}"
                       class="d-flex flex-column align-items-center gap-1 text-decoration-none px-2 py-1 rounded-3"
                       style="border:1px solid rgba(255,255,255,0.25);
                              background:rgba(255,255,255,0.1);">
                        @if($apprenant && $apprenant->photo_profil)
                            <img src="{{ Storage::url($apprenant->photo_profil) }}"
                                 alt="{{ auth()->user()->name }}"
                                 style="width:32px;height:32px;border-radius:50%;
                                        object-fit:cover;border:2px solid #2e86c1;">
                        @else
                            <span class="d-flex align-items-center justify-content-center rounded-circle fw-bold"
                                  style="width:32px;height:32px;font-size:13px;
                                         background:linear-gradient(135deg,#1a5276,#2e86c1);
                                         color:#fff;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        @endif
                        <span style="font-size:10px;line-height:1;color:rgba(255,255,255,0.9);">
                            {{ auth()->user()->name }}
                        </span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn fw-semibold rounded-pill px-3 py-2"
                                style="background:rgba(255,255,255,0.1);
                                       border:1px solid rgba(255,255,255,0.3);
                                       color:#ffffff;font-size:0.82rem;">
                            <i class="fa fa-sign-out-alt me-1"></i>Déconnexion
                        </button>
                    </form>

                @else
                    <a href="{{ route('login') }}"
                       class="btn fw-semibold rounded-pill px-3 py-2"
                       style="background:transparent;
                              border:1px solid rgba(255,255,255,0.3);
                              color:#ffffff;font-size:0.82rem;">
                        <i class="fa fa-sign-in-alt me-1"></i>Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="btn fw-semibold rounded-pill px-4 py-2 d-flex align-items-center gap-2"
                       style="background:linear-gradient(135deg,#1a5276,#2e86c1);
                              border:none;color:#ffffff;font-size:0.82rem;">
                        S'inscrire
                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                              style="width:22px;height:22px;background:rgba(255,255,255,0.2);">
                            <i class="fa fa-arrow-right" style="font-size:10px;"></i>
                        </span>
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

<style>
    .nav-pill-link:hover {
        background: rgba(46,134,193,0.12) !important;
        color: #1a5276 !important;
    }

    .navbar-is-solid .nav-pill-link:hover,
    .navbar-is-scrolled .nav-pill-link:hover {
        background: rgba(255,255,255,0.1) !important;
        color: #ffffff !important;
    }

    .dropdown-item:hover {
        background: rgba(46,134,193,0.15) !important;
        color: #ffffff !important;
    }

    .navbar-is-solid {
        position: fixed !important;
        background: rgba(10,29,45,0.97) !important;
        border-bottom: 1px solid rgba(46,134,193,0.2) !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2) !important;
    }

    .navbar-is-scrolled {
        position: fixed !important;
        background: rgba(10,29,45,0.95) !important;
        border-bottom: 1px solid rgba(46,134,193,0.2) !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navbar  = document.getElementById('mainNavbar');
        const capsule = navbar.querySelector('.navbar-capsule');
        const isHome  = {{ request()->routeIs('index') ? 'true' : 'false' }};

        function setSolid() {
            navbar.classList.add('navbar-is-solid');
            navbar.classList.remove('navbar-is-scrolled');
            if (capsule) {
                capsule.style.background = 'rgba(255,255,255,0.08)';
                capsule.style.borderColor = 'rgba(255,255,255,0.15)';
                capsule.querySelectorAll('.nav-pill-link').forEach(function(l) {
                    l.style.color = 'rgba(255,255,255,0.9)';
                });
            }
            document.body.style.paddingTop = navbar.offsetHeight + 'px';
        }

        function setTransparent() {
            navbar.classList.remove('navbar-is-solid', 'navbar-is-scrolled');
            navbar.style.background = 'transparent';
            if (capsule) {
                capsule.style.background = 'rgba(255,255,255,0.95)';
                capsule.style.borderColor = 'rgba(255,255,255,0.3)';
                capsule.querySelectorAll('.nav-pill-link').forEach(function(l) {
                    l.style.color = '#0a2d45';
                });
            }
            document.body.style.paddingTop = '0';
        }

        function setScrolled() {
            navbar.classList.add('navbar-is-scrolled');
            navbar.classList.remove('navbar-is-solid');
            if (capsule) {
                capsule.style.background = 'rgba(255,255,255,0.08)';
                capsule.style.borderColor = 'rgba(255,255,255,0.15)';
                capsule.querySelectorAll('.nav-pill-link').forEach(function(l) {
                    l.style.color = 'rgba(255,255,255,0.9)';
                });
            }
        }

        if (isHome) {
            setTransparent();
            window.addEventListener('scroll', function () {
                if (window.scrollY > 80) {
                    setScrolled();
                } else {
                    setTransparent();
                }
            });
        } else {
            setSolid();
        }
    });
</script>
<!-- Navbar End -->