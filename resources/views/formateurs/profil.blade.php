@extends('layouts.app')
@section('title', 'Mon profil formateur')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mon profil</li>
@endsection

@section('content')

<div class="row g-4">

    {{-- Colonne gauche --}}
    <div class="col-lg-4">

        {{-- Carte profil --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4 text-center">

                <div class="rounded-circle d-flex align-items-center justify-content-center
                            fw-bold text-white mx-auto mb-3"
                     style="width:90px;height:90px;font-size:2rem;
                            background:linear-gradient(135deg,#059669,#047857);
                            border:4px solid #f0fdf4;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <h5 class="fw-bold mb-1" style="color:#0f172a;">
                    {{ auth()->user()->name }}
                </h5>
                <p class="text-muted mb-2" style="font-size:0.82rem;">
                    {{ auth()->user()->email }}
                </p>

                @if($formateur->specialite)
                <span class="d-inline-flex align-items-center gap-1 px-3 py-2
                             rounded-pill fw-semibold mb-2"
                      style="background:#f0fdf4;color:#059669;font-size:0.78rem;
                             border:1px solid #bbf7d0;">
                    <i class="bi bi-code-slash"></i>{{ $formateur->specialite }}
                </span>
                @endif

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

                <div class="text-start d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-envelope-fill" style="color:#059669;width:16px;"></i>
                        {{ auth()->user()->email }}
                    </div>
                    @if($formateur->adresse)
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-geo-alt-fill" style="color:#059669;width:16px;"></i>
                        {{ $formateur->adresse }}
                    </div>
                    @endif
                    @if($formateur->experience)
                    <div class="d-flex align-items-center gap-2"
                         style="font-size:0.82rem;color:#475569;">
                        <i class="bi bi-briefcase-fill" style="color:#059669;width:16px;"></i>
                        {{ $formateur->experience }}
                    </div>
                    @endif
                </div>

                <hr style="border-color:#f1f5f9;">

                {{-- Stats --}}
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="rounded-3 p-3" style="background:#f0fdf4;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#059669;line-height:1;">
                                {{ $formateur->formations->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.7rem;">Formations</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="rounded-3 p-3" style="background:#eff6ff;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#2563eb;line-height:1;">
                                {{ $formateur->sessions->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.7rem;">Sessions</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mes formations --}}
        @if($formateur->formations->isNotEmpty())
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;font-size:0.85rem;">
                    <i class="bi bi-book-fill me-2" style="color:#059669;"></i>
                    Mes formations
                </h6>
                <div class="d-flex flex-column gap-2">
                    @php
                        $niveaux = [
                            'debutant'      => ['#d1fae5','#059669'],
                            'intermediaire' => ['#fef3c7','#d97706'],
                            'avance'        => ['#fee2e2','#dc2626'],
                        ];
                    @endphp
                    @foreach($formateur->formations as $formation)
                    <div class="d-flex align-items-center justify-content-between
                                rounded-3 p-3"
                         style="background:#f8fafc;border:1px solid #f1f5f9;">
                        <span class="fw-semibold text-truncate me-2"
                              style="font-size:0.82rem;color:#0f172a;">
                            {{ $formation->titre }}
                        </span>
                        @php $n = $niveaux[$formation->niveau] ?? $niveaux['debutant']; @endphp
                        <span class="rounded-pill px-2 py-1 fw-semibold flex-shrink-0"
                              style="background:{{ $n[0] }};color:{{ $n[1] }};font-size:0.68rem;">
                            {{ ucfirst($formation->niveau) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- Colonne droite --}}
    <div class="col-lg-8">
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-0 rounded-4">
                <h6 class="fw-bold mb-1" style="color:#0f172a;">
                    <i class="bi bi-pencil-square me-2" style="color:#059669;"></i>
                    Modifier mon profil
                </h6>
                <p class="text-muted mb-3" style="font-size:0.75rem;">
                    Mettez à jour vos informations professionnelles
                </p>
            </div>

            <div class="card-body px-4 pb-4 pt-2">

                @if(session('success'))
                <div class="d-flex align-items-center gap-2 rounded-3 py-2 px-3 mb-3"
                     style="background:#d1fae5;color:#059669;font-size:0.82rem;">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('formateur.profil.update') }}">
                    @csrf @method('PUT')

                    {{-- Compte lecture seule --}}
                    <div class="rounded-3 p-3 mb-4"
                         style="background:#f8fafc;border:1px solid #f1f5f9;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-lock-fill"
                               style="color:#94a3b8;font-size:0.75rem;"></i>
                            <span style="font-size:0.72rem;color:#94a3b8;font-weight:600;
                                         text-transform:uppercase;letter-spacing:0.8px;">
                                Informations du compte
                            </span>
                        </div>
                        <div class="fw-semibold" style="font-size:0.85rem;color:#0f172a;">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="text-muted" style="font-size:0.78rem;">
                            {{ auth()->user()->email }}
                        </div>
                    </div>

                    {{-- Section pro --}}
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
                                           placeholder="Développement Web, Data Science...">
                                    @error('specialite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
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
                                           placeholder="5 ans en développement logiciel...">
                                    @error('experience')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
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
                                           placeholder="Votre ville ou adresse">
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color:#f1f5f9;">

                    {{-- Biographie --}}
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
                        <textarea name="biographie" rows="4"
                                  class="form-control @error('biographie') is-invalid @enderror"
                                  style="border-color:#e2e8f0;resize:none;"
                                  placeholder="Décrivez votre parcours et vos compétences...">{{ old('biographie', $formateur->biographie) }}</textarea>
                        @error('biographie')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr style="border-color:#f1f5f9;">

                    {{-- Disponibilité --}}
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

                        <label class="d-flex align-items-center gap-3 rounded-3 p-3"
                               style="background:#f8fafc;border:1px solid #e2e8f0;cursor:pointer;">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox"
                                       name="disponibilite" id="disponibilite" value="1"
                                       {{ old('disponibilite', $formateur->disponibilite) ? 'checked' : '' }}
                                       style="width:2.5em;height:1.3em;">
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:0.85rem;color:#0f172a;">
                                    Je suis disponible pour animer des sessions
                                </div>
                                <div class="text-muted" style="font-size:0.72rem;margin-top:2px;">
                                    Activez cette option pour apparaître comme disponible
                                </div>
                            </div>
                        </label>
                    </div>

                    {{-- Bouton --}}
                    <div class="pt-2" style="border-top:1px solid #f1f5f9;">
                        <button type="submit"
                                class="btn fw-semibold px-4 py-2 text-white rounded-3"
                                style="background:linear-gradient(135deg,#059669,#047857);
                                       border:none;">
                            <i class="bi bi-check2 me-2"></i>
                            Enregistrer les modifications
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection