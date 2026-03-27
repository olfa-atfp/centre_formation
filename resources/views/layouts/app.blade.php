<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CFPTI Tozeur') — CFPTI Tozeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active: #2563eb;
        }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform .3s ease;
        }
        #sidebar .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        #sidebar .sidebar-brand span {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
        }
        #sidebar .sidebar-brand small {
            display: block;
            font-size: .7rem;
            color: var(--sidebar-text);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }
        #sidebar .nav-section {
            padding: .75rem 1rem .25rem;
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #475569;
            font-weight: 600;
        }
        #sidebar .nav-link {
            color: var(--sidebar-text);
            padding: .55rem 1.25rem;
            border-radius: 8px;
            margin: 2px .75rem;
            font-size: .875rem;
            display: flex;
            align-items: center;
            gap: .65rem;
            transition: all .2s;
        }
        #sidebar .nav-link:hover { background: rgba(255,255,255,.06); color: #e2e8f0; }
        #sidebar .nav-link.active { background: var(--sidebar-active); color: #fff; }
        #sidebar .nav-link i { font-size: 1rem; width: 18px; }

        /* ── Main ── */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .page-content { padding: 1.75rem; }

        /* ── Cards ── */
        .stat-card {
            border: none;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }
        .card { border: none; border-radius: 14px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; border-radius: 14px 14px 0 0 !important; padding: 1rem 1.25rem; }
        .table th { font-size: .75rem; text-transform: uppercase; letter-spacing: .8px; color: #64748b; font-weight: 600; border-bottom: 2px solid #f1f5f9; }
        .table td { vertical-align: middle; font-size: .875rem; }
        .badge { font-weight: 500; padding: .35em .65em; }

        /* ── Alerts flash ── */
        .flash-container { position: fixed; top: 1rem; right: 1rem; z-index: 9999; width: 320px; }

        /* ── Responsive ── */
        @media (max-width: 991px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── Sidebar ── --}}
<nav id="sidebar">
    <div class="sidebar-brand">
        <span><i class="bi bi-mortarboard-fill me-2" style="color:#2563eb"></i>CFPTI Tozeur</span>
        <small>Gestion des formations</small>
    </div>

    <div class="py-2">
        @auth
            {{-- ── ADMIN ── --}}
            @if(auth()->user()->isAdministrateur())
                <div class="nav-section">Tableau de bord</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>

                <div class="nav-section">Gestion</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Utilisateurs
                </a>
                <a href="{{ route('admin.roles.index') }}" class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i> Rôles
                </a>
                <a href="{{ route('admin.formateurs.index') }}" class="nav-link {{ request()->routeIs('admin.formateurs.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Formateurs
                </a>
                <a href="{{ route('admin.apprenants.index') }}" class="nav-link {{ request()->routeIs('admin.apprenants.*') ? 'active' : '' }}">
                    <i class="bi bi-person-video3"></i> Apprenants
                </a>

                <div class="nav-section">Formations</div>
                <a href="{{ route('admin.formations.index') }}" class="nav-link {{ request()->routeIs('admin.formations.*') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Formations
                </a>
                <a href="{{ route('admin.sessions.index') }}" class="nav-link {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Sessions
                </a>
                <a href="{{ route('admin.inscriptions.index') }}" class="nav-link {{ request()->routeIs('admin.inscriptions.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Inscriptions
                </a>

            {{-- ── FORMATEUR ── --}}
            @elseif(auth()->user()->isFormateur())
                <div class="nav-section">Menu</div>
                <a href="{{ route('formateur.dashboard') }}" class="nav-link {{ request()->routeIs('formateur.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="{{ route('formateur.mes-sessions') }}" class="nav-link {{ request()->routeIs('formateur.mes-sessions') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Mes sessions
                </a>
                <a href="{{ route('formateur.mes-apprenants') }}" class="nav-link {{ request()->routeIs('formateur.mes-apprenants') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Mes apprenants
                </a>
                <a href="{{ route('formateur.profil') }}" class="nav-link {{ request()->routeIs('formateur.profil') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Mon profil
                </a>

            {{-- ── APPRENANT ── --}}
            @elseif(auth()->user()->isApprenant())
                <div class="nav-section">Menu</div>
                <a href="{{ route('apprenant.dashboard') }}" class="nav-link {{ request()->routeIs('apprenant.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a href="{{ route('apprenant.catalogue') }}" class="nav-link {{ request()->routeIs('apprenant.catalogue') ? 'active' : '' }}">
                    <i class="bi bi-book"></i> Catalogue
                </a>
                <a href="{{ route('apprenant.mes-inscriptions') }}" class="nav-link {{ request()->routeIs('apprenant.mes-inscriptions') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Mes inscriptions
                </a>
                <a href="{{ route('apprenant.profil') }}" class="nav-link {{ request()->routeIs('apprenant.profil') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Mon profil
                </a>
            @endif
        @endauth
    </div>

    {{-- Déconnexion --}}
    @auth
    <div style="position:absolute;bottom:0;width:100%;padding:.75rem;border-top:1px solid rgba(255,255,255,.07)">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" style="color:#64748b">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>
    @endauth
</nav>

{{-- ── Main Content ── --}}
<div id="main-content">
    {{-- Topbar --}}
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none">Accueil</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        @auth
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3">
                {{ auth()->user()->role->nom }}
            </span>
            <span class="fw-semibold small text-dark">{{ auth()->user()->name }}</span>
        </div>
        @endauth
    </div>

    {{-- Flash messages --}}
    <div class="flash-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
    });
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            new bootstrap.Alert(a).close();
        });
    }, 4000);
</script>
@stack('scripts')
</body>
</html>
