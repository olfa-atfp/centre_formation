{{-- ════════════════════════════════════════════════
    resources/views/formateur/dashboard.blade.php
════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title', 'Dashboard Formateur')
@section('content')
@php $formateur = auth()->user()->formateur; @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Bonjour, {{ auth()->user()->name }}</h4>
        <small class="text-muted">{{ $formateur->specialite ?? 'Formateur' }}</small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-calendar3"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $formateur->sessions->count() }}</div>
                    <div class="text-muted small">Mes sessions</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-book"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ $formateur->formations->count() }}</div>
                    <div class="text-muted small">Formations</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Mes prochaines sessions</span>
        <a href="{{ route('formateur.mes-sessions') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Formation</th><th>Début</th><th>Lieu</th><th>Places</th><th>Statut</th>
            </tr></thead>
            <tbody>
            @forelse($formateur->sessions()->with('formation')->where('date_debut','>=',now())->take(5)->get() as $session)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $session->formation->titre }}</td>
                    <td class="text-muted small">{{ $session->date_debut->format('d/m/Y') }}</td>
                    <td class="text-muted">{{ $session->est_en_ligne ? 'En ligne' : ($session->lieu ?? '—') }}</td>
                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $session->placesRestantes() }}/{{ $session->capacite_max }}</span></td>
                    <td>
                        @php $sc = ['planifiee'=>'secondary','ouverte'=>'success','fermee'=>'warning','annulee'=>'danger','terminee'=>'dark']; @endphp
                        <span class="badge bg-{{ $sc[$session->statut] }}-subtle text-{{ $sc[$session->statut] }}">{{ ucfirst($session->statut) }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aucune session à venir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection


{{-- ════════════════════════════════════════════════
    resources/views/formateurs/profil.blade.php
════════════════════════════════════════════════ --}}
