@extends('layouts.app')
@section('title', 'Mes inscriptions')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mes inscriptions</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Mes inscriptions</h4>
    <a href="{{ route('apprenant.catalogue') }}" class="btn btn-outline-primary">
        <i class="bi bi-book me-1"></i>Parcourir le catalogue
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Formation</th>
                <th>Session</th>
                <th>Mode paiement</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th class="text-end pe-3">Action</th>
            </tr></thead>
            <tbody>
            @forelse($inscriptions as $insc)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $insc->session->formation->titre }}</td>
                    <td class="small text-muted">
                        {{ $insc->session->date_debut->format('d/m/Y') }}<br>
                        {{ $insc->session->est_en_ligne ? 'En ligne' : $insc->session->lieu }}
                    </td>
                    <td class="text-muted small">{{ $insc->mode_paiement ?? '—' }}</td>
                    <td>
                        @if($insc->est_payee)
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Payé</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Non payé</span>
                        @endif
                    </td>
                    <td>
                        @php $ic = ['en_attente'=>'warning','validee'=>'success','annulee'=>'secondary','refusee'=>'danger']; @endphp
                        <span class="badge bg-{{ $ic[$insc->statut] }}-subtle text-{{ $ic[$insc->statut] }}">
                            {{ ucfirst(str_replace('_',' ',$insc->statut)) }}
                        </span>
                    </td>
                    <td class="text-end pe-3">
                        @if($insc->statut === 'en_attente')
                            <form method="POST" action="{{ route('apprenant.inscriptions.annuler', $insc) }}"
                                  onsubmit="return confirm('Annuler cette inscription ?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Annuler</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        Vous n'avez aucune inscription.
                        <a href="{{ route('apprenant.catalogue') }}">Parcourir le catalogue →</a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($inscriptions->hasPages())
    <div class="card-footer bg-white">{{ $inscriptions->links() }}</div>
    @endif
</div>
@endsection
