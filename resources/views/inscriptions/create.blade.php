@extends('layouts.app')
@section('title', 'Nouvelle inscription')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.inscriptions.index') }}">Inscriptions</a></li>
    <li class="breadcrumb-item active">Créer</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-header">
        <span class="fw-semibold">Nouvelle inscription</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.inscriptions.store') }}">
            @csrf

            {{-- Apprenant --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Apprenant <span class="text-danger">*</span></label>
                <select name="apprenant_id" class="form-select @error('apprenant_id') is-invalid @enderror">
                    <option value="">-- Choisir un apprenant --</option>
                    @foreach($apprenants as $apprenant)
                        <option value="{{ $apprenant->id }}"
                            {{ old('apprenant_id') == $apprenant->id ? 'selected' : '' }}>
                            {{ $apprenant->user->name }}
                            <span class="text-muted">({{ $apprenant->user->email }})</span>
                        </option>
                    @endforeach
                </select>
                @error('apprenant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Session --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Session <span class="text-danger">*</span></label>
                <select name="session_id" class="form-select @error('session_id') is-invalid @enderror"
                        id="session-select">
                    <option value="">-- Choisir une session ouverte --</option>
                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}"
                                data-places="{{ $session->placesRestantes() }}"
                                data-max="{{ $session->capacite_max }}"
                                {{ old('session_id') == $session->id ? 'selected' : '' }}>
                            {{ $session->formation->titre }}
                            — {{ $session->date_debut->format('d/m/Y') }}
                            ({{ $session->placesRestantes() }} place(s))
                        </option>
                    @endforeach
                </select>
                @error('session_id')<div class="invalid-feedback">{{ $message }}</div>@enderror

                {{-- Info places dispo --}}
                <div id="places-info" class="form-text text-muted mt-1" style="display:none"></div>
            </div>

            {{-- Mode paiement --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Mode de paiement</label>
                <select name="mode_paiement" class="form-select @error('mode_paiement') is-invalid @enderror">
                    <option value="">-- Non renseigné --</option>
                    @foreach(['carte' => 'Carte bancaire', 'virement' => 'Virement', 'especes' => 'Espèces', 'cheque' => 'Chèque'] as $val => $label)
                        <option value="{{ $val }}" {{ old('mode_paiement') === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('mode_paiement')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Note info --}}
            <div class="alert alert-info d-flex gap-2 align-items-start py-2 small">
                <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
                <span>L'inscription sera créée avec le statut <strong>En attente</strong>. Vous pourrez la valider depuis la liste des inscriptions.</span>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-clipboard-plus me-1"></i>Créer l'inscription
                </button>
                <a href="{{ route('admin.inscriptions.index') }}" class="btn btn-light">Annuler</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
    const select = document.getElementById('session-select');
    const info   = document.getElementById('places-info');

    select.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        const places = opt.dataset.places;
        const max    = opt.dataset.max;
        if (places !== undefined) {
            info.style.display = 'block';
            info.innerHTML = `<i class="bi bi-people me-1"></i>
                <strong>${places}</strong> place(s) disponible(s) sur ${max}`;
            info.className = 'form-text mt-1 ' + (places == 0 ? 'text-danger' : 'text-success');
        } else {
            info.style.display = 'none';
        }
    });
</script>
@endpush