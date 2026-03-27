@extends('layouts.app')
@section('title', 'Modifier la session')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sessions.index') }}">Sessions</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">
            Modifier session — {{ $session->formation->titre }}
        </span>
        <div class="d-flex gap-2">
            {{-- Actions rapides selon statut --}}
            @if($session->statut === 'planifiee')
                <form method="POST" action="{{ route('admin.sessions.ouvrir', $session) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-success">
                        <i class="bi bi-unlock me-1"></i>Ouvrir les inscriptions
                    </button>
                </form>
            @elseif($session->statut === 'ouverte')
                <form method="POST" action="{{ route('admin.sessions.fermer', $session) }}">
                    @csrf @method('PATCH')
                    <button class="btn btn-sm btn-warning">
                        <i class="bi bi-lock me-1"></i>Fermer les inscriptions
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Résumé de la session --}}
    <div class="px-4 py-3 bg-light border-bottom d-flex gap-4 flex-wrap small">
        <span><i class="bi bi-people me-1 text-muted"></i>
            <strong>{{ $session->inscriptions()->whereIn('statut',['en_attente','validee'])->count() }}</strong>
            inscrits / {{ $session->capacite_max }} places
        </span>
        <span><i class="bi bi-calendar3 me-1 text-muted"></i>
            {{ $session->date_debut->format('d/m/Y') }} → {{ $session->date_fin->format('d/m/Y') }}
        </span>
        @php $sc = ['planifiee'=>'secondary','ouverte'=>'success','fermee'=>'warning','annulee'=>'danger','terminee'=>'dark']; @endphp
        <span class="badge bg-{{ $sc[$session->statut] }}-subtle text-{{ $sc[$session->statut] }}">
            {{ ucfirst($session->statut) }}
        </span>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('admin.sessions.update', $session) }}">
            @csrf
            @method('PUT')

            {{-- Formation --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Formation <span class="text-danger">*</span></label>
                <select name="formation_id" class="form-select @error('formation_id') is-invalid @enderror">
                    @foreach($formations as $formation)
                        <option value="{{ $formation->id }}"
                            {{ old('formation_id', $session->formation_id) == $formation->id ? 'selected' : '' }}>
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
                           value="{{ old('date_debut', $session->date_debut->format('Y-m-d')) }}">
                    @error('date_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Date de fin <span class="text-danger">*</span></label>
                    <input type="date" name="date_fin"
                           class="form-control @error('date_fin') is-invalid @enderror"
                           value="{{ old('date_fin', $session->date_fin->format('Y-m-d')) }}">
                    @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Lieu & Horaire --}}
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-semibold">Lieu</label>
                    <input type="text" name="lieu"
                           class="form-control @error('lieu') is-invalid @enderror"
                           value="{{ old('lieu', $session->lieu) }}"
                           placeholder="Ex: Salle A, Centre de formation Tunis"
                           {{ $session->est_en_ligne ? 'disabled' : '' }}>
                    @error('lieu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Horaire</label>
                    <input type="text" name="horaire"
                           class="form-control @error('horaire') is-invalid @enderror"
                           value="{{ old('horaire', $session->horaire) }}"
                           placeholder="09h00 - 17h00">
                    @error('horaire')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Capacité, Statut, En ligne --}}
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Capacité max <span class="text-danger">*</span></label>
                    <input type="number" name="capacite_max" min="1" max="500"
                           class="form-control @error('capacite_max') is-invalid @enderror"
                           value="{{ old('capacite_max', $session->capacite_max) }}">
                    @error('capacite_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                    <select name="statut" class="form-select @error('statut') is-invalid @enderror">
                        @foreach(['planifiee'=>'Planifiée','ouverte'=>'Ouverte','fermee'=>'Fermée','annulee'=>'Annulée','terminee'=>'Terminée'] as $val => $label)
                            <option value="{{ $val }}" {{ old('statut', $session->statut) === $val ? 'selected' : '' }}>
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
                               {{ old('est_en_ligne', $session->est_en_ligne) ? 'checked' : '' }}>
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
                                   {{ in_array($f->id, $formateursAssignes) ? 'checked' : '' }}>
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
                    <i class="bi bi-check2 me-1"></i>Enregistrer les modifications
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
    const toggle = document.getElementById('est_en_ligne');
    const lieuInput = document.querySelector('input[name="lieu"]');
    function syncLieu() {
        lieuInput.disabled = toggle.checked;
        if (toggle.checked) lieuInput.value = '';
    }
    toggle.addEventListener('change', syncLieu);
</script>
@endpush