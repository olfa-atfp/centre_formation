@extends('layouts.app')
@section('title', 'Mon profil')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mon profil</li>
@endsection

@section('content')

<div class="row g-4">

    {{-- ═══════════════════════════════
         Colonne gauche
    ═══════════════════════════════ --}}
    <div class="col-lg-8">

        {{-- Carte profil principale --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-start gap-4">

                    {{-- Photo --}}
                    <div class="position-relative flex-shrink-0">
                        @if($apprenant->photo_profil)
                            <img src="{{ Storage::url($apprenant->photo_profil) }}"
                                 class="rounded-circle"
                                 style="width:100px;height:100px;object-fit:cover;
                                        border:4px solid #eff6ff;">
                        @else
                            <div class="rounded-circle d-flex align-items-center
                                        justify-content-center fw-bold text-white"
                                 style="width:100px;height:100px;font-size:2.2rem;
                                        background:linear-gradient(135deg,#2563eb,#7c3aed);
                                        border:4px solid #eff6ff;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        {{-- Badge statut --}}
                        @php $sc = ['actif'=>['#059669','#d1fae5'],'inactif'=>['#64748b','#f1f5f9'],'suspendu'=>['#dc2626','#fee2e2']]; @endphp
                        <span class="position-absolute bottom-0 end-0 rounded-pill px-2 py-1 fw-semibold"
                              style="font-size:0.6rem;
                                     background:{{ $sc[$apprenant->statut][1] }};
                                     color:{{ $sc[$apprenant->statut][0] }};
                                     border:2px solid #fff;">
                            ● {{ ucfirst($apprenant->statut) }}
                        </span>
                    </div>

                    {{-- Infos --}}
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <h4 class="fw-bold mb-0" style="color:#0f172a;">
                                {{ auth()->user()->name }}
                            </h4>
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background:#eff6ff;color:#2563eb;
                                         font-size:0.72rem;font-weight:600;">
                                <i class="bi bi-mortarboard-fill me-1"></i>Apprenant
                            </span>
                        </div>

                        @if($apprenant->specialite)
                        <p class="text-muted mb-3" style="font-size:0.85rem;">
                            <i class="bi bi-code-slash me-1" style="color:#2563eb;"></i>
                            {{ $apprenant->specialite }}
                        </p>
                        @endif

                        {{-- Infos en grille --}}
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2"
                                     style="font-size:0.82rem;color:#475569;">
                                    <i class="bi bi-envelope-fill"
                                       style="color:#2563eb;width:16px;"></i>
                                    {{ auth()->user()->email }}
                                </div>
                            </div>
                            @if($apprenant->telephone)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2"
                                     style="font-size:0.82rem;color:#475569;">
                                    <i class="bi bi-telephone-fill"
                                       style="color:#2563eb;width:16px;"></i>
                                    {{ $apprenant->telephone }}
                                </div>
                            </div>
                            @endif
                            @if($apprenant->adresse)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2"
                                     style="font-size:0.82rem;color:#475569;">
                                    <i class="bi bi-geo-alt-fill"
                                       style="color:#2563eb;width:16px;"></i>
                                    {{ $apprenant->adresse }}
                                </div>
                            </div>
                            @endif
                            @if($apprenant->date_naissance)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2"
                                     style="font-size:0.82rem;color:#475569;">
                                    <i class="bi bi-calendar-fill"
                                       style="color:#2563eb;width:16px;"></i>
                                    {{ $apprenant->date_naissance->format('d/m/Y') }}
                                    <span class="text-muted">({{ $apprenant->date_naissance->age }} ans)</span>
                                </div>
                            </div>
                            @endif
                            @if($apprenant->niveau_etudes)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2"
                                     style="font-size:0.82rem;color:#475569;">
                                    <i class="bi bi-mortarboard-fill"
                                       style="color:#2563eb;width:16px;"></i>
                                    {{ $apprenant->niveau_etudes }}
                                </div>
                            </div>
                            @endif
                            @if($apprenant->diplome)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2"
                                     style="font-size:0.82rem;color:#475569;">
                                    <i class="bi bi-award-fill"
                                       style="color:#2563eb;width:16px;"></i>
                                    {{ $apprenant->diplome }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mes dernières inscriptions --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header d-flex align-items-center justify-content-between
                        border-0 rounded-4 pb-0 px-4 pt-4">
                <div>
                    <h6 class="fw-bold mb-0" style="color:#0f172a;">
                        Mes formations
                    </h6>
                    <p class="text-muted mb-0" style="font-size:0.75rem;">
                        Suivi de vos inscriptions
                    </p>
                </div>
                <a href="{{ route('apprenant.mes-inscriptions') }}"
                   class="btn btn-sm rounded-pill px-3"
                   style="background:#eff6ff;color:#2563eb;
                          border:none;font-size:0.78rem;font-weight:600;">
                    Voir tout <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="card-body px-4 pb-4 pt-3">
                @php
                    $inscriptions = $apprenant->inscriptions()
                                              ->with('session.formation')
                                              ->latest()
                                              ->take(5)
                                              ->get();
                @endphp

                @if($inscriptions->isNotEmpty())
                    @php
                        $statuts = [
                            'en_attente' => ['bg'=>'#fef3c7','color'=>'#d97706','icon'=>'bi-hourglass-split','label'=>'En attente'],
                            'validee'    => ['bg'=>'#d1fae5','color'=>'#059669','icon'=>'bi-check-circle-fill','label'=>'Validée'],
                            'annulee'    => ['bg'=>'#f1f5f9','color'=>'#64748b','icon'=>'bi-dash-circle','label'=>'Annulée'],
                            'refusee'    => ['bg'=>'#fee2e2','color'=>'#dc2626','icon'=>'bi-x-circle-fill','label'=>'Refusée'],
                        ];
                    @endphp

                    <div class="d-flex flex-column gap-3">
                        @foreach($inscriptions as $insc)
                        @php $s = $statuts[$insc->statut] ?? $statuts['annulee']; @endphp
                        <div class="d-flex align-items-center gap-3 rounded-3 p-3"
                             style="background:#f8fafc;border:1px solid #f1f5f9;
                                    transition:0.2s;"
                             onmouseover="this.style.background='#f1f5f9'"
                             onmouseout="this.style.background='#f8fafc'">

                            {{-- Icône --}}
                            <div class="d-flex align-items-center justify-content-center
                                        rounded-3 flex-shrink-0"
                                 style="width:42px;height:42px;
                                        background:#eff6ff;">
                                <i class="bi bi-book-fill"
                                   style="color:#2563eb;font-size:1.1rem;"></i>
                            </div>

                            {{-- Infos --}}
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-truncate"
                                     style="font-size:0.85rem;color:#0f172a;">
                                    {{ $insc->session->formation->titre }}
                                </div>
                                <div class="text-muted" style="font-size:0.72rem;margin-top:2px;">
                                    <i class="bi bi-calendar2 me-1"></i>
                                    {{ $insc->session->date_debut->format('d/m/Y') }}
                                    @if($insc->session->est_en_ligne)
                                        · <i class="bi bi-globe me-1"></i>En ligne
                                    @else
                                        · <i class="bi bi-geo-alt me-1"></i>{{ $insc->session->lieu }}
                                    @endif
                                </div>
                            </div>

                            {{-- Statut --}}
                            <span class="rounded-pill px-3 py-1 fw-semibold flex-shrink-0"
                                  style="background:{{ $s['bg'] }};
                                         color:{{ $s['color'] }};
                                         font-size:0.72rem;">
                                <i class="bi {{ $s['icon'] }} me-1"></i>
                                {{ $s['label'] }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                @else
                    <div class="text-center py-4">
                        <div class="d-flex align-items-center justify-content-center
                                    rounded-circle mx-auto mb-3"
                             style="width:56px;height:56px;background:#eff6ff;">
                            <i class="bi bi-clipboard-x"
                               style="font-size:1.5rem;color:#2563eb;"></i>
                        </div>
                        <p class="fw-semibold mb-1" style="color:#0f172a;font-size:0.88rem;">
                            Aucune inscription
                        </p>
                        <p class="text-muted small mb-3">
                            Parcourez le catalogue pour commencer
                        </p>
                        <a href="{{ route('apprenant.catalogue') }}"
                           class="btn btn-sm btn-primary rounded-pill px-4">
                            <i class="bi bi-book me-1"></i>Catalogue
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════
         Colonne droite
    ═══════════════════════════════ --}}
    <div class="col-lg-4">

        {{-- Stats --}}
        <div class="card border-0 rounded-4 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#0f172a;">
                    <i class="bi bi-bar-chart-fill me-2" style="color:#2563eb;"></i>
                    Statistiques
                </h6>
                <div class="row g-3">
                    <div class="col-4 text-center">
                        <div class="rounded-3 p-3"
                             style="background:#eff6ff;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#2563eb;line-height:1;">
                                {{ $apprenant->inscriptions()->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.68rem;">Total</div>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="rounded-3 p-3"
                             style="background:#d1fae5;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#059669;line-height:1;">
                                {{ $apprenant->inscriptions()->where('statut','validee')->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.68rem;">Validées</div>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="rounded-3 p-3"
                             style="background:#fef3c7;">
                            <div class="fw-bold" style="font-size:1.5rem;color:#d97706;line-height:1;">
                                {{ $apprenant->inscriptions()->where('statut','en_attente')->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:0.68rem;">Attente</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modifier profil --}}
        <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-header border-0 px-4 pt-4 pb-0">
                <h6 class="fw-bold mb-0" style="color:#0f172a;">
                    <i class="bi bi-pencil-square me-2" style="color:#2563eb;"></i>
                    Modifier mon profil
                </h6>
                <p class="text-muted mt-1 mb-0" style="font-size:0.75rem;">
                    Mettez à jour vos informations
                </p>
            </div>

            <div class="card-body px-4 pb-4 pt-3">

                @if(session('success'))
                <div class="alert d-flex align-items-center gap-2 rounded-3 py-2 mb-3"
                     style="background:#d1fae5;border:none;color:#059669;font-size:0.82rem;">
                    <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                    {{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('apprenant.profil.update') }}"
                      enctype="multipart/form-data">
                    @csrf @method('PUT')

                    {{-- Compte (lecture seule) --}}
                    <div class="rounded-3 p-3 mb-3"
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

                    {{-- Champs --}}
                    <div class="row g-3">

                        <div class="col-12">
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
                                       placeholder="Votre ville ou adresse">
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-6">
                            <label class="form-label">Niveau d'études</label>
                            <input type="text" name="niveau_etudes"
                                   class="form-control @error('niveau_etudes') is-invalid @enderror"
                                   style="border-color:#e2e8f0;"
                                   value="{{ old('niveau_etudes', $apprenant->niveau_etudes) }}"
                                   placeholder="Bac+2, Licence...">
                            @error('niveau_etudes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label class="form-label">Date de naissance</label>
                            <input type="date" name="date_naissance"
                                   class="form-control @error('date_naissance') is-invalid @enderror"
                                   style="border-color:#e2e8f0;"
                                   value="{{ old('date_naissance', $apprenant->date_naissance?->format('Y-m-d')) }}">
                            @error('date_naissance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label class="form-label">Spécialité</label>
                            <input type="text" name="specialite"
                                   class="form-control @error('specialite') is-invalid @enderror"
                                   style="border-color:#e2e8f0;"
                                   value="{{ old('specialite', $apprenant->specialite) }}"
                                   placeholder="Dev Web, Réseaux...">
                            @error('specialite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6">
                            <label class="form-label">Diplôme</label>
                            <input type="text" name="diplome"
                                   class="form-control @error('diplome') is-invalid @enderror"
                                   style="border-color:#e2e8f0;"
                                   value="{{ old('diplome', $apprenant->diplome) }}"
                                   placeholder="Licence, BTS...">
                            @error('diplome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Photo --}}
                        <div class="col-12">
                            <label class="form-label">Photo de profil</label>

                            @if($apprenant->photo_profil)
                            <div class="d-flex align-items-center gap-3 mb-2 rounded-3 p-2"
                                 style="background:#f8fafc;border:1px solid #f1f5f9;">
                                <img src="{{ Storage::url($apprenant->photo_profil) }}"
                                     class="rounded-circle flex-shrink-0"
                                     style="width:40px;height:40px;object-fit:cover;
                                            border:2px solid #bfdbfe;">
                                <span class="text-muted" style="font-size:0.75rem;">
                                    Photo actuelle
                                </span>
                            </div>
                            @endif

                            <input type="file" name="photo_profil" accept="image/*"
                                   class="form-control @error('photo_profil') is-invalid @enderror"
                                   style="border-color:#e2e8f0;"
                                   id="photo-input">
                            <div class="form-text">JPG, PNG ou WEBP — max 2 Mo</div>
                            @error('photo_profil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <img id="photo-preview" src="#" alt="Aperçu"
                                 class="mt-2 rounded-circle border d-none"
                                 style="width:52px;height:52px;object-fit:cover;
                                        border-color:#bfdbfe !important;">
                        </div>

                        {{-- Bouton --}}
                        <div class="col-12">
                            <button type="submit"
                                    class="btn btn-primary w-100 fw-semibold py-2 rounded-3">
                                <i class="bi bi-check2 me-2"></i>
                                Enregistrer les modifications
                            </button>
                        </div>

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