@extends('layouts.app')
@section('title', 'Profil formateur')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.formateurs.index') }}" class="text-decoration-none">
            Formateurs
        </a>
    </li>
    <li class="breadcrumb-item active">{{ $formateur->user->name }}</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">Profil formateur</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Informations complètes du formateur
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.formateurs.edit', $formateur) }}"
           class="btn btn-sm fw-semibold rounded-3"
           style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <a href="{{ route('admin.formateurs.index') }}"
           class="btn btn-sm fw-semibold rounded-3"
           style="background:#f8fafc;color:#64748b;border:1px solid #e2e8f0;">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- ═══════════════════════════════
         Colonne gauche
    ═══════════════════════════════ --}}
    <div class="col-lg-4">

        {{-- Carte profil --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4 text-center">

                {{-- Avatar --}}
                <div class="rounded-circle d-flex align-items-center justify-content-center
                            fw-bold text-white mx-auto mb-3"
                     style="width:90px;height:90px;font-size:2rem;
                            background:linear-gradient(135deg,#059669,#047857);
                            border:4px solid #f0fdf4;">
                    {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                </div>

                <h5 class="fw-bold mb-1" style="color:#0f172a;">
                    {{ $formateur->user->name }}
                </h5>
                <p class="text-muted mb-2" style="font-size:0.82rem;">
                    {{ $formateur->user->email }}
                </p>

                {{-- Spécialité --}}
                @if($formateur->specialite)
                <span class="d-inline-flex align-items-center gap-1 px-3 py-2
                             rounded-pill fw-semibold mb-3"
                      style="background:#f0fdf4;color:#059669;font-size:0.78rem;
                             border:1px solid #bbf7d0;">
                    <i class="bi bi-code-slash"></i>
                    {{ $formateur->specialite }}
                </span>
                @endif

                {{-- Disponibilité --}}
                <div class="mb-3">
                    @if($formateur->disponibilite)
                        <span class="d-inline-flex align-items-center gap-1 px-3 py-1
                                     rounded-pill fw-semibold"
                              style="background:#d1fae5;color:#059669;font-size:0.75rem;">
                            <i class="bi bi-check-circle-fill"></i>Disponible
                        </span>
                    @else
                        <span class="d-inline-flex align-items-center gap-1 px-3 py-1
                                     rounded-pill fw-semibold"
                              style="background:#fee2e2;color:#dc2626;font-size:0.75rem;">
                            <i class="bi bi-x-circle-fill"></i>Non disponible
                        </span>
                    @endif
                </div>

                <hr style="border-color:#f1f5f9;">

                {{-- Infos de base --}}
                <div class="text-start d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-envelope-fill"
                           style="color:#059669;width:16px;"></i>
                        {{ $formateur->user->email }}
                    </div>
                    @if($formateur->adresse)
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-geo-alt-fill"
                           style="color:#059669;width:16px;"></i>
                        {{ $formateur->adresse }}
                    </div>
                    @endif
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-calendar-fill"
                           style="color:#059669;width:16px;"></i>
                        Membre depuis {{ $formateur->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:0.85rem;">
                    <i class="bi bi-bar-chart-fill me-2" style="color:#059669;"></i>
                    Statistiques
                </h6>
                <div class="row g-2">
                    <div class="col-6">
                        <div class="rounded-3 p-3 text-center"
                             style="background:#f0fdf4;border:1px solid #bbf7d0;">
                            <div class="fw-bold"
                                 style="font-size:1.5rem;color:#059669;line-height:1;">
                                {{ $formateur->formations->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.7rem;">
                                Formations
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="rounded-3 p-3 text-center"
                             style="background:#eff6ff;border:1px solid #bfdbfe;">
                            <div class="fw-bold"
                                 style="font-size:1.5rem;color:#2563eb;line-height:1;">
                                {{ $formateur->sessions->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.7rem;">
                                Sessions
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="rounded-3 p-3 text-center"
                             style="background:#fdf4ff;border:1px solid #e9d5ff;">
                            <div class="fw-bold"
                                 style="font-size:1.5rem;color:#7c3aed;line-height:1;">
                                {{ $formateur->apprenants()->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.7rem;">
                                Apprenants encadrés
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:0.85rem;">
                    <i class="bi bi-lightning-charge-fill me-2" style="color:#d97706;"></i>
                    Actions
                </h6>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('admin.formateurs.edit', $formateur) }}"
                       class="d-flex align-items-center gap-2 rounded-3 p-3 text-decoration-none"
                       style="background:#eff6ff;border:1px solid #bfdbfe;">
                        <i class="bi bi-pencil-fill"
                           style="color:#2563eb;font-size:0.85rem;"></i>
                        <span style="font-size:0.82rem;font-weight:600;color:#1e40af;">
                            Modifier le profil
                        </span>
                    </a>
                    <form method="POST"
                          action="{{ route('admin.formateurs.destroy', $formateur) }}"
                          onsubmit="return confirm('Supprimer ce formateur ?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="d-flex align-items-center gap-2 rounded-3 p-3
                                       w-100 border-0 text-start"
                                style="background:#fee2e2;cursor:pointer;">
                            <i class="bi bi-trash-fill"
                               style="color:#dc2626;font-size:0.85rem;"></i>
                            <span style="font-size:0.82rem;font-weight:600;color:#991b1b;">
                                Supprimer le formateur
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════
         Colonne droite
    ═══════════════════════════════ --}}
    <div class="col-lg-8">

        {{-- Expérience + Biographie --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4" style="color:#0f172a;">
                    <i class="bi bi-person-badge-fill me-2" style="color:#059669;"></i>
                    Informations professionnelles
                </h6>
                <div class="row g-3">

                    @if($formateur->experience)
                    <div class="col-12">
                        <div class="rounded-3 p-3"
                             style="background:#f8fafc;border:1px solid #f1f5f9;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-briefcase-fill"
                                   style="color:#059669;font-size:0.82rem;"></i>
                                <span style="font-size:0.68rem;font-weight:600;
                                             text-transform:uppercase;letter-spacing:0.8px;
                                             color:#94a3b8;">
                                    Expérience
                                </span>
                            </div>
                            <div style="font-size:0.88rem;color:#374151;line-height:1.7;">
                                {{ $formateur->experience }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($formateur->biographie)
                    <div class="col-12">
                        <div class="rounded-3 p-3"
                             style="background:#f8fafc;border:1px solid #f1f5f9;
                                    border-left:3px solid #059669;">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-file-person-fill"
                                   style="color:#059669;font-size:0.82rem;"></i>
                                <span style="font-size:0.68rem;font-weight:600;
                                             text-transform:uppercase;letter-spacing:0.8px;
                                             color:#94a3b8;">
                                    Biographie
                                </span>
                            </div>
                            <div style="font-size:0.88rem;color:#374151;line-height:1.8;">
                                {{ $formateur->biographie }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(!$formateur->experience && !$formateur->biographie)
                    <div class="col-12 text-center py-3">
                        <i class="bi bi-file-earmark-person d-block mb-2"
                           style="font-size:1.5rem;color:#cbd5e1;"></i>
                        <p class="text-muted small mb-0">
                            Aucune information professionnelle renseignée
                        </p>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Formations assignées --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="fw-bold mb-0" style="color:#0f172a;">
                        <i class="bi bi-book-fill me-2" style="color:#2563eb;"></i>
                        Formations assignées
                        <span class="ms-2 badge rounded-pill"
                              style="background:#eff6ff;color:#2563eb;font-size:0.72rem;">
                            {{ $formateur->formations->count() }}
                        </span>
                    </h6>
                    <a href="{{ route('admin.formations.index') }}"
                       class="btn btn-sm rounded-pill px-3"
                       style="background:#eff6ff;color:#2563eb;
                              border:none;font-size:0.75rem;font-weight:600;">
                        Toutes les formations
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if($formateur->formations->isNotEmpty())
                <div class="d-flex flex-column gap-2">
                    @foreach($formateur->formations as $formation)
                    <div class="d-flex align-items-center gap-3 rounded-3 p-3"
                         style="background:#f8fafc;border:1px solid #f1f5f9;">
                        <div class="d-flex align-items-center justify-content-center
                                    rounded-3 flex-shrink-0"
                             style="width:40px;height:40px;background:#eff6ff;">
                            <i class="bi bi-book-fill"
                               style="color:#2563eb;font-size:1rem;"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-semibold text-truncate"
                                 style="font-size:0.85rem;color:#0f172a;">
                                {{ $formation->titre }}
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span style="font-size:0.72rem;color:#64748b;">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $formation->duree_totale ?? '—' }}h
                                </span>
                                <span style="font-size:0.72rem;color:#64748b;">
                                    <i class="bi bi-signal me-1"></i>
                                    {{ ucfirst($formation->niveau) }}
                                </span>
                            </div>
                        </div>
                        <span class="fw-bold flex-shrink-0"
                              style="font-size:0.82rem;color:#059669;">
                            {{ $formation->tarif
                                ? number_format($formation->tarif,0,',',' ').' TND'
                                : 'Gratuit' }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-book d-block mb-2"
                       style="font-size:1.5rem;color:#cbd5e1;"></i>
                    <p class="text-muted small mb-0">
                        Aucune formation assignée
                    </p>
                </div>
                @endif
            </div>
        </div>

        {{-- Sessions --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="fw-bold mb-0" style="color:#0f172a;">
                        <i class="bi bi-calendar3 me-2" style="color:#d97706;"></i>
                        Sessions animées
                        <span class="ms-2 badge rounded-pill"
                              style="background:#fefce8;color:#d97706;font-size:0.72rem;">
                            {{ $formateur->sessions->count() }}
                        </span>
                    </h6>
                </div>

                @if($formateur->sessions->isNotEmpty())
                <div class="d-flex flex-column gap-2">
                    @foreach($formateur->sessions->take(5) as $session)
                    @php
                        $statuts = [
                            'ouverte'  => ['#d1fae5','#059669'],
                            'fermee'   => ['#fee2e2','#dc2626'],
                            'annulee'  => ['#f1f5f9','#64748b'],
                            'terminee' => ['#eff6ff','#2563eb'],
                        ];
                        $sc = $statuts[$session->statut] ?? $statuts['fermee'];
                    @endphp
                    <div class="d-flex align-items-center gap-3 rounded-3 p-3"
                         style="background:#f8fafc;border:1px solid #f1f5f9;">
                        <div class="d-flex align-items-center justify-content-center
                                    rounded-3 flex-shrink-0"
                             style="width:40px;height:40px;background:#fefce8;">
                            <i class="bi bi-calendar3"
                               style="color:#d97706;font-size:1rem;"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-semibold text-truncate"
                                 style="font-size:0.85rem;color:#0f172a;">
                                {{ $session->formation->titre }}
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span style="font-size:0.72rem;color:#64748b;">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    {{ $session->date_debut->format('d/m/Y') }}
                                </span>
                                <span style="font-size:0.72rem;color:#64748b;">
                                    <i class="bi bi-people me-1"></i>
                                    {{ $session->inscriptions()->where('statut','validee')->count() }}
                                    inscrit(s)
                                </span>
                            </div>
                        </div>
                        <span class="rounded-pill px-2 py-1 fw-semibold flex-shrink-0"
                              style="background:{{ $sc[0] }};color:{{ $sc[1] }};
                                     font-size:0.72rem;">
                            {{ ucfirst($session->statut) }}
                        </span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-calendar-x d-block mb-2"
                       style="font-size:1.5rem;color:#cbd5e1;"></i>
                    <p class="text-muted small mb-0">Aucune session</p>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection