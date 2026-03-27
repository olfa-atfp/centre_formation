@extends('layouts.app')
@section('title', 'Mes apprenants')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mes apprenants</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Mes apprenants</h4>
        <small class="text-muted">Apprenants inscrits dans vos sessions de formation</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Apprenant</th>
                    <th>Formation / Session</th>
                    <th>Date inscription</th>
                    <th>Paiement</th>
                    <th>Statut</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($apprenants as $apprenant)
                @php
                    $inscriptions = $apprenant->inscriptions()
                        ->whereIn('session_id', auth()->user()->formateur->sessions->pluck('id'))
                        ->with('session.formation')
                        ->get();
                @endphp
                @foreach($inscriptions as $inscription)
                <tr>
                    <td class="ps-3 align-middle">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:36px;height:36px;font-size:.9rem;color:#fff;font-weight:700">
                                {{ strtoupper(substr($apprenant->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold small">{{ $apprenant->user->name }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $apprenant->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="align-middle small">
                        <div class="fw-semibold">{{ $inscription->session->formation->titre }}</div>
                        <div class="text-muted">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $inscription->session->date_debut->format('d/m/Y') }}
                            @if($inscription->session->est_en_ligne)
                                <span class="badge bg-info-subtle text-info ms-1">En ligne</span>
                            @elseif($inscription->session->lieu)
                                — {{ $inscription->session->lieu }}
                            @endif
                        </div>
                    </td>
                    <td class="align-middle small text-muted">
                        {{ $inscription->date_inscription->format('d/m/Y') }}
                    </td>
                    <td class="align-middle">
                        @if($inscription->est_payee)
                            <span class="badge bg-success-subtle text-success">
                                <i class="bi bi-check-circle me-1"></i>Payé
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Non payé</span>
                        @endif
                    </td>
                    <td class="align-middle">
                        @php
                            $ic = ['en_attente'=>'warning','validee'=>'success','annulee'=>'secondary','refusee'=>'danger'];
                        @endphp
                        <span class="badge bg-{{ $ic[$inscription->statut] }}-subtle text-{{ $ic[$inscription->statut] }} rounded-pill">
                            {{ ucfirst(str_replace('_', ' ', $inscription->statut)) }}
                        </span>
                    </td>
                    <td class="text-end pe-3 align-middle">
                        @if($inscription->statut === 'en_attente')
                            <form method="POST"
                                  action="{{ route('formateur.inscriptions.valider', $inscription) }}"
                                  class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success me-1" title="Valider">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <form method="POST"
                                  action="{{ route('formateur.inscriptions.refuser', $inscription) }}"
                                  class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-danger" title="Refuser">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-people d-block mb-2" style="font-size:2rem"></i>
                        Aucun apprenant inscrit dans vos sessions pour le moment.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($apprenants->hasPages())
    <div class="card-footer bg-white border-top-0">
        {{ $apprenants->links() }}
    </div>
    @endif
</div>
@endsection