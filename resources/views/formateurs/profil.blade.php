@extends('layouts.app')
@section('title', 'Mon profil formateur')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mon profil</li>
@endsection

@section('content')
<div class="row g-4">

    {{-- Colonne gauche : carte profil --}}
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">
                {{-- Avatar initiales --}}
                <div class="mx-auto mb-3 rounded-circle bg-primary d-flex align-items-center justify-content-center"
                     style="width:80px;height:80px;font-size:2rem;color:#fff;font-weight:700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                <span class="badge bg-success-subtle text-success rounded-pill px-3 mb-3">Formateur</span>

                <ul class="list-unstyled text-start small text-muted mt-3">
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2"></i>{{ auth()->user()->email }}
                    </li>
                    @if($formateur->specialite)
                    <li class="mb-2">
                        <i class="bi bi-award me-2"></i>{{ $formateur->specialite }}
                    </li>
                    @endif
                    @if($formateur->adresse)
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>{{ $formateur->adresse }}
                    </li>
                    @endif
                    <li class="mb-2">
                        <i class="bi bi-circle-fill me-2 {{ $formateur->disponibilite ? 'text-success' : 'text-danger' }}"
                           style="font-size:.5rem;vertical-align:middle"></i>
                        {{ $formateur->disponibilite ? 'Disponible' : 'Non disponible' }}
                    </li>
                </ul>

                {{-- Stats --}}
                <hr>
                <div class="row text-center g-0">
                    <div class="col-6 border-end">
                        <div class="fw-bold fs-5">{{ $formateur->formations->count() }}</div>
                        <div class="text-muted small">Formations</div>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold fs-5">{{ $formateur->sessions->count() }}</div>
                        <div class="text-muted small">Sessions</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Colonne droite : formulaire --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><span class="fw-semibold">Modifier mon profil</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('formateur.profil.update') }}">
                    @csrf @method('PUT')

                    {{-- Infos compte (lecture seule) --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Nom complet</label>
                            <input type="text" class="form-control bg-light"
                                   value="{{ auth()->user()->name }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Email</label>
                            <input type="text" class="form-control bg-light"
                                   value="{{ auth()->user()->email }}" disabled>
                        </div>
                    </div>
                    <p class="text-muted small mb-3">
                        <i class="bi bi-lock me-1"></i>
                        Pour modifier votre email ou mot de passe, contactez l'administrateur.
                    </p>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Spécialité</label>
                            <input type="text" name="specialite"
                                   class="form-control @error('specialite') is-invalid @enderror"
                                   value="{{ old('specialite', $formateur->specialite) }}"
                                   placeholder="Ex: Développement Web, Data Science...">
                            @error('specialite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Expérience</label>
                            <input type="text" name="experience"
                                   class="form-control @error('experience') is-invalid @enderror"
                                   value="{{ old('experience', $formateur->experience) }}"
                                   placeholder="Ex: 5 ans en développement logiciel">
                            @error('experience')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adresse</label>
                        <input type="text" name="adresse"
                               class="form-control @error('adresse') is-invalid @enderror"
                               value="{{ old('adresse', $formateur->adresse) }}"
                               placeholder="Votre ville ou adresse">
                        @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Biographie</label>
                        <textarea name="biographie" rows="4"
                                  class="form-control @error('biographie') is-invalid @enderror"
                                  placeholder="Décrivez votre parcours, vos compétences...">{{ old('biographie', $formateur->biographie) }}</textarea>
                        @error('biographie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="disponibilite"
                                   id="disponibilite" value="1"
                                   {{ old('disponibilite', $formateur->disponibilite) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="disponibilite">
                                Je suis disponible pour animer des sessions
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i>Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>

        {{-- Mes formations --}}
        @if($formateur->formations->isNotEmpty())
        <div class="card mt-3">
            <div class="card-header"><span class="fw-semibold">Mes formations</span></div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($formateur->formations as $formation)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-semibold small">{{ $formation->titre }}</span>
                        @php $niv = ['debutant'=>'success','intermediaire'=>'warning','avance'=>'danger']; @endphp
                        <span class="badge bg-{{ $niv[$formation->niveau] }}-subtle text-{{ $niv[$formation->niveau] }}">
                            {{ ucfirst($formation->niveau) }}
                        </span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection