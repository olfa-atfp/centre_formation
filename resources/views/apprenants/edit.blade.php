@extends('layouts.app')
@section('title', 'Modifier apprenant')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.apprenants.index') }}" class="text-decoration-none">
            Apprenants
        </a>
    </li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">Modifier l'apprenant</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Modifiez les informations de
            <span class="fw-semibold" style="color:#2563eb;">
                {{ $apprenant->user->name }}
            </span>
        </p>
    </div>
    <a href="{{ route('admin.apprenants.index') }}"
       class="btn btn-sm fw-semibold rounded-3"
       style="background:#f8fafc;color:#64748b;border:1px solid #e2e8f0;">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

<div class="row g-4">

    {{-- Colonne gauche — Aperçu profil --}}
    <div class="col-lg-4">
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4 text-center">

                {{-- Avatar --}}
                @if($apprenant->photo_profil)
                    <img src="{{ Storage::url($apprenant->photo_profil) }}"
                         class="rounded-circle mb-3"
                         style="width:85px;height:85px;object-fit:cover;
                                border:4px solid #eff6ff;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center
                                fw-bold text-white mx-auto mb-3"
                         style="width:85px;height:85px;font-size:1.8rem;
                                background:linear-gradient(135deg,#2563eb,#7c3aed);
                                border:4px solid #eff6ff;">
                        {{ strtoupper(substr($apprenant->user->name, 0, 1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-1" style="color:#0f172a;">
                    {{ $apprenant->user->name }}
                </h5>
                <p class="text-muted mb-3" style="font-size:0.82rem;">
                    {{ $apprenant->user->email }}
                </p>

                {{-- Statut actuel --}}
                @php
                    $sc = [
                        'actif'    => ['#d1fae5','#059669','bi-check-circle-fill'],
                        'inactif'  => ['#f1f5f9','#64748b','bi-dash-circle'],
                        'suspendu' => ['#fee2e2','#dc2626','bi-x-circle-fill'],
                    ];
                    $s = $sc[$apprenant->statut];
                @endphp
                <span class="d-inline-flex align-items-center gap-1 px-3 py-2
                             rounded-pill fw-semibold"
                      style="background:{{ $s[0] }};color:{{ $s[1] }};font-size:0.78rem;">
                    <i class="bi {{ $s[2] }}"></i>
                    Compte {{ $apprenant->statut }}
                </span>

                <hr class="my-3" style="border-color:#f1f5f9;">

                {{-- Stats --}}
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="rounded-3 p-2"
                             style="background:#eff6ff;">
                            <div class="fw-bold"
                                 style="font-size:1.2rem;color:#2563eb;line-height:1;">
                                {{ $apprenant->inscriptions()->count() }}
                            </div>
                            <div class="text-muted" style="font-size:0.65rem;">Total</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-2"
                             style="background:#d1fae5;">
                            <div class="fw-bold"
                                 style="font-size:1.2rem;color:#059669;line-height:1;">
                                {{ $apprenant->inscriptions()->where('statut','validee')->count() }}
                            </div>
                            <div class="text-muted" style="font-size:0.65rem;">Validées</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="rounded-3 p-2"
                             style="background:#fef3c7;">
                            <div class="fw-bold"
                                 style="font-size:1.2rem;color:#d97706;line-height:1;">
                                {{ $apprenant->inscriptions()->where('statut','en_attente')->count() }}
                            </div>
                            <div class="text-muted" style="font-size:0.65rem;">Attente</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info lecture seule --}}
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
                        {{ $apprenant->user->name }}
                    </div>
                    <div class="text-muted" style="font-size:0.78rem;">
                        {{ $apprenant->user->email }}
                    </div>
                </div>
                <p class="text-muted mt-2 mb-0" style="font-size:0.75rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    Pour modifier le nom ou l'email, rendez-vous dans
                    <a href="{{ route('admin.users.edit', $apprenant->user) }}"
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
                    <i class="bi bi-pencil-square me-2" style="color:#2563eb;"></i>
                    Modifier les informations
                </h6>
                <p class="text-muted mb-3" style="font-size:0.75rem;">
                    Tous les champs sont optionnels sauf le statut
                </p>
            </div>

            <div class="card-body px-4 pb-4 pt-2">
                <form method="POST"
                      action="{{ route('admin.apprenants.update', $apprenant) }}"
                      enctype="multipart/form-data">
                    @csrf @method('PUT')

                    {{-- Section : Informations personnelles --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:28px;height:28px;background:#eff6ff;">
                                <i class="bi bi-person-fill"
                                   style="color:#2563eb;font-size:0.82rem;"></i>
                            </div>
                            <span style="font-size:0.72rem;font-weight:700;
                                         text-transform:uppercase;letter-spacing:1px;
                                         color:#64748b;">
                                Informations personnelles
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-color:#e2e8f0;">
                                        <i class="bi bi-telephone"
                                           style="color:#2563eb;font-size:0.85rem;"></i>
                                    </span>
                                    <input type="text" name="telephone"
                                           class="form-control border-start-0
                                                  @error('telephone') is-invalid @enderror"
                                           style="border-color:#e2e8f0;"
                                           value="{{ old('telephone', $apprenant->telephone) }}"
                                           placeholder="+216 XX XXX XXX">
                                    @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Date de naissance</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"
                                          style="border-color:#e2e8f0;">
                                        <i class="bi bi-calendar2"
                                           style="color:#2563eb;font-size:0.85rem;"></i>
                                    </span>
                                    <input type="date" name="date_naissance"
                                           class="form-control border-start-0
                                                  @error('date_naissance') is-invalid @enderror"
                                           style="border-color:#e2e8f0;"
                                           value="{{ old('date_naissance', $apprenant->date_naissance?->format('Y-m-d')) }}">
                                    @error('date_naissance')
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
                                           style="color:#2563eb;font-size:0.85rem;"></i>
                                    </span>
                                    <input type="text" name="adresse"
                                           class="form-control border-start-0
                                                  @error('adresse') is-invalid @enderror"
                                           style="border-color:#e2e8f0;"
                                           value="{{ old('adresse', $apprenant->adresse) }}"
                                           placeholder="Ville ou adresse complète">
                                    @error('adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color:#f1f5f9;">

                    {{-- Section : Formation --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:28px;height:28px;background:#f0fdf4;">
                                <i class="bi bi-mortarboard-fill"
                                   style="color:#059669;font-size:0.82rem;"></i>
                            </div>
                            <span style="font-size:0.72rem;font-weight:700;
                                         text-transform:uppercase;letter-spacing:1px;
                                         color:#64748b;">
                                Formation académique
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Niveau d'études</label>
                                <input type="text" name="niveau_etudes"
                                       class="form-control
                                              @error('niveau_etudes') is-invalid @enderror"
                                       style="border-color:#e2e8f0;"
                                       value="{{ old('niveau_etudes', $apprenant->niveau_etudes) }}"
                                       placeholder="Bac+2, Licence, Master...">
                                @error('niveau_etudes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Diplôme obtenu</label>
                                <input type="text" name="diplome"
                                       class="form-control
                                              @error('diplome') is-invalid @enderror"
                                       style="border-color:#e2e8f0;"
                                       value="{{ old('diplome', $apprenant->diplome) }}"
                                       placeholder="Licence Informatique, BTS...">
                                @error('diplome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Spécialité</label>
                                <input type="text" name="specialite"
                                       class="form-control
                                              @error('specialite') is-invalid @enderror"
                                       style="border-color:#e2e8f0;"
                                       value="{{ old('specialite', $apprenant->specialite) }}"
                                       placeholder="Développement Web, Réseaux...">
                                @error('specialite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr style="border-color:#f1f5f9;">

                    {{-- Section : Statut + Photo --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-2 flex-shrink-0"
                                 style="width:28px;height:28px;background:#fdf4ff;">
                                <i class="bi bi-shield-check"
                                   style="color:#7c3aed;font-size:0.82rem;"></i>
                            </div>
                            <span style="font-size:0.72rem;font-weight:700;
                                         text-transform:uppercase;letter-spacing:1px;
                                         color:#64748b;">
                                Statut du compte
                            </span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Statut <span class="text-danger">*</span>
                                </label>
                                <select name="statut"
                                        class="form-select
                                               @error('statut') is-invalid @enderror"
                                        style="border-color:#e2e8f0;">
                                    @foreach(['actif','inactif','suspendu'] as $st)
                                    <option value="{{ $st }}"
                                            {{ old('statut', $apprenant->statut) == $st ? 'selected' : '' }}>
                                        {{ ucfirst($st) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Photo de profil</label>

                                @if($apprenant->photo_profil)
                                <div class="d-flex align-items-center gap-2 mb-2
                                            rounded-3 p-2"
                                     style="background:#f8fafc;border:1px solid #f1f5f9;">
                                    <img src="{{ Storage::url($apprenant->photo_profil) }}"
                                         class="rounded-circle flex-shrink-0"
                                         style="width:36px;height:36px;object-fit:cover;
                                                border:2px solid #bfdbfe;">
                                    <span class="text-muted" style="font-size:0.75rem;">
                                        Photo actuelle
                                    </span>
                                </div>
                                @endif

                                <input type="file" name="photo_profil" accept="image/*"
                                       class="form-control
                                              @error('photo_profil') is-invalid @enderror"
                                       style="border-color:#e2e8f0;"
                                       id="photo-input">
                                <div class="form-text">JPG, PNG ou WEBP — max 2 Mo</div>
                                @error('photo_profil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <img id="photo-preview" src="#" alt="Aperçu"
                                     class="mt-2 rounded-circle border d-none"
                                     style="width:48px;height:48px;object-fit:cover;
                                            border-color:#bfdbfe !important;">
                            </div>
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="d-flex gap-2 pt-2"
                         style="border-top:1px solid #f1f5f9;">
                        <button type="submit"
                                class="btn btn-primary fw-semibold px-4 rounded-3">
                            <i class="bi bi-check2 me-2"></i>
                            Enregistrer les modifications
                        </button>
                        <a href="{{ route('admin.apprenants.show', $apprenant) }}"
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

@push('scripts')
<script>
    document.getElementById('photo-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('photo-preview');
        const reader = new FileReader();
        reader.onload = ev => {
            preview.src = ev.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush