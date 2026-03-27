@extends('layouts.app')
@section('title', 'Mes sessions')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mes sessions</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Mes sessions</h4>
        <small class="text-muted">Sessions de formation qui vous sont assignées</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Formation</th>
                    <th>Dates</th>
                    <th>Lieu</th>
                    <th>Horaire</th>
                    <th>Places</th>
                    <th>Statut</th>
                    <th class="text-end pe-3">Apprenants</th>
                </tr>
            </thead>
            <tbody>
            @forelse($sessions as $session)
                <tr>
                    <td class="ps-3 align-middle">
                        <div class="fw-semibold small">{{ $session->formation->titre }}</div>
                        @php $niv = ['debutant'=>'success','intermediaire'=>'warning','avance'=>'danger']; @endphp
                        <span class="badge bg-{{ $niv[$session->formation->niveau] }}-subtle text-{{ $niv[$session->formation->niveau] }}"
                              style="font-size:.65rem">
                            {{ ucfirst($session->formation->niveau) }}
                        </span>
                    </td>
                    <td class="align-middle small text-muted">
                        <div><i class="bi bi-calendar-event me-1"></i>{{ $session->date_debut->format('d/m/Y') }}</div>
                        <div><i class="bi bi-calendar-check me-1"></i>{{ $session->date_fin->format('d/m/Y') }}</div>
                    </td>
                    <td class="align-middle small text-muted">
                        @if($session->est_en_ligne)
                            <span class="badge bg-info-subtle text-info">
                                <i class="bi bi-camera-video me-1"></i>En ligne
                            </span>
                        @else
                            {{ $session->lieu ?? '—' }}
                        @endif
                    </td>
                    <td class="align-middle small text-muted">
                        {{ $session->horaire ?? '—' }}
                    </td>
                    <td class="align-middle">
                        @php
                            $inscrits = $session->inscriptions()
                                ->whereIn('statut', ['en_attente', 'validee'])
                                ->count();
                            $restantes = $session->placesRestantes();
                        @endphp
                        <div class="small">
                            <span class="fw-semibold">{{ $inscrits }}</span>
                            <span class="text-muted">/ {{ $session->capacite_max }}</span>
                        </div>
                        {{-- Barre de progression --}}
                        <div class="progress mt-1" style="height:4px;width:80px">
                            <div class="progress-bar {{ $restantes == 0 ? 'bg-danger' : 'bg-success' }}"
                                 style="width:{{ $session->capacite_max > 0 ? ($inscrits / $session->capacite_max * 100) : 0 }}%">
                            </div>
                        </div>
                    </td>
                    <td class="align-middle">
                        @php
                            $sc = ['planifiee'=>'secondary','ouverte'=>'success','fermee'=>'warning','annulee'=>'danger','terminee'=>'dark'];
                        @endphp
                        <span class="badge bg-{{ $sc[$session->statut] }}-subtle text-{{ $sc[$session->statut] }} rounded-pill">
                            {{ ucfirst($session->statut) }}
                        </span>
                    </td>
                    <td class="text-end pe-3 align-middle">
                        <a href="{{ route('admin.sessions.show', $session) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-people me-1"></i>
                            {{ $session->inscriptions()->where('statut','validee')->count() }} inscrits
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-calendar3 d-block mb-2" style="font-size:2rem"></i>
                        Aucune session ne vous est assignée pour le moment.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($sessions->hasPages())
    <div class="card-footer bg-white border-top-0">
        {{ $sessions->links() }}
    </div>
    @endif
</div>
@endsection