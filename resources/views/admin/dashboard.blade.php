@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">
            Tableau de bord
        </h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Bonjour, <span class="fw-semibold" style="color:#2563eb;">{{ auth()->user()->name }}</span> 👋
            — Voici un aperçu de votre plateforme
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
         style="background:#f8fafc;border:1px solid #e2e8f0;">
        <i class="bi bi-calendar3" style="color:#2563eb;font-size:0.85rem;"></i>
        <span style="font-size:0.82rem;font-weight:600;color:#374151;">
            {{ now()->translatedFormat('l d F Y') }}
        </span>
    </div>
</div>

{{-- ═══════════════════════════
     Cartes statistiques
═══════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Utilisateurs --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 h-100 overflow-hidden"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="width:46px;height:46px;background:#eff6ff;">
                        <i class="bi bi-people-fill"
                           style="font-size:1.2rem;color:#2563eb;"></i>
                    </div>
                    <span class="badge rounded-pill"
                          style="background:#eff6ff;color:#2563eb;font-size:0.65rem;">
                        +{{ \App\Models\User::whereDate('created_at', today())->count() }} aujourd'hui
                    </span>
                </div>
                <div class="fw-bold" style="font-size:2rem;line-height:1;color:#0f172a;">
                    {{ \App\Models\User::count() }}
                </div>
                <div class="text-muted mt-1" style="font-size:0.78rem;">
                    Utilisateurs total
                </div>
                <div class="mt-3 pt-3" style="border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.users.index') }}"
                       class="text-decoration-none d-flex align-items-center gap-1"
                       style="font-size:0.75rem;color:#2563eb;font-weight:600;">
                        Voir la liste
                        <i class="bi bi-arrow-right" style="font-size:0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Formations --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 h-100 overflow-hidden"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="width:46px;height:46px;background:#f0fdf4;">
                        <i class="bi bi-book-fill"
                           style="font-size:1.2rem;color:#059669;"></i>
                    </div>
                    <span class="badge rounded-pill"
                          style="background:#f0fdf4;color:#059669;font-size:0.65rem;">
                        Actives
                    </span>
                </div>
                <div class="fw-bold" style="font-size:2rem;line-height:1;color:#0f172a;">
                    {{ \App\Models\Formation::count() }}
                </div>
                <div class="text-muted mt-1" style="font-size:0.78rem;">
                    Formations disponibles
                </div>
                <div class="mt-3 pt-3" style="border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.formations.index') }}"
                       class="text-decoration-none d-flex align-items-center gap-1"
                       style="font-size:0.75rem;color:#059669;font-weight:600;">
                        Voir la liste
                        <i class="bi bi-arrow-right" style="font-size:0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Sessions --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 h-100 overflow-hidden"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="width:46px;height:46px;background:#fefce8;">
                        <i class="bi bi-calendar3"
                           style="font-size:1.2rem;color:#d97706;"></i>
                    </div>
                    <span class="badge rounded-pill"
                          style="background:#fefce8;color:#d97706;font-size:0.65rem;">
                        Ouvertes
                    </span>
                </div>
                <div class="fw-bold" style="font-size:2rem;line-height:1;color:#0f172a;">
                    {{ \App\Models\SessionFormation::where('statut','ouverte')->count() }}
                </div>
                <div class="text-muted mt-1" style="font-size:0.78rem;">
                    Sessions ouvertes
                </div>
                <div class="mt-3 pt-3" style="border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.sessions.index') }}"
                       class="text-decoration-none d-flex align-items-center gap-1"
                       style="font-size:0.75rem;color:#d97706;font-weight:600;">
                        Voir la liste
                        <i class="bi bi-arrow-right" style="font-size:0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Inscriptions en attente --}}
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 rounded-4 h-100 overflow-hidden"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3"
                         style="width:46px;height:46px;background:#fdf4ff;">
                        <i class="bi bi-clipboard-check-fill"
                           style="font-size:1.2rem;color:#7c3aed;"></i>
                    </div>
                    <span class="badge rounded-pill"
                          style="background:#fdf4ff;color:#7c3aed;font-size:0.65rem;">
                        En attente
                    </span>
                </div>
                <div class="fw-bold" style="font-size:2rem;line-height:1;color:#0f172a;">
                    {{ \App\Models\Inscription::where('statut','en_attente')->count() }}
                </div>
                <div class="text-muted mt-1" style="font-size:0.78rem;">
                    Inscriptions à valider
                </div>
                <div class="mt-3 pt-3" style="border-top:1px solid #f1f5f9;">
                    <a href="{{ route('admin.inscriptions.index') }}"
                       class="text-decoration-none d-flex align-items-center gap-1"
                       style="font-size:0.75rem;color:#7c3aed;font-weight:600;">
                        Traiter
                        <i class="bi bi-arrow-right" style="font-size:0.7rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════
     Ligne 2
═══════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Stats secondaires --}}
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4"
             style="background:linear-gradient(135deg,#2563eb,#1d4ed8);
                    box-shadow:0 4px 15px rgba(37,99,235,.3);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.15);">
                    <i class="bi bi-person-badge-fill text-white"
                       style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white"
                         style="font-size:1.8rem;line-height:1;">
                        {{ \App\Models\Formateur::count() }}
                    </div>
                    <div class="text-white-50" style="font-size:0.78rem;">Formateurs</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4"
             style="background:linear-gradient(135deg,#059669,#047857);
                    box-shadow:0 4px 15px rgba(5,150,105,.3);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.15);">
                    <i class="bi bi-person-video3 text-white"
                       style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white"
                         style="font-size:1.8rem;line-height:1;">
                        {{ \App\Models\Apprenant::count() }}
                    </div>
                    <div class="text-white-50" style="font-size:0.78rem;">Apprenants</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4"
             style="background:linear-gradient(135deg,#7c3aed,#6d28d9);
                    box-shadow:0 4px 15px rgba(124,58,237,.3);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.15);">
                    <i class="bi bi-check-circle-fill text-white"
                       style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white"
                         style="font-size:1.8rem;line-height:1;">
                        {{ \App\Models\Inscription::where('statut','validee')->count() }}
                    </div>
                    <div class="text-white-50" style="font-size:0.78rem;">Inscriptions validées</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4"
             style="background:linear-gradient(135deg,#dc2626,#b91c1c);
                    box-shadow:0 4px 15px rgba(220,38,38,.3);">
            <div class="card-body p-4 d-flex align-items-center gap-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.15);">
                    <i class="bi bi-calendar-x-fill text-white"
                       style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white"
                         style="font-size:1.8rem;line-height:1;">
                        {{ \App\Models\SessionFormation::where('statut','fermee')->count() }}
                    </div>
                    <div class="text-white-50" style="font-size:0.78rem;">Sessions fermées</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════
     Tableau + Actions rapides
═══════════════════════════ --}}
<div class="row g-3">

    {{-- Derniers utilisateurs --}}
    <div class="col-lg-7">
        <div class="card border-0 rounded-4"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">

            <div class="card-header bg-white border-0 px-4 pt-4 pb-0 rounded-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color:#0f172a;">
                            <i class="bi bi-people-fill me-2"
                               style="color:#2563eb;"></i>
                            Derniers utilisateurs
                        </h6>
                        <p class="text-muted mb-0 mt-1" style="font-size:0.72rem;">
                            Les 5 derniers inscrits
                        </p>
                    </div>
                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-sm rounded-pill px-3"
                       style="background:#eff6ff;color:#2563eb;
                              border:none;font-size:0.75rem;font-weight:600;">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr style="background:#f8fafc;">
                                <th class="ps-4 py-3 text-uppercase fw-semibold"
                                    style="font-size:0.68rem;letter-spacing:0.8px;
                                           color:#64748b;border-bottom:1px solid #f1f5f9;">
                                    Utilisateur
                                </th>
                                <th class="py-3 text-uppercase fw-semibold d-none d-md-table-cell"
                                    style="font-size:0.68rem;letter-spacing:0.8px;
                                           color:#64748b;border-bottom:1px solid #f1f5f9;">
                                    Rôle
                                </th>
                                <th class="py-3 text-uppercase fw-semibold pe-4 text-end"
                                    style="font-size:0.68rem;letter-spacing:0.8px;
                                           color:#64748b;border-bottom:1px solid #f1f5f9;">
                                    Inscrit le
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach(\App\Models\User::with('role')->latest()->take(5)->get() as $user)
                            @php
                                $roles = [
                                    'administrateur' => ['bg'=>'#fee2e2','color'=>'#dc2626','icon'=>'bi-shield-fill'],
                                    'formateur'      => ['bg'=>'#d1fae5','color'=>'#059669','icon'=>'bi-person-badge-fill'],
                                    'apprenant'      => ['bg'=>'#eff6ff','color'=>'#2563eb','icon'=>'bi-mortarboard-fill'],
                                ];
                                $r = $roles[$user->role->nom] ?? ['bg'=>'#f1f5f9','color'=>'#64748b','icon'=>'bi-person'];
                            @endphp
                            <tr style="border-bottom:1px solid #f8fafc;">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center justify-content-center
                                                    rounded-circle fw-bold text-white flex-shrink-0"
                                             style="width:36px;height:36px;font-size:0.85rem;
                                                    background:linear-gradient(135deg,#2563eb,#7c3aed);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold"
                                                 style="font-size:0.85rem;color:#0f172a;">
                                                {{ $user->name }}
                                            </div>
                                            <div class="text-muted"
                                                 style="font-size:0.72rem;">
                                                {{ $user->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 d-none d-md-table-cell">
                                    <span class="d-inline-flex align-items-center gap-1
                                                 px-2 py-1 rounded-pill fw-semibold"
                                          style="background:{{ $r['bg'] }};
                                                 color:{{ $r['color'] }};
                                                 font-size:0.72rem;">
                                        <i class="bi {{ $r['icon'] }}"></i>
                                        {{ ucfirst($user->role->nom) }}
                                    </span>
                                </td>
                                <td class="py-3 pe-4 text-end">
                                    <span class="text-muted" style="font-size:0.75rem;">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Colonne droite --}}
    <div class="col-lg-5 d-flex flex-column gap-3">

        {{-- Accès rapides --}}
        <div class="card border-0 rounded-4"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;">
                    <i class="bi bi-lightning-charge-fill me-2"
                       style="color:#d97706;"></i>
                    Accès rapides
                </h6>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('admin.formations.create') }}"
                           class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none
                                  h-100"
                           style="background:#eff6ff;border:1px solid #bfdbfe;
                                  transition:0.2s;"
                           onmouseover="this.style.background='#dbeafe'"
                           onmouseout="this.style.background='#eff6ff'">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:32px;height:32px;background:#2563eb;">
                                <i class="bi bi-plus-lg text-white"
                                   style="font-size:0.85rem;"></i>
                            </div>
                            <span style="font-size:0.78rem;font-weight:600;color:#1e40af;">
                                Nouvelle formation
                            </span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.sessions.create') }}"
                           class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none
                                  h-100"
                           style="background:#f0fdf4;border:1px solid #bbf7d0;
                                  transition:0.2s;"
                           onmouseover="this.style.background='#dcfce7'"
                           onmouseout="this.style.background='#f0fdf4'">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:32px;height:32px;background:#059669;">
                                <i class="bi bi-calendar-plus text-white"
                                   style="font-size:0.85rem;"></i>
                            </div>
                            <span style="font-size:0.78rem;font-weight:600;color:#065f46;">
                                Nouvelle session
                            </span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.users.create') }}"
                           class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none
                                  h-100"
                           style="background:#fdf4ff;border:1px solid #e9d5ff;
                                  transition:0.2s;"
                           onmouseover="this.style.background='#f3e8ff'"
                           onmouseout="this.style.background='#fdf4ff'">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:32px;height:32px;background:#7c3aed;">
                                <i class="bi bi-person-plus text-white"
                                   style="font-size:0.85rem;"></i>
                            </div>
                            <span style="font-size:0.78rem;font-weight:600;color:#5b21b6;">
                                Nouvel utilisateur
                            </span>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.inscriptions.index') }}"
                           class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none
                                  h-100"
                           style="background:#fefce8;border:1px solid #fde68a;
                                  transition:0.2s;"
                           onmouseover="this.style.background='#fef9c3'"
                           onmouseout="this.style.background='#fefce8'">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:32px;height:32px;background:#d97706;">
                                <i class="bi bi-clipboard-check text-white"
                                   style="font-size:0.85rem;"></i>
                            </div>
                            <span style="font-size:0.78rem;font-weight:600;color:#92400e;">
                                Inscriptions
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Activité récente --}}
        <div class="card border-0 rounded-4 flex-grow-1"
             style="box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;">
                    <i class="bi bi-activity me-2" style="color:#7c3aed;"></i>
                    Activité récente
                </h6>

                @php
                    $dernieresInscriptions = \App\Models\Inscription::with('apprenant.user','session.formation')
                        ->latest()->take(4)->get();
                @endphp

                <div class="d-flex flex-column gap-3">
                    @forelse($dernieresInscriptions as $insc)
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center
                                    rounded-circle flex-shrink-0 mt-1"
                             style="width:8px;height:8px;background:#2563eb;
                                    margin-top:6px !important;flex-shrink:0;">
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-size:0.82rem;color:#0f172a;font-weight:500;">
                                <span class="fw-semibold">
                                    {{ $insc->apprenant->user->name }}
                                </span>
                                s'est inscrit à
                                <span class="fw-semibold" style="color:#2563eb;">
                                    {{ Str::limit($insc->session->formation->titre, 25) }}
                                </span>
                            </div>
                            <div class="text-muted" style="font-size:0.72rem;margin-top:2px;">
                                <i class="bi bi-clock me-1"></i>
                                {{ $insc->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @php
                            $sc = ['en_attente'=>['#fef3c7','#d97706'],'validee'=>['#d1fae5','#059669'],'annulee'=>['#f1f5f9','#64748b'],'refusee'=>['#fee2e2','#dc2626']];
                            $c = $sc[$insc->statut] ?? $sc['annulee'];
                        @endphp
                        <span class="rounded-pill px-2 py-1 fw-semibold flex-shrink-0"
                              style="background:{{ $c[0] }};color:{{ $c[1] }};
                                     font-size:0.65rem;">
                            {{ ucfirst(str_replace('_',' ',$insc->statut)) }}
                        </span>
                    </div>
                    @empty
                    <div class="text-center py-3">
                        <i class="bi bi-inbox d-block mb-2"
                           style="font-size:1.5rem;color:#cbd5e1;"></i>
                        <p class="text-muted small mb-0">Aucune activité récente</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@endsection