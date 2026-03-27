@extends('layouts.app')
@section('title', $formation->titre)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.formations.index') }}">Formations</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($formation->titre, 30) }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">{{ $formation->titre }}</h4>
        @php $niv = ['debutant'=>'success','intermediaire'=>'warning','avance'=>'danger']; @endphp
        <span class="badge bg-{{ $niv[$formation->niveau] }}-subtle text-{{ $niv[$formation->niveau] }} rounded-pill">
            {{ ucfirst($formation->niveau) }}
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.formations.edit', $formation) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <form method="POST" action="{{ route('admin.formations.destroy', $formation) }}"
              onsubmit="return confirm('Supprimer cette formation ?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i>Supprimer
            </button>
        </form>
    </div>
</div>

<div class="row g-4">

    {{-- Colonne gauche --}}
    <div class="col-lg-8">

        {{-- Détails de la formation --}}
        <div class="card mb-4">
            <div class="card-header"><span class="fw-semibold">Détails</span></div>
            <div class="card-body">

                {{-- Image couverture --}}
                @if($formation->image_couverture)
                    <img src="{{ Storage::url($formation->image_couverture) }}"
                         class="rounded mb-4 w-100"
                         style="max-height:220px;object-fit:cover">
                @endif

                {{-- Description --}}
                @if($formation->description)
                    <h6 class="fw-semibold text-muted small text-uppercase mb-2">Description</h6>
                    <p class="mb-4">{{ $formation->description }}</p>
                @endif

                {{-- Prérequis --}}
                @if($formation->prerequis)
                    <h6 class="fw-semibold text-muted small text-uppercase mb-2">Prérequis</h6>
                    <p class="mb-0">{{ $formation->prerequis }}</p>
                @endif
            </div>
        </div>

        {{-- Sessions de cette formation --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Sessions</span>
                <a href="{{ route('admin.sessions.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Nouvelle session
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Dates</th>
                            <th>Lieu</th>
                            <th>Places</th>
                            <th>Statut</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($formation->sessions as $session)
                        <tr>
                            <td class="ps-3 small align-middle">
                                <div><i class="bi bi-calendar-event me-1 text-muted"></i>{{ $session->date_debut->format('d/m/Y') }}</div>
                                <div><i class="bi bi-calendar-check me-1 text-muted"></i>{{ $session->date_fin->format('d/m/Y') }}</div>
                            </td>
                            <td class="small align-middle text-muted">
                                @if($session->est_en_ligne)
                                    <span class="badge bg-info-subtle text-info">
                                        <i class="bi bi-camera-video me-1"></i>En ligne
                                    </span>
                                @else
                                    {{ $session->lieu ?? '—' }}
                                @endif
                            </td>
                            <td class="align-middle">
                                @php
                                    $inscrits  = $session->inscriptions()->whereIn('statut',['en_attente','validee'])->count();
                                    $restantes = $session->placesRestantes();
                                @endphp
                                <div class="small fw-semibold">{{ $inscrits }} / {{ $session->capacite_max }}</div>
                                <div class="progress mt-1" style="height:4px;width:80px">
                                    <div class="progress-bar {{ $restantes == 0 ? 'bg-danger' : 'bg-success' }}"
                                         style="width:{{ $session->capacite_max > 0 ? ($inscrits / $session->capacite_max * 100) : 0 }}%">
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">
                                @php $sc = ['planifiee'=>'secondary','ouverte'=>'success','fermee'=>'warning','annulee'=>'danger','terminee'=>'dark']; @endphp
                                <span class="badge bg-{{ $sc[$session->statut] }}-subtle text-{{ $sc[$session->statut] }} rounded-pill">
                                    {{ ucfirst($session->statut) }}
                                </span>
                            </td>
                            <td class="text-end pe-3 align-middle">
                                <a href="{{ route('admin.sessions.edit', $session) }}"
                                   class="btn btn-sm btn-light me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.sessions.destroy', $session) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer cette session ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Aucune session pour cette formation.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Colonne droite --}}
    <div class="col-lg-4">

        {{-- Infos rapides --}}
        <div class="card mb-4">
            <div class="card-header"><span class="fw-semibold">Informations</span></div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted small">Durée</span>
                        <span class="fw-semibold small">
                            {{ $formation->duree_totale ? $formation->duree_totale.'h' : '—' }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted small">Tarif</span>
                        <span class="fw-semibold small">
                            {{ $formation->tarif ? number_format($formation->tarif, 0, ',', ' ').' TND' : 'Gratuit' }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted small">Niveau</span>
                        <span class="badge bg-{{ $niv[$formation->niveau] }}-subtle text-{{ $niv[$formation->niveau] }}">
                            {{ ucfirst($formation->niveau) }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted small">Sessions totales</span>
                        <span class="fw-semibold small">{{ $formation->sessions->count() }}</span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center py-2">
                        <span class="text-muted small">Sessions ouvertes</span>
                        <span class="fw-semibold small text-success">
                            {{ $formation->sessions->where('statut','ouverte')->count() }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Formateurs assignés --}}
        <div class="card">
            <div class="card-header"><span class="fw-semibold">Formateurs assignés</span></div>
            <div class="card-body p-0">
                @forelse($formation->formateurs as $formateur)
                    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;font-size:.9rem;color:#fff;font-weight:700">
                            {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold small">{{ $formateur->user->name }}</div>
                            @if($formateur->specialite)
                                <div class="text-muted" style="font-size:.75rem">{{ $formateur->specialite }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-3 small">
                        Aucun formateur assigné.
                        <div class="mt-1">
                            <a href="{{ route('admin.formations.edit', $formation) }}" class="btn btn-sm btn-outline-primary">
                                Assigner un formateur
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection