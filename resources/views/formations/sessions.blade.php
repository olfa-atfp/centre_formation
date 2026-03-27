@extends('layouts.app')
@section('title', 'Sessions — '.$formation->titre)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.formations.index') }}">Formations</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.formations.show', $formation) }}">{{ Str::limit($formation->titre, 25) }}</a></li>
    <li class="breadcrumb-item active">Sessions actives</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Sessions actives</h4>
        <small class="text-muted">
            <i class="bi bi-book me-1"></i>{{ $formation->titre }}
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.formations.show', $formation) }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
        <a href="{{ route('admin.sessions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle session
        </a>
    </div>
</div>

{{-- Résumé formation --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4 text-primary">{{ $formation->sessions->count() }}</div>
                <div class="text-muted small">Sessions totales</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4 text-success">{{ $sessions->total() }}</div>
                <div class="text-muted small">Sessions ouvertes</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4 text-warning">
                    {{ $formation->duree_totale ? $formation->duree_totale.'h' : '—' }}
                </div>
                <div class="text-muted small">Durée formation</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4 text-info">
                    {{ $formation->tarif ? number_format($formation->tarif, 0, ',', ' ').' TND' : 'Gratuit' }}
                </div>
                <div class="text-muted small">Tarif</div>
            </div>
        </div>
    </div>
</div>

{{-- Liste des sessions --}}
@forelse($sessions as $session)
<div class="card mb-3">
    <div class="card-body">
        <div class="row align-items-center g-3">

            {{-- Dates --}}
            <div class="col-md-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-calendar-event text-primary"></i>
                    <span class="small fw-semibold">{{ $session->date_debut->format('d/m/Y') }}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-check text-success"></i>
                    <span class="small text-muted">{{ $session->date_fin->format('d/m/Y') }}</span>
                </div>
                @if($session->horaire)
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <i class="bi bi-clock text-muted"></i>
                        <span class="small text-muted">{{ $session->horaire }}</span>
                    </div>
                @endif
            </div>

            {{-- Lieu --}}
            <div class="col-md-2">
                @if($session->est_en_ligne)
                    <span class="badge bg-info-subtle text-info">
                        <i class="bi bi-camera-video me-1"></i>En ligne
                    </span>
                @else
                    <div class="d-flex align-items-center gap-1 small text-muted">
                        <i class="bi bi-geo-alt"></i>
                        {{ $session->lieu ?? '—' }}
                    </div>
                @endif
            </div>

            {{-- Formateurs --}}
            <div class="col-md-3">
                <div class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px">
                    Formateurs
                </div>
                @forelse($session->formateurs as $formateur)
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:24px;height:24px;font-size:.65rem;color:#fff;font-weight:700">
                            {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                        </div>
                        <span class="small">{{ $formateur->user->name }}</span>
                    </div>
                @empty
                    <span class="small text-muted">Non assigné</span>
                @endforelse
            </div>

            {{-- Places --}}
            <div class="col-md-2">
                @php
                    $inscrits  = $session->inscriptions()->whereIn('statut', ['en_attente', 'validee'])->count();
                    $restantes = $session->placesRestantes();
                    $pct       = $session->capacite_max > 0 ? ($inscrits / $session->capacite_max * 100) : 0;
                @endphp
                <div class="d-flex justify-content-between small mb-1">
                    <span class="fw-semibold">{{ $inscrits }} inscrits</span>
                    <span class="text-muted">/ {{ $session->capacite_max }}</span>
                </div>
                <div class="progress" style="height:6px">
                    <div class="progress-bar {{ $restantes == 0 ? 'bg-danger' : ($pct >= 75 ? 'bg-warning' : 'bg-success') }}"
                         style="width:{{ $pct }}%">
                    </div>
                </div>
                <div class="small mt-1 {{ $restantes == 0 ? 'text-danger' : 'text-success' }}">
                    {{ $restantes == 0 ? 'Complet' : $restantes.' place(s) restante(s)' }}
                </div>
            </div>

            {{-- Actions --}}
            <div class="col-md-2 text-end">
                <div class="d-flex justify-content-end gap-2">
                    {{-- Ouvrir / Fermer --}}
                    @if($session->statut === 'planifiee')
                        <form method="POST" action="{{ route('admin.sessions.ouvrir', $session) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-success" title="Ouvrir les inscriptions">
                                <i class="bi bi-unlock"></i>
                            </button>
                        </form>
                    @elseif($session->statut === 'ouverte')
                        <form method="POST" action="{{ route('admin.sessions.fermer', $session) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-warning" title="Fermer les inscriptions">
                                <i class="bi bi-lock"></i>
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admin.sessions.edit', $session) }}"
                       class="btn btn-sm btn-light" title="Modifier">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form method="POST"
                          action="{{ route('admin.sessions.destroy', $session) }}"
                          onsubmit="return confirm('Supprimer cette session ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-light text-danger" title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@empty
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-calendar-x d-block mb-2" style="font-size:2.5rem"></i>
        <p class="mb-3">Aucune session ouverte pour cette formation.</p>
        <a href="{{ route('admin.sessions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Créer une session
        </a>
    </div>
</div>
@endforelse

{{-- Pagination --}}
@if($sessions->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $sessions->links() }}
</div>
@endif

@endsection