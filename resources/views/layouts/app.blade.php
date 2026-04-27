<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CFPTI Tozeur') — CFPTI Tozeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 265px;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #eff6ff;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --topbar-height: 64px;
            --bg: #f1f5f9;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--bg);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            font-size: 0.875rem;
            color: #1e293b;
        }

        /* ════════════════════════════
           SIDEBAR
        ════════════════════════════ */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            overflow: hidden;
        }

        /* Brand */
        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }

        .sidebar-brand .brand-logo {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: var(--primary);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.3px;
            line-height: 1.2;
        }

        .sidebar-brand .brand-sub {
            font-size: 0.65rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-top: 1px;
        }

        /* User card */
        .sidebar-user {
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }

        .sidebar-user .user-avatar {
            width: 34px; height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.85rem; color: #fff;
            flex-shrink: 0;
        }

        .sidebar-user .user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: #e2e8f0;
            line-height: 1.2;
        }

        .sidebar-user .user-role {
            font-size: 0.68rem;
            color: #475569;
            margin-top: 1px;
        }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.75rem 0;
            scrollbar-width: none;
        }

        .sidebar-nav::-webkit-scrollbar { display: none; }

        .nav-section-label {
            padding: 0.75rem 1.25rem 0.25rem;
            font-size: 0.62rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #334155;
            font-weight: 700;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.52rem 1rem;
            margin: 1px 0.75rem;
            border-radius: 8px;
            color: var(--sidebar-text);
            font-size: 0.83rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .18s ease;
            position: relative;
        }

        .sidebar-link i {
            font-size: 1rem;
            width: 18px;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.06);
            color: #e2e8f0;
        }

        .sidebar-link.active {
            background: rgba(37,99,235,.18);
            color: #93c5fd;
        }

        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: -12px; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--primary);
            border-radius: 0 3px 3px 0;
        }

        .sidebar-link .badge-count {
            margin-left: auto;
            background: rgba(37,99,235,.25);
            color: #93c5fd;
            font-size: 0.65rem;
            padding: 2px 7px;
            border-radius: 20px;
            font-weight: 600;
        }

        /* Sidebar footer */
        .sidebar-footer {
            padding: 0.75rem;
            border-top: 1px solid rgba(255,255,255,.06);
            flex-shrink: 0;
        }

        .sidebar-footer .logout-btn {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.52rem 1rem;
            border-radius: 8px;
            color: #64748b;
            font-size: 0.83rem;
            font-weight: 500;
            width: 100%;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all .18s;
        }

        .sidebar-footer .logout-btn:hover {
            background: rgba(220,38,38,.1);
            color: #f87171;
        }

        /* Overlay mobile */
        #sidebarOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 199;
        }

        /* ════════════════════════════
           MAIN
        ════════════════════════════ */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
        }

        .topbar .breadcrumb {
            font-size: 0.75rem;
            color: #64748b;
            margin: 0;
        }

        .topbar .breadcrumb-item + .breadcrumb-item::before {
            color: #94a3b8;
        }

        .topbar-actions .btn-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            color: #64748b;
            font-size: 0.95rem;
            transition: all .18s;
            text-decoration: none;
        }

        .topbar-actions .btn-icon:hover {
            background: var(--primary-light);
            border-color: #bfdbfe;
            color: var(--primary);
        }

        .topbar-actions .user-pill {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.3rem 0.75rem 0.3rem 0.3rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 50px;
            cursor: pointer;
            transition: all .18s;
        }

        .topbar-actions .user-pill:hover {
            background: var(--primary-light);
            border-color: #bfdbfe;
        }

        .topbar-actions .user-pill .avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg,#2563eb,#7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem; font-weight: 700; color: #fff;
        }

        .topbar-actions .user-pill .name {
            font-size: 0.78rem;
            font-weight: 600;
            color: #1e293b;
        }

        .topbar-actions .role-badge {
            font-size: 0.65rem;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 600;
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid #bfdbfe;
        }

        /* Page content */
        .page-content {
            padding: 1.75rem;
            flex: 1;
        }

        /* ════════════════════════════
           CARDS
        ════════════════════════════ */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 14px 14px 0 0 !important;
            padding: 1rem 1.25rem;
        }

        /* ════════════════════════════
           TABLE
        ════════════════════════════ */
        .table th {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            font-weight: 600;
            border-bottom: 2px solid #f1f5f9;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.875rem;
            border-color: #f8fafc;
        }

        .table-hover tbody tr:hover {
            background: #f8fafc;
        }

        /* ════════════════════════════
           BADGES
        ════════════════════════════ */
        .badge { font-weight: 500; padding: .35em .65em; }

        /* ════════════════════════════
           FLASH MESSAGES
        ════════════════════════════ */
        .flash-container {
            position: fixed;
            top: 1rem; right: 1rem;
            z-index: 9999;
            width: 340px;
        }

        .flash-container .alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
            font-size: 0.85rem;
            padding: 0.9rem 1rem;
        }

        /* ════════════════════════════
           FORMS
        ════════════════════════════ */
        .form-control, .form-select {
            border-color: #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            transition: all .18s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        /* ════════════════════════════
           BUTTONS
        ════════════════════════════ */
        .btn {
            border-radius: 8px;
            font-size: 0.83rem;
            font-weight: 500;
            transition: all .18s;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* ════════════════════════════
           RESPONSIVE
        ════════════════════════════ */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.show {
                transform: translateX(0);
            }
            #sidebarOverlay.show {
                display: block;
            }
            #main-content {
                margin-left: 0;
            }
        }

        /* ════════════════════════════
           SCROLLBAR
        ════════════════════════════ */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    @stack('styles')
</head>
<body>

{{-- ════════════════════════════
     SIDEBAR
════════════════════════════ --}}
<nav id="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <div class="brand-logo">
            <i class="bi bi-mortarboard-fill text-white" style="font-size:1.1rem;"></i>
        </div>
        <div>
            <div class="brand-name">CFPTI Tozeur</div>
            <div class="brand-sub">Gestion des formations</div>
        </div>
    </div>

    {{-- User info --}}
    @auth
    <div class="sidebar-user d-flex align-items-center gap-2">
        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="overflow-hidden">
            <div class="user-name text-truncate">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ auth()->user()->role->nom ?? 'Utilisateur' }}</div>
        </div>
    </div>
    @endauth

    {{-- Navigation --}}
    <div class="sidebar-nav">
        @auth

            {{-- ── ADMIN ── --}}
            @if(auth()->user()->isAdministrateur())

                <div class="nav-section-label">Tableau de bord</div>
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>

                <div class="nav-section-label">Gestion des utilisateurs</div>
                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Utilisateurs
                </a>
                <a href="{{ route('admin.roles.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i> Rôles
                </a>
                <a href="{{ route('admin.formateurs.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.formateurs.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i> Formateurs
                </a>
                <a href="{{ route('admin.apprenants.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.apprenants.*') ? 'active' : '' }}">
                    <i class="bi bi-person-video3"></i> Apprenants
                </a>

                <div class="nav-section-label">Formations</div>
                <a href="{{ route('admin.formations.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.formations.*') ? 'active' : '' }}">
                    <i class="bi bi-book-fill"></i> Formations
                </a>
                <a href="{{ route('admin.sessions.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Sessions
                </a>
                <a href="{{ route('admin.inscriptions.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.inscriptions.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check-fill"></i> Inscriptions
                </a>

                <div class="nav-section-label">Site</div>
                <a href="{{ route('index') }}" target="_blank"
                   class="sidebar-link">
                    <i class="bi bi-globe"></i> Voir le site
                    <i class="bi bi-box-arrow-up-right ms-auto"
                       style="font-size:0.65rem;opacity:0.5;"></i>
                </a>

            {{-- ── FORMATEUR ── --}}
            @elseif(auth()->user()->isFormateur())

                <div class="nav-section-label">Menu</div>
                <a href="{{ route('formateur.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('formateur.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('formateur.mes-sessions') }}"
                   class="sidebar-link {{ request()->routeIs('formateur.mes-sessions') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i> Mes sessions
                </a>
                <a href="{{ route('formateur.mes-apprenants') }}"
   class="sidebar-link {{ request()->routeIs('formateur.mes-apprenants') ? 'active' : '' }}">
    <i class="bi bi-people-fill"></i> Mes apprenants
</a>
                <a href="{{ route('formateur.profil') }}"
                   class="sidebar-link {{ request()->routeIs('formateur.profil') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Mon profil
                </a>

                <div class="nav-section-label">Site</div>
                <a href="{{ route('index') }}" target="_blank" class="sidebar-link">
                    <i class="bi bi-globe"></i> Voir le site
                    <i class="bi bi-box-arrow-up-right ms-auto"
                       style="font-size:0.65rem;opacity:0.5;"></i>
                </a>

            {{-- ── APPRENANT ── --}}
            @elseif(auth()->user()->isApprenant())

                <div class="nav-section-label">Menu</div>
                <a href="{{ route('apprenant.mes-inscriptions') }}"
                   class="sidebar-link {{ request()->routeIs('apprenant.mes-inscriptions') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check-fill"></i> Mes inscriptions
                </a>
                <a href="{{ route('apprenant.profil') }}"
                   class="sidebar-link {{ request()->routeIs('apprenant.profil') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Mon profil
                </a>

                <div class="nav-section-label">Catalogue</div>
                <a href="{{ route('course') }}" target="_blank" class="sidebar-link">
                    <i class="bi bi-book-fill"></i> Formations
                    <i class="bi bi-box-arrow-up-right ms-auto"
                       style="font-size:0.65rem;opacity:0.5;"></i>
                </a>

            @endif
        @endauth
    </div>

    {{-- Footer déconnexion --}}
    @auth
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-left"></i>
                Déconnexion
            </button>
        </form>
    </div>
    @endauth

</nav>

{{-- Overlay mobile --}}
<div id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- ════════════════════════════
     MAIN CONTENT
════════════════════════════ --}}
<div id="main-content">

    {{-- Topbar --}}
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">

            {{-- Toggle mobile --}}
            <button class="btn-icon d-lg-none border-0 bg-transparent p-0"
                    onclick="openSidebar()" style="width:36px;height:36px;">
                <i class="bi bi-list" style="font-size:1.3rem;color:#374151;"></i>
            </button>

            {{-- Breadcrumb --}}
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"
                               class="text-decoration-none text-muted">
                                <i class="bi bi-house-fill" style="font-size:0.75rem;"></i>
                            </a>
                        </li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>

        {{-- Topbar droite --}}
        <div class="topbar-actions d-flex align-items-center gap-2">

            {{-- Lien site --}}
            <a href="{{ route('index') }}" target="_blank"
               class="btn-icon" title="Voir le site">
                <i class="bi bi-globe2"></i>
            </a>

            {{-- Notifications --}}
            <div class="btn-icon position-relative" style="cursor:pointer;">
                <i class="bi bi-bell"></i>
                <span class="position-absolute top-0 end-0 translate-middle
                             badge rounded-pill bg-danger"
                      style="font-size:0.5rem;padding:3px 5px;transform:translate(20%,-20%) !important;">
                    •
                </span>
            </div>

            {{-- User pill --}}
            @auth
            <div class="user-pill">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="name d-none d-sm-inline">
                    {{ auth()->user()->name }}
                </span>
                <span class="role-badge d-none d-md-inline">
                    {{ auth()->user()->role->nom ?? '' }}
                </span>
            </div>
            @endauth
        </div>
    </div>

    {{-- Flash messages --}}
    <div class="flash-container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible d-flex align-items-center gap-2"
                 role="alert">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible d-flex align-items-center gap-2"
                 role="alert">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible d-flex align-items-center gap-2"
                 role="alert">
                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                <div>{{ session('info') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Page content --}}
    <div class="page-content">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('show');
        document.getElementById('sidebarOverlay').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.remove('show');
        document.body.style.overflow = '';
    }

    // Fermer avec Escape
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeSidebar();
    });

    // Auto-close flash
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            try { new bootstrap.Alert(a).close(); } catch(e) {}
        });
    }, 4500);
</script>

@stack('scripts')
</body>
</html>