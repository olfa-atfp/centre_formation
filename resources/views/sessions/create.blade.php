@extends('layouts.app')
@section('title', 'Nouvelle session')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sessions.index') }}">Sessions</a></li>
    <li class="breadcrumb-item active">Créer</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header">
        <span class="fw-semibold">Nouvelle session de formation</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sessions.store') }}">
            @csrf

            {{-- Formation --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Formation <span class="text-danger">*</span></label>
                <select name="formation_id" class="form-select @error('formation_id') is-invalid @enderror">
                    <option value="">-- Choisir une formation --</option>
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}" {{ old('formation_id') == $formation->id ? 'selected' : '' }}>
                            {{ $formation->titre }}
                        </option>
                    @endforeach
                </select>
                @error('formation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Dates --}}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Date de début <span class="text-danger">*</span></label>
                    <input type="date" name="date_debut"
                           class="form-control @error('date_debut') is-invalid @enderror"
                           value="{{ old('date_debut') }}"
                           min="{{ now()->format('Y-m-d') }}">
                    @error('date_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Date de fin <span class="text-danger">*</span></label>
                    <input type="date" name="date_fin"
                           class="form-control @error('date_fin') is-invalid @enderror"
                           value="{{ old('date_fin') }}">
                    @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Lieu & Horaire --}}
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-semibold">Lieu</label>
                    <input type="text" name="lieu"
                           class="form-control @error('lieu') is-invalid @enderror"
                           value="{{ old('lieu') }}"
                           placeholder="Ex: Salle A, Centre de formation Tunis">
                    @error('lieu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Horaire</label>
                    <input type="text" name="horaire"
                           class="form-control @error('horaire') is-invalid @enderror"
                           value="{{ old('horaire') }}"
                           placeholder="Ex: 09h00 - 17h00">
                    @error('horaire')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Capacité & Statut --}}
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Capacité max <span class="text-danger">*</span></label>
                    <input type="number" name="capacite_max" min="1" max="500"
                           class="form-control @error('capacite_max') is-invalid @enderror"
                           value="{{ old('capacite_max', 20) }}">
                    @error('capacite_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                    <select name="statut" class="form-select @error('statut') is-invalid @enderror">
                        @foreach(['planifiee' => 'Planifiée', 'ouverte' => 'Ouverte'] as $val => $label)
                            <option value="{{ $val }}" {{ old('statut', 'planifiee') === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3 d-flex align-items-end">
                    <div class="form-check form-switch pb-1">
                        <input class="form-check-input" type="checkbox" name="est_en_ligne"
                               id="est_en_ligne" value="1"
                               {{ old('est_en_ligne') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="est_en_ligne">
                            Session en ligne
                        </label>
                    </div>
                </div>
            </div>

            {{-- Formateurs --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Formateurs assignés</label>
                <div class="row g-2">
                    @foreach($formateurs as $f)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="formateurs[]" value="{{ $f->id }}"
                                   id="sf{{ $f->id }}"
                                   {{ in_array($f->id, old('formateurs', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="sf{{ $f->id }}">
                                {{ $f->user->name }}
                                @if($f->specialite)
                                    <span class="text-muted small">({{ $f->specialite }})</span>
                                @endif
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2 me-1"></i>Créer la session
                </button>
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-light">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
    // Désactiver le champ "lieu" si session en ligne
    const toggle = document.getElementById('est_en_ligne');
    const lieuInput = document.querySelector('input[name="lieu"]');
    function syncLieu() {
        lieuInput.disabled = toggle.checked;
        lieuInput.placeholder = toggle.checked ? 'Session en ligne' : 'Ex: Salle A, Centre de formation';
    }
    toggle.addEventListener('change', syncLieu);
    syncLieu();
</script>
@endpush
