@extends('layouts.app')
@section('title', 'Modifier la formation')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.formations.index') }}">Formations</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Modifier : {{ $formation->titre }}</span>
        <a href="{{ route('admin.formations.show', $formation) }}" class="btn btn-sm btn-light">
            <i class="bi bi-eye me-1"></i>Voir
        </a>
    </div>
    <div class="card-body">
        <form method="POST"
              action="{{ route('admin.formations.update', $formation) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                <input type="text" name="titre"
                       class="form-control @error('titre') is-invalid @enderror"
                       value="{{ old('titre', $formation->titre) }}">
                @error('titre')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $formation->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Niveau <span class="text-danger">*</span></label>
                    <select name="niveau" class="form-select @error('niveau') is-invalid @enderror">
                        @foreach(['debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé'] as $val => $label)
                            <option value="{{ $val }}" {{ old('niveau', $formation->niveau) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('niveau')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Durée (heures)</label>
                    <input type="number" name="duree_totale" min="1"
                           class="form-control @error('duree_totale') is-invalid @enderror"
                           value="{{ old('duree_totale', $formation->duree_totale) }}">
                    @error('duree_totale')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Tarif (TND)</label>
                    <input type="number" name="tarif" min="0" step="0.01"
                           class="form-control @error('tarif') is-invalid @enderror"
                           value="{{ old('tarif', $formation->tarif) }}"
                           placeholder="0 = Gratuit">
                    @error('tarif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Prérequis</label>
                <textarea name="prerequis" rows="2" class="form-control"
                          placeholder="Aucun prérequis...">{{ old('prerequis', $formation->prerequis) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Image de couverture</label>
                @if($formation->image_couverture)
                    <div class="mb-2 d-flex align-items-center gap-3">
                        <img src="{{ Storage::url($formation->image_couverture) }}"
                             class="rounded" style="height:80px;object-fit:cover;width:120px">
                        <span class="text-muted small">Image actuelle — remplacez si nécessaire</span>
                    </div>
                @endif
                <input type="file" name="image_couverture" accept="image/*"
                       class="form-control @error('image_couverture') is-invalid @enderror">
                @error('image_couverture')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Formateurs assignés</label>
                <div class="row g-2">
                    @foreach($formateurs as $f)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="formateurs[]" value="{{ $f->id }}"
                                   id="f{{ $f->id }}"
                                   {{ in_array($f->id, $formateursAssignes) ? 'checked' : '' }}>
                            <label class="form-check-label" for="f{{ $f->id }}">
                                {{ $f->user->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2 me-1"></i>Enregistrer les modifications
                </button>
                <a href="{{ route('admin.formations.index') }}" class="btn btn-light">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
