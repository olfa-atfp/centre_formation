@extends('layouts.app')
@section('title', 'Détail utilisateur')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">Utilisateurs</a>
    </li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">Détail utilisateur</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Informations complètes de l'utilisateur
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}"
           class="btn btn-sm fw-semibold rounded-3"
           style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="btn btn-sm fw-semibold rounded-3"
           style="background:#f8fafc;color:#64748b;border:1px solid #e2e8f0;">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Colonne gauche --}}
    <div class="col-lg-4">

        {{-- Carte profil --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4 text-center">

                {{-- Avatar --}}
                @php
                    $photo = $user->apprenant?->photo_profil ?? $user->formateur?->photo ?? null;
                @endphp

                @if($photo)
                    <img src="{{ Storage::url($photo) }}"
                         class="rounded-circle mb-3"
                         style="width:90px;height:90px;object-fit:cover;
                                border:4px solid #eff6ff;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center
                                fw-bold text-white mx-auto mb-3"
                         style="width:90px;height:90px;font-size:2rem;
                                background:linear-gradient(135deg,#2563eb,#7c3aed);
                                border:4px solid #eff6ff;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-1" style="color:#0f172a;">{{ $user->name }}</h5>
                <p class="text-muted mb-3" style="font-size:0.82rem;">{{ $user->email }}</p>

                {{-- Badge rôle --}}
                @php
                    $roles = [
                        'administrateur' => ['bg'=>'#fee2e2','color'=>'#dc2626','icon'=>'bi-shield-fill'],
                        'formateur'      => ['bg'=>'#d1fae5','color'=>'#059669','icon'=>'bi-person-badge-fill'],
                        'apprenant'      => ['bg'=>'#eff6ff','color'=>'#2563eb','icon'=>'bi-mortarboard-fill'],
                    ];
                    $r = $roles[$user->role->nom] ?? ['bg'=>'#f1f5f9','color'=>'#64748b','icon'=>'bi-person'];
                @endphp
                <span class="d-inline-flex align-items-center gap-1 px-3 py-2
                             rounded-pill fw-semibold mb-3"
                      style="background:{{ $r['bg'] }};color:{{ $r['color'] }};
                             font-size:0.78rem;">
                    <i class="bi {{ $r['icon'] }}"></i>
                    {{ ucfirst($user->role->nom) }}
                </span>

                <hr style="border-color:#f1f5f9;">

                {{-- Infos de base --}}
                <div class="text-start d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-envelope-fill"
                           style="color:#2563eb;width:16px;"></i>
                        {{ $user->email }}
                    </div>
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-calendar-fill"
                           style="color:#2563eb;width:16px;"></i>
                        Inscrit le {{ $user->created_at->format('d/m/Y') }}
                    </div>

                    {{-- Infos apprenant --}}
                    @if($user->apprenant)
                        @if($user->apprenant->telephone)
                        <div class="d-flex align-items-center gap-2"
                             style="font-size:0.82rem;color:#475569;">
                            <i class="bi bi-telephone-fill"
                               style="color:#2563eb;width:16px;"></i>
                            {{ $user->apprenant->telephone }}
                        </div>
                        @endif
                        @if($user->apprenant->adresse)
                        <div class="d-flex align-items-center gap-2"
                             style="font-size:0.82rem;color:#475569;">
                            <i class="bi bi-geo-alt-fill"
                               style="color:#2563eb;width:16px;"></i>
                            {{ $user->apprenant->adresse }}
                        </div>
                        @endif
                        @if($user->apprenant->date_naissance)
                        <div class="d-flex align-items-center gap-2"
                             style="font-size:0.82rem;color:#475569;">
                            <i class="bi bi-calendar2-fill"
                               style="color:#2563eb;width:16px;"></i>
                            {{ $user->apprenant->date_naissance->format('d/m/Y') }}
                            ({{ $user->apprenant->date_naissance->age }} ans)
                        </div>
                        @endif

                        {{-- Statut --}}
                        @php
                            $sc = [
                                'actif'    => ['#d1fae5','#059669'],
                                'inactif'  => ['#f1f5f9','#64748b'],
                                'suspendu' => ['#fee2e2','#dc2626'],
                            ];
                            $c = $sc[$user->apprenant->statut] ?? $sc['inactif'];
                        @endphp
                        <div class="mt-1">
                            <span class="rounded-pill px-3 py-1 fw-semibold"
                                  style="background:{{ $c[0] }};color:{{ $c[1] }};
                                         font-size:0.75rem;">
                                ● Compte {{ $user->apprenant->statut }}
                            </span>
                        </div>
                    @endif

                    {{-- Infos formateur --}}
                    @if($user->formateur)
                        @if($user->formateur->specialite)
                        <div class="d-flex align-items-center gap-2"
                             style="font-size:0.82rem;color:#475569;">
                            <i class="bi bi-code-slash"
                               style="color:#2563eb;width:16px;"></i>
                            {{ $user->formateur->specialite }}
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:0.85rem;">
                    <i class="bi bi-lightning-charge-fill me-2"
                       style="color:#d97706;"></i>
                    Actions
                </h6>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}"
                       class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none"
                       style="background:#eff6ff;border:1px solid #bfdbfe;">
                        <i class="bi bi-pencil-fill"
                           style="color:#2563eb;font-size:0.85rem;"></i>
                        <span style="font-size:0.82rem;font-weight:600;color:#1e40af;">
                            Modifier l'utilisateur
                        </span>
                    </a>

                    @if($user->apprenant)
                    <a href="{{ route('admin.apprenants.show', $user->apprenant) }}"
                       class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none"
                       style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <i class="bi bi-person-lines-fill"
                           style="color:#059669;font-size:0.85rem;"></i>
                        <span style="font-size:0.82rem;font-weight:600;color:#065f46;">
                            Voir profil apprenant
                        </span>
                    </a>
                    @endif

                    @if($user->formateur)
                    <a href="{{ route('admin.formateurs.show', $user->formateur) }}"
                       class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none"
                       style="background:#fdf4ff;border:1px solid #e9d5ff;">
                        <i class="bi bi-person-badge-fill"
                           style="color:#7c3aed;font-size:0.85rem;"></i>
                        <span style="font-size:0.82rem;font-weight:600;color:#5b21b6;">
                            Voir profil formateur
                        </span>
                    </a>
                    @endif

                    <form method="POST"
                          action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="d-flex align-items-center gap-2 rounded-3 p-3
                                       w-100 border-0 text-start"
                                style="background:#fee2e2;border:1px solid #fecaca !important;
                                       cursor:pointer;">
                            <i class="bi bi-trash-fill"
                               style="color:#dc2626;font-size:0.85rem;"></i>
                            <span style="font-size:0.82rem;font-weight:600;color:#991b1b;">
                                Supprimer l'utilisateur
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    {{-- Colonne droite --}}
    <div class="col-lg-8">

        {{-- Infos détaillées apprenant --}}
        @if($user->apprenant)
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4" style="color:#0f172a;">
                    <i class="bi bi-person-vcard-fill me-2"
                       style="color:#2563eb;"></i>
                    Profil apprenant
                </h6>
                <div class="row g-3">
                    @foreach([
                        ['bi-mortarboard-fill', 'Niveau d\'études', $user->apprenant->niveau_etudes ?? '—'],
                        ['bi-code-slash', 'Spécialité', $user->apprenant->specialite ?? '—'],
                        ['bi-award-fill', 'Diplôme', $user->apprenant->diplome ?? '—'],
                        ['bi-geo-alt-fill', 'Adresse', $user->apprenant->adresse ?? '—'],
                    ] as $info)
                    <div class="col-sm-6">
                        <div class="rounded-3 p-3"
                             style="background:#f8fafc;border:1px solid #f1f5f9;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi {{ $info[0] }}"
                                   style="color:#2563eb;font-size:0.82rem;"></i>
                                <span style="font-size:0.68rem;font-weight:600;
                                             text-transform:uppercase;letter-spacing:0.8px;
                                             color:#94a3b8;">
                                    {{ $info[1] }}
                                </span>
                            </div>
                            <div style="font-size:0.85rem;font-weight:500;color:#0f172a;">
                                {{ $info[2] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Stats inscriptions --}}
                <div class="row g-3 mt-1">
                    <div class="col-4">
                        <div class="rounded-3 p-3 text-center"
                             style="background:#eff6ff;border:1px solid #bfdbfe;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#2563eb;line-height:1;">
                                {{ $user->apprenant->inscriptions()->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.72rem;">Total</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-3 text-center"
                             style="background:#d1fae5;border:1px solid #a7f3d0;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#059669;line-height:1;">
                                {{ $user->apprenant->inscriptions()->where('statut','validee')->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.72rem;">Validées</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-3 text-center"
                             style="background:#fef3c7;border:1px solid #fde68a;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#d97706;line-height:1;">
                                {{ $user->apprenant->inscriptions()->where('statut','en_attente')->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.72rem;">En attente</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dernières inscriptions --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-0 rounded-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold mb-0" style="color:#0f172a;">
                        <i class="bi bi-clipboard-check-fill me-2"
                           style="color:#7c3aed;"></i>
                        Inscriptions
                    </h6>
                    <a href="{{ route('admin.apprenants.show', $user->apprenant) }}"
                       class="btn btn-sm rounded-pill px-3"
                       style="background:#eff6ff;color:#2563eb;
                              border:none;font-size:0.75rem;font-weight:600;">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @php
                    $inscriptions = $user->apprenant->inscriptions()
                        ->with('session.formation')->latest()->take(5)->get();
                    $statuts = [
                        'en_attente' => ['bg'=>'#fef3c7','color'=>'#d97706','icon'=>'bi-hourglass-split'],
                        'validee'    => ['bg'=>'#d1fae5','color'=>'#059669','icon'=>'bi-check-circle-fill'],
                        'annulee'    => ['bg'=>'#f1f5f9','color'=>'#64748b','icon'=>'bi-dash-circle'],
                        'refusee'    => ['bg'=>'#fee2e2','color'=>'#dc2626','icon'=>'bi-x-circle-fill'],
                    ];
                @endphp

                @if($inscriptions->isNotEmpty())
                <div class="px-4 pb-4 d-flex flex-column gap-2">
                    @foreach($inscriptions as $insc)
                    @php $s = $statuts[$insc->statut] ?? $statuts['annulee']; @endphp
                    <div class="d-flex align-items-center gap-3 rounded-3 p-3"
                         style="background:#f8fafc;border:1px solid #f1f5f9;">
                        <div class="d-flex align-items-center justify-content-center
                                    rounded-3 flex-shrink-0"
                             style="width:38px;height:38px;background:#eff6ff;">
                            <i class="bi bi-book-fill"
                               style="color:#2563eb;font-size:0.95rem;"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-semibold text-truncate"
                                 style="font-size:0.85rem;color:#0f172a;">
                                {{ $insc->session->formation->titre }}
                            </div>
                            <div class="text-muted" style="font-size:0.72rem;margin-top:2px;">
                                <i class="bi bi-calendar2 me-1"></i>
                                {{ $insc->session->date_debut->format('d/m/Y') }}
                            </div>
                        </div>
                        <span class="rounded-pill px-2 py-1 fw-semibold flex-shrink-0"
                              style="background:{{ $s['bg'] }};color:{{ $s['color'] }};
                                     font-size:0.72rem;">
                            <i class="bi {{ $s['icon'] }} me-1"></i>
                            {{ ucfirst(str_replace('_',' ',$insc->statut)) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4 px-4">
                    <i class="bi bi-clipboard-x d-block mb-2"
                       style="font-size:1.5rem;color:#cbd5e1;"></i>
                    <p class="text-muted small mb-0">Aucune inscription</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Infos formateur --}}
        @elseif($user->formateur)
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4" style="color:#0f172a;">
                    <i class="bi bi-person-badge-fill me-2" style="color:#059669;"></i>
                    Profil formateur
                </h6>
                <div class="row g-3">
                    @foreach([
                        ['bi-code-slash','Spécialité', $user->formateur->specialite ?? '—'],
                        ['bi-telephone-fill','Téléphone', $user->formateur->telephone ?? '—'],
                        ['bi-geo-alt-fill','Adresse', $user->formateur->adresse ?? '—'],
                        ['bi-calendar-check','Nb sessions', $user->formateur->sessions()->count().' session(s)'],
                    ] as $info)
                    <div class="col-sm-6">
                        <div class="rounded-3 p-3"
                             style="background:#f8fafc;border:1px solid #f1f5f9;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi {{ $info[0] }}"
                                   style="color:#059669;font-size:0.82rem;"></i>
                                <span style="font-size:0.68rem;font-weight:600;
                                             text-transform:uppercase;letter-spacing:0.8px;
                                             color:#94a3b8;">
                                    {{ $info[1] }}
                                </span>
                            </div>
                            <div style="font-size:0.85rem;font-weight:500;color:#0f172a;">
                                {{ $info[2] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Admin --}}
        @else
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-5 text-center">
                <div class="d-flex align-items-center justify-content-center
                            rounded-circle mx-auto mb-3"
                     style="width:64px;height:64px;background:#fee2e2;">
                    <i class="bi bi-shield-fill"
                       style="font-size:1.8rem;color:#dc2626;"></i>
                </div>
                <h6 class="fw-bold mb-1" style="color:#0f172a;">Administrateur</h6>
                <p class="text-muted small mb-0">
                    Cet utilisateur a un accès administrateur complet à la plateforme.
                </p>
            </div>
        </div>
        @endif

    </div>
</div>

@endsection