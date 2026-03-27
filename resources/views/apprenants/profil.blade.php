@extends('layouts.app')
@section('title', 'Mon profil')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mon profil</li>
@endsection

@section('content')
<div class="row g-4">

    {{-- Colonne gauche : carte profil --}}
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">

                {{-- Photo de profil ou initiales --}}
                @if($apprenant->photo_profil)
                    <img src="{{ Storage::url($apprenant->photo_profil) }}"
                         class="rounded-circle mb-3 object-fit-cover border"
                         style="width:80px;height:80px">
                @else
                    <div class="mx-auto mb-3 rounded-circle bg-primary d-flex align-items-center justify-content-center"
                         style="width:80px;height:80px;font-size:2rem;color:#fff;font-weight:700">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 mb-3">Apprenant</span>

                <ul class="list-unstyled text-start small text-muted mt-3">
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2"></i>{{ auth()->user()->email }}
                    </li>
                    @if($apprenant->telephone)
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2"></i>{{ $apprenant->telephone }}
                    </li>
                    @endif
                    @if($apprenant->adresse)
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>{{ $apprenant->adresse }}
                    </li>
                    @endif
                    @if($apprenant->niveau_etudes)
                    <li class="mb-2">
                        <i class="bi bi-mortarboard me-2"></i>{{ $apprenant->niveau_etudes }}
                    </li>
                    @endif
                    @if($apprenant->date_naissance)
                    <li class="mb-2">
                        <i class="bi bi-calendar me-2"></i>
                        {{ $apprenant->date_naissance->format('d/m/Y') }}
                        ({{ $apprenant->date_naissance->age }} ans)
                    </li>
                    @endif
                </ul>

                <hr>
                {{-- Statistiques --}}
                <div class="row text-center g-0">
                    <div class="col-4 border-end">
                        <div class="fw-bold">{{ $apprenant->inscriptions()->count() }}</div>
                        <div class="text-muted" style="font-size:.7rem">Total</div>
                    </div>
                    <div class="col-4 border-end">
                        <div class="fw-bold text-success">{{ $apprenant->inscriptions()->where('statut','validee')->count() }}</div>
                        <div class="text-muted" style="font-size:.7rem">Validées</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">{{ $apprenant->inscriptions()->where('statut','en_attente')->count() }}</div>
                        <div class="text-muted" style="font-size:.7rem">En attente</div>
                    </div>
                </div>

                <div class="mt-3">
                    @php $sc = ['actif'=>'success','inactif'=>'secondary','suspendu'=>'danger']; @endphp
                    <span class="badge bg-{{ $sc[$apprenant->statut] }}-subtle text-{{ $sc[$apprenant->statut] }} rounded-pill">
                        Compte {{ $apprenant->statut }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Colonne droite : formulaire --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><span class="fw-semibold">Modifier mon profil</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('apprenant.profil.update') }}"
                      enctype="multipart/form-data">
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
                            <label class="form-label fw-semibold">Niveau d'études</label>
                            <input type="text" name="niveau_etudes"
                                   class="form-control @error('niveau_etudes') is-invalid @enderror"
                                   value="{{ old('niveau_etudes', $apprenant->niveau_etudes) }}"
                                   placeholder="Ex: Bac+2, Licence, Master...">
                            @error('niveau_etudes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Date de naissance</label>
                            <input type="date" name="date_naissance"
                                   class="form-control @error('date_naissance') is-invalid @enderror"
                                   value="{{ old('date_naissance', $apprenant->date_naissance?->format('Y-m-d')) }}">
                            @error('date_naissance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="telephone"
                                   class="form-control @error('telephone') is-invalid @enderror"
                                   value="{{ old('telephone', $apprenant->telephone) }}"
                                   placeholder="+216 XX XXX XXX">
                            @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Adresse</label>
                            <input type="text" name="adresse"
                                   class="form-control @error('adresse') is-invalid @enderror"
                                   value="{{ old('adresse', $apprenant->adresse) }}"
                                   placeholder="Votre ville ou adresse">
                            @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Photo de profil</label>
                        @if($apprenant->photo_profil)
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img src="{{ Storage::url($apprenant->photo_profil) }}"
                                     class="rounded-circle border"
                                     style="width:50px;height:50px;object-fit:cover">
                                <span class="text-muted small">Photo actuelle — remplacez si nécessaire</span>
                            </div>
                        @endif
                        <input type="file" name="photo_profil" accept="image/*"
                               class="form-control @error('photo_profil') is-invalid @enderror"
                               id="photo-input">
                        <div class="form-text">JPG, PNG ou WEBP — max 2 Mo</div>
                        @error('photo_profil')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        {{-- Prévisualisation JS --}}
                        <img id="photo-preview" src="#" alt="Aperçu"
                             class="mt-2 rounded-circle border d-none"
                             style="width:60px;height:60px;object-fit:cover">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i>Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>

        {{-- Dernières inscriptions --}}
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Mes dernières inscriptions</span>
                <a href="{{ route('apprenant.mes-inscriptions') }}" class="btn btn-sm btn-outline-primary">
                    Voir tout
                </a>
            </div>
            <div class="card-body p-0">
                @php $inscriptions = $apprenant->inscriptions()->with('session.formation')->latest()->take(4)->get(); @endphp
                @if($inscriptions->isNotEmpty())
                <ul class="list-group list-group-flush">
                    @foreach($inscriptions as $insc)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold small">{{ $insc->session->formation->titre }}</span>
                            <span class="text-muted small ms-2">{{ $insc->session->date_debut->format('d/m/Y') }}</span>
                        </div>
                        @php $ic = ['en_attente'=>'warning','validee'=>'success','annulee'=>'secondary','refusee'=>'danger']; @endphp
                        <span class="badge bg-{{ $ic[$insc->statut] }}-subtle text-{{ $ic[$insc->statut] }}">
                            {{ ucfirst(str_replace('_',' ',$insc->statut)) }}
                        </span>
                    </li>
                    @endforeach
                </ul>
                @else
                    <div class="text-center text-muted py-3 small">
                        Aucune inscription.
                        <a href="{{ route('apprenant.catalogue') }}">Parcourir le catalogue →</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Prévisualisation photo
    document.getElementById('photo-input').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('photo-preview');
        const reader = new FileReader();
        reader.onload = (ev) => {
            preview.src = ev.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush