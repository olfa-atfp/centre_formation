@extends('layouts.app')
@section('title', 'Dashboard Apprenant')
@section('content')
@php $apprenant = auth()->user()->apprenant; @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Bienvenue, {{ auth()->user()->name }}</h4>
        <small class="text-muted">{{ $apprenant->niveau_etudes ?? 'Apprenant' }}</small>
    </div>
    <a href="{{ route('apprenant.catalogue') }}" class="btn btn-primary">
        <i class="bi bi-book me-1"></i>Parcourir le catalogue
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-clipboard-check"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $apprenant->inscriptions()->count() }}</div>
                    <div class="text-muted small">Inscriptions</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $apprenant->inscriptions()->where('statut','validee')->count() }}</div>
                    <div class="text-muted small">Validées</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $apprenant->inscriptions()->where('statut','en_attente')->count() }}</div>
                    <div class="text-muted small">En attente</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Mes dernières inscriptions</span>
        <a href="{{ route('apprenant.mes-inscriptions') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Formation</th><th>Session</th><th>Date inscription</th><th>Statut</th>
            </tr></thead>
            <tbody>
            @forelse($apprenant->inscriptions()->with('session.formation')->latest()->take(5)->get() as $insc)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $insc->session->formation->titre }}</td>
                    <td class="text-muted small">{{ $insc->session->date_debut->format('d/m/Y') }}</td>
                    <td class="text-muted small">{{ $insc->date_inscription->format('d/m/Y') }}</td>
                    <td>
                        @php $ic = ['en_attente'=>'warning','validee'=>'success','annulee'=>'secondary','refusee'=>'danger']; @endphp
                        <span class="badge bg-{{ $ic[$insc->statut] }}-subtle text-{{ $ic[$insc->statut] }}">
                            {{ ucfirst(str_replace('_',' ',$insc->statut)) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Aucune inscription. <a href="{{ route('apprenant.catalogue') }}">Parcourir le catalogue →</a></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
