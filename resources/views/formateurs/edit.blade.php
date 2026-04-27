@extends('layouts.app')
@section('title', 'Modifier formateur')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.formateurs.index') }}" class="text-decoration-none">
            Formateurs
        </a>
    </li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">Modifier le formateur</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Modifiez les informations de
            <span class="fw-semibold" style="color:#059669;">
                {{ $formateur->user->name }}
            </span>
        </p>
    </div>
    <a href="{{ route('admin.formateurs.show', $formateur) }}"
       class="btn btn-sm fw-semibold rounded-3"
       style="background:#f8fafc;color:#64748b;border:1px solid #e2e8f0;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row g-4">

    {{-- Colonne gauche — Aperçu --}}
    <div class="col-lg-4">

        {{-- Carte profil --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4 text-center">

                <div class="rounded-circle d-flex align-items-center justify-content-center
                            fw-bold text-white mx-auto mb-3"
                     style="width:85px;height:85px;font-size:1.8rem;
                            background:linear-gradient(135deg,#059669,#047857);
                            border:4px solid #f0fdf4;">
                    {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                </div>

                <h5 class="fw-bold mb-1" style="color:#0f172a;">
                    {{ $formateur->user->name }}
                </h5>
                <p class="text-muted mb-3" style="font-size:0.82rem;">
                    {{ $formateur->user->email }}
                </p>

                {{-- Disponibilité --}}
                @if($formateur->disponibilite)
                    <span class="d-inline-flex align-items-center gap-1 px-3 py-2
                                 rounded-pill fw-semibold mb-3"
                          style="background:#d1fae5;color:#059669;font-size:0.78rem;">
                        <i class="bi bi-check-circle-fill"></i>Disponible
                    </span>
                @else
                    <span class="d-inline-flex align-items-center gap-1 px-3 py-2
                                 rounded-pill fw-semibold mb-3"
                          style="background:#fee2e2;color:#dc2626;font-size:0.78rem;">
                        <i class="bi bi-x-circle-fill"></i>Non disponible
                    </span>
                @endif

                <hr style="border-color:#f1f5f9;">

                {{-- Stats --}}
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="rounded-3 p-2" style="background:#f0fdf4;">
                            <div class="fw-bold"
                                 style="font-size:1.3rem;color:#059669;line-height:1;">
                                {{ $formateur->formations->count() }}
                            </div>
                            <div class="text-muted" style="font-size:0.65rem;">Formations</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="rounded-3 p-2" style="background:#eff6ff;">
                            <div class="fw-bold"
                                 style="font-size:1.3rem;color:#2563eb;line-height:1;">
                                {{ $formateur->sessions->count() }}
                            </div>
                            <div class="text-muted" style="font-size:0.65rem;">Sessions</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info compte --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:0.85rem;">
                    <i class="bi bi-lock-fill me-2" style="color:#94a3b8;"></i>
                    Compte utilisateur
                </h6>
                <div class="rounded-3 p-3"
                     style="background:#f8fafc;border:1px solid #f1f5f9;">
                    <div class="fw-semibold mb-1"
                         style="font-size:0.85rem;color:#0f172a;">
                        {{ $formateur->user->name }}
                    </div>
                    <div class="text-muted" style="font-size:0.78rem;">
                        {{ $formateur->user->email }}
                    </div>
                </div>
                <p class="text-muted mt-2 mb-0" style="font-size:0.75rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    Pour modifier le nom ou l'email →
                    <a href="{{ route('admin.users.edit', $formateur->user) }}"
                       style="color:#2563eb;">
                        Modifier l'utilisateur
                    </a>
                </p>
            </div>
        </div>
    </div>

    {{-- Colonne droite — Formulaire --}}
    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-0 rounded-4">
                <h6 class="fw-bold mb-1" style="color:#0f172a;">
                    <i class="bi bi-pencil-square me-2" style="color:#059669;"></i>
                    Modifier les informations
                </h6>
                <p class="text-muted mb-3" style="font-size:0.75rem;">
                    Tous les champs sont optionnels
                </p>
            </div>

            <div class="card-body px-4 pb-4 pt-2">
                <form method="POST"
                      action="{{ route('admin.formateurs.update', $formateur) }}">
                    @csrf @method('PUT')

                    {{-- Section : Informations professionnelles --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:28px;height:28px;background:#f0fdf4;">
                                <i class="bi bi-person-badge-fill"
                                   style="color:#059669;font-size:0.82rem;"></i>
                            </div>
                            <span style="font-size:0.72rem;font-weight:700;
                                         text-transform:uppercase;letter-spacing:1px;
                                         color:#64748b;">
                                Informations professionnelles
                            </span>
                        </div>

                        <div class="row g-3">

                            {{-- Spécialité --}}
                            <div class="col-md-6">
                                <label class="form-label">Spécialité</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-color:#e2e8f0;">
                                        <i class="bi bi-code-slash"
                                           style="color:#059669;font-size:0.85rem;"></i>
                                    </span>
                                    <input type="text" name="specialite"
                                           class="form-control border-start-0
                                                  @error('specialite') is-invalid @enderror"
                                           style="border-color:#e2e8f0;"
                                           value="{{ old('specialite', $formateur->specialite) }}"
                                           placeholder="Développement Web, Réseaux...">
                                    @error('specialite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Adresse --}}
                            <div class="col-md-6">
                                <label class="form-label">Adresse</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-color:#e2e8f0;">
                                        <i class="bi bi-geo-alt"
                                           style="color:#059669;font-size:0.85rem;"></i>
                                    </span>
                                    <input type="text" name="adresse"
                                           class="form-control border-start-0
                                                  @error('adresse') is-invalid @enderror"
                                           style="border-color:#e2e8f0;"
                                           value="{{ old('adresse', $formateur->adresse) }}"
                                           placeholder="Ville ou adresse complète">
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Expérience --}}
                            <div class="col-12">
                                <label class="form-label">Expérience</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-color:#e2e8f0;">
                                        <i class="bi bi-briefcase"
                                           style="color:#059669;font-size:0.85rem;"></i>
                                    </span>
                                    <input type="text" name="experience"
                                           class="form-control border-start-0
                                                  @error('experience') is-invalid @enderror"
                                           style="border-color:#e2e8f0;"
                                           value="{{ old('experience', $formateur->experience) }}"
                                           placeholder="Ex: 5 ans en développement web...">
                                    @error('experience')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>

                    <hr style="border-color:#f1f5f9;">

                    {{-- Section : Biographie --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:28px;height:28px;background:#eff6ff;">
                                <i class="bi bi-file-person-fill"
                                   style="color:#2563eb;font-size:0.82rem;"></i>
                            </div>
                            <span style="font-size:0.72rem;font-weight:700;
                                         text-transform:uppercase;letter-spacing:1px;
                                         color:#64748b;">
                                Biographie
                            </span>
                        </div>

                        <textarea name="biographie" rows="5"
                                  class="form-control @error('biographie') is-invalid @enderror"
                                  style="border-color:#e2e8f0;resize:none;"
                                  placeholder="Décrivez le parcours et les compétences du formateur...">{{ old('biographie', $formateur->biographie) }}</textarea>
                        @error('biographie')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr style="border-color:#f1f5f9;">

                    {{-- Section : Disponibilité --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:28px;height:28px;background:#fdf4ff;">
                                <i class="bi bi-toggle-on"
                                   style="color:#7c3aed;font-size:0.82rem;"></i>
                            </div>
                            <span style="font-size:0.72rem;font-weight:700;
                                         text-transform:uppercase;letter-spacing:1px;
                                         color:#64748b;">
                                Disponibilité
                            </span>
                        </div>

                        <div class="d-flex gap-3">
                            <label class="d-flex align-items-center gap-3 rounded-3 p-3
                                          flex-fill cursor-pointer"
                                   style="background:#f0fdf4;border:2px solid
                                          {{ old('disponibilite', $formateur->disponibilite) ? '#059669' : '#e2e8f0' }};
                                          cursor:pointer;">
                                <input type="radio" name="disponibilite" value="1"
                                       class="form-check-input mt-0"
                                       {{ old('disponibilite', $formateur->disponibilite) ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-semibold" style="font-size:0.85rem;color:#059669;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Disponible
                                    </div>
                                    <div class="text-muted" style="font-size:0.72rem;">
                                        Peut être assigné à des sessions
                                    </div>
                                </div>
                            </label>

                            <label class="d-flex align-items-center gap-3 rounded-3 p-3
                                          flex-fill"
                                   style="background:#fff5f5;border:2px solid
                                          {{ !old('disponibilite', $formateur->disponibilite) ? '#dc2626' : '#e2e8f0' }};
                                          cursor:pointer;">
                                <input type="radio" name="disponibilite" value="0"
                                       class="form-check-input mt-0"
                                       {{ !old('disponibilite', $formateur->disponibilite) ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-semibold" style="font-size:0.85rem;color:#dc2626;">
                                        <i class="bi bi-x-circle-fill me-1"></i>Non disponible
                                    </div>
                                    <div class="text-muted" style="font-size:0.72rem;">
                                        Temporairement indisponible
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="d-flex gap-2 pt-2"
                         style="border-top:1px solid #f1f5f9;">
                        <button type="submit"
                                class="btn btn-primary fw-semibold px-4 rounded-3"
                                style="background:linear-gradient(135deg,#059669,#047857);
                                       border:none;">
                            <i class="bi bi-check2 me-2"></i>
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('admin.formateurs.show', $formateur) }}"
                           class="btn fw-semibold px-4 rounded-3"
                           style="background:#f8fafc;color:#64748b;
                                  border:1px solid #e2e8f0;">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

@endsection