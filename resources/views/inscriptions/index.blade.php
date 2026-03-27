@extends('layouts.app')
@section('title', 'Inscriptions')
@section('breadcrumb')
    <li class="breadcrumb-item active">Inscriptions</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Inscriptions</h4>
    <a href="{{ route('admin.inscriptions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle inscription
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Apprenant</th>
                <th>Formation / Session</th>
                <th>Date</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th class="text-end pe-3">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($inscriptions as $inscription)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $inscription->apprenant->user->name }}</td>
                    <td class="small">
                        <span class="fw-semibold">{{ $inscription->session->formation->titre }}</span><br>
                        <span class="text-muted">{{ $inscription->session->date_debut->format('d/m/Y') }}</span>
                    </td>
                    <td class="text-muted small">{{ $inscription->date_inscription->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($inscription->est_payee)
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle me-1"></i>Payé</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">En attente</span>
                        @endif
                    </td>
                    <td>
                        @php $ic = ['en_attente'=>'warning','validee'=>'success','annulee'=>'secondary','refusee'=>'danger']; @endphp
                        <span class="badge bg-{{ $ic[$inscription->statut] }}-subtle text-{{ $ic[$inscription->statut] }}">
                            {{ ucfirst(str_replace('_',' ',$inscription->statut)) }}
                        </span>
                    </td>
                    <td class="text-end pe-3">
                        @if($inscription->statut === 'en_attente')
                            <form method="POST" action="{{ route('admin.inscriptions.valider', $inscription) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success me-1" title="Valider"><i class="bi bi-check-lg"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.inscriptions.refuser', $inscription) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-danger me-1" title="Refuser"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                        @if(!$inscription->est_payee && $inscription->statut === 'validee')
                            <form method="POST" action="{{ route('admin.inscriptions.marquer-payee', $inscription) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-success me-1" title="Marquer payée"><i class="bi bi-cash"></i></button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.inscriptions.destroy', $inscription) }}" class="d-inline"
                              onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune inscription.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($inscriptions->hasPages())
    <div class="card-footer bg-white">{{ $inscriptions->links() }}</div>
    @endif
</div>
@endsection
