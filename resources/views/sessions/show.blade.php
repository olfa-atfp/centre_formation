@extends('layouts.app')
@section('title', 'Détail session')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.sessions.index') }}">Sessions</a></li>
    <li class="breadcrumb-item active">Détail</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">{{ $session->formation->titre }}</h4>
        <small class="text-muted">
            <i class="bi bi-calendar3 me-1"></i>
            {{ $session->date_debut->format('d/m/Y') }} → {{ $session->date_fin->format('d/m/Y') }}
            @if($session->horaire)
                &nbsp;·&nbsp;<i class="bi bi-clock me-1"></i>{{ $session->horaire }}
            @endif
        </small>
    </div>
    <div class="d-flex gap-2">
        {{-- Ouvrir / Fermer --}}
        @if($session->statut === 'planifiee')
            <form method="POST" action="{{ route('admin.sessions.ouvrir', $session) }}">
                @csrf @method('PATCH')
                <button class="btn btn-success">
                    <i class="bi bi-unlock me-1"></i>Ouvrir les inscriptions
                </button>
            </form>
        @elseif($session->statut === 'ouverte')
            <form method="POST" action="{{ route('admin.sessions.fermer', $session) }}">
                @csrf @method('PATCH')
                <button class="btn btn-warning">
                    <i class="bi bi-lock me-1"></i>Fermer les inscriptions
                </button>
            </form>
        @endif
        <a href="{{ route('admin.sessions.edit', $session) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Colonne gauche --}}
    <div class="col-lg-8">

        {{-- Liste des inscrits --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Apprenants inscrits</span>
                <a href="{{ route('admin.inscriptions.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Ajouter
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Apprenant</th>
                            <th>Date inscription</th>
                            <th>Paiement</th>
                            <th>Statut</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($session->inscriptions as $inscription)
                        <tr>
                            <td class="ps-3 align-middle">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:32px;height:32px;font-size:.8rem;color:#fff;font-weight:700">
                                        {{ strtoupper(substr($inscription->apprenant->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold small">{{ $inscription->apprenant->user->name }}</div>
                                        <div class="text-muted" style="font-size:.72rem">{{ $inscription->apprenant->user->email }}</div>
                                    </div>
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
                                @php $ic = ['en_attente'=>'warning','validee'=>'success','annulee'=>'secondary','refusee'=>'danger']; @endphp
                                <span class="badge bg-{{ $ic[$inscription->statut] }}-subtle text-{{ $ic[$inscription->statut] }} rounded-pill">
                                    {{ ucfirst(str_replace('_', ' ', $inscription->statut)) }}
                                </span>
                            </td>
                            <td class="text-end pe-3 align-middle">
                                @if($inscription->statut === 'en_attente')
                                    <form method="POST" action="{{ route('admin.inscriptions.valider', $inscription) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-success me-1" title="Valider">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.inscriptions.refuser', $inscription) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-danger me-1" title="Refuser">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                @endif
                                @if($inscription->statut === 'validee' && !$inscription->est_payee)
                                    <form method="POST" action="{{ route('admin.inscriptions.marquer-payee', $inscription) }}" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success me-1" title="Marquer payée">
                                            <i class="bi bi-cash"></i>
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.inscriptions.destroy', $inscription) }}" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette inscription ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Aucun apprenant inscrit à cette session.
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

        {{-- Infos session --}}
        <div class="card mb-4">
            <div class="card-header"><span class="fw-semibold">Informations</span></div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">Statut</span>
                        @php $sc = ['planifiee'=>'secondary','ouverte'=>'success','fermee'=>'warning','annulee'=>'danger','terminee'=>'dark']; @endphp
                        <span class="badge bg-{{ $sc[$session->statut] }}-subtle text-{{ $sc[$session->statut] }} rounded-pill">
                            {{ ucfirst($session->statut) }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">Lieu</span>
                        <span class="small fw-semibold">
                            @if($session->est_en_ligne)
                                <span class="badge bg-info-subtle text-info">
                                    <i class="bi bi-camera-video me-1"></i>En ligne
                                </span>
                            @else
                                {{ $session->lieu ?? '—' }}
                            @endif
                        </span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">Capacité max</span>
                        <span class="small fw-semibold">{{ $session->capacite_max }} places</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">Inscrits</span>
                        <span class="small fw-semibold">
                            {{ $session->inscriptions->whereIn('statut', ['en_attente','validee'])->count() }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">Validés</span>
                        <span class="small fw-semibold text-success">
                            {{ $session->inscriptions->where('statut','validee')->count() }}
                        </span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span class="text-muted small">Places restantes</span>
                        @php $restantes = $session->placesRestantes(); @endphp
                        <span class="small fw-semibold {{ $restantes == 0 ? 'text-danger' : 'text-success' }}">
                            {{ $restantes }}
                        </span>
                    </li>
                </ul>

                {{-- Barre de progression --}}
                @php
                    $inscrits = $session->inscriptions->whereIn('statut', ['en_attente','validee'])->count();
                    $pct      = $session->capacite_max > 0 ? ($inscrits / $session->capacite_max * 100) : 0;
                @endphp
                <div class="mt-3">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Remplissage</span>
                        <span>{{ round($pct) }}%</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar {{ $restantes == 0 ? 'bg-danger' : ($pct >= 75 ? 'bg-warning' : 'bg-success') }}"
                             style="width:{{ $pct }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formateurs assignés --}}
        <div class="card">
            <div class="card-header"><span class="fw-semibold">Formateurs assignés</span></div>
            <div class="card-body p-0">
                @forelse($session->formateurs as $formateur)
                    <div class="d-flex align-items-center gap-3 px-3 py-2 border-bottom">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;font-size:.9rem;color:#fff;font-weight:700">
                            {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold small">{{ $formateur->user->name }}</div>
                            @if($formateur->specialite)
                                <div class="text-muted" style="font-size:.72rem">{{ $formateur->specialite }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-3 small">
                        Aucun formateur assigné.
                        <div class="mt-1">
                            <a href="{{ route('admin.sessions.edit', $session) }}" class="btn btn-sm btn-outline-primary">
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