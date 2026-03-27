@extends('layouts.app')
@section('title', 'Profil apprenant')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.apprenants.index') }}">Apprenants</a></li>
    <li class="breadcrumb-item active">{{ $apprenant->user->name }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Profil apprenant</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.apprenants.edit', $apprenant) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <form method="POST" action="{{ route('admin.apprenants.destroy', $apprenant) }}"
              onsubmit="return confirm('Supprimer cet apprenant et son compte utilisateur ?')">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger">
                <i class="bi bi-trash me-1"></i>Supprimer
            </button>
        </form>
    </div>
</div>

<div class="row g-4">

    {{-- Colonne gauche : carte profil --}}
    <div class="col-lg-4">
        <div class="card text-center mb-4">
            <div class="card-body py-4">

                {{-- Photo ou initiale --}}
                @if($apprenant->photo_profil)
                    <img src="{{ Storage::url($apprenant->photo_profil) }}"
                         class="rounded-circle border mb-3"
                         style="width:80px;height:80px;object-fit:cover">
                @else
                    <div class="mx-auto mb-3 rounded-circle bg-primary d-flex align-items-center justify-content-center"
                         style="width:80px;height:80px;font-size:2rem;color:#fff;font-weight:700">
                        {{ strtoupper(substr($apprenant->user->name, 0, 1)) }}
                    </div>
                @endif

                <h5 class="fw-bold mb-1">{{ $apprenant->user->name }}</h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 mb-3">Apprenant</span>

                {{-- Statut --}}
                @php $sc = ['actif'=>'success','inactif'=>'secondary','suspendu'=>'danger']; @endphp
                <div class="mb-3">
                    <span class="badge bg-{{ $sc[$apprenant->statut] }}-subtle text-{{ $sc[$apprenant->statut] }} rounded-pill px-3">
                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem;vertical-align:middle"></i>
                        {{ ucfirst($apprenant->statut) }}
                    </span>
                </div>

                {{-- Infos --}}
                <ul class="list-unstyled text-start small text-muted">
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2"></i>{{ $apprenant->user->email }}
                    </li>
                    @if($apprenant->telephone)
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2"></i>{{ $apprenant->telephone }}
                    </li>
                    @endif
                    @if($apprenant->adresse)
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>{{ $apprenant->adresse }}
                    </li>
                    @endif
                    @if($apprenant->niveau_etudes)
                    <li class="mb-2">
                        <i class="bi bi-mortarboard me-2"></i>{{ $apprenant->niveau_etudes }}
                    </li>
                    @endif
                    @if($apprenant->date_naissance)
                    <li class="mb-2">
                        <i class="bi bi-calendar me-2"></i>
                        {{ $apprenant->date_naissance->format('d/m/Y') }}
                        ({{ $apprenant->date_naissance->age }} ans)
                    </li>
                    @endif
                    <li>
                        <i class="bi bi-clock me-2"></i>
                        Inscrit le {{ $apprenant->user->created_at->format('d/m/Y') }}
                    </li>
                </ul>

                <hr>

                {{-- Statistiques --}}
                <div class="row text-center g-0">
                    <div class="col-4 border-end">
                        <div class="fw-bold">{{ $apprenant->inscriptions->count() }}</div>
                        <div class="text-muted" style="font-size:.7rem">Total</div>
                    </div>
                    <div class="col-4 border-end">
                        <div class="fw-bold text-success">
                            {{ $apprenant->inscriptions->where('statut','validee')->count() }}
                        </div>
                        <div class="text-muted" style="font-size:.7rem">Validées</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold text-warning">
                            {{ $apprenant->inscriptions->where('statut','en_attente')->count() }}
                        </div>
                        <div class="text-muted" style="font-size:.7rem">En attente</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Changer le statut --}}
        <div class="card">
            <div class="card-header"><span class="fw-semibold">Changer le statut</span></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.apprenants.update', $apprenant) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="niveau_etudes"  value="{{ $apprenant->niveau_etudes }}">
                    <input type="hidden" name="date_naissance" value="{{ $apprenant->date_naissance?->format('Y-m-d') }}">
                    <input type="hidden" name="telephone"      value="{{ $apprenant->telephone }}">
                    <input type="hidden" name="adresse"        value="{{ $apprenant->adresse }}">
                    <select name="statut" class="form-select form-select-sm mb-2">
                        @foreach(['actif'=>'Actif','inactif'=>'Inactif','suspendu'=>'Suspendu'] as $val => $label)
                            <option value="{{ $val }}" {{ $apprenant->statut === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-check2 me-1"></i>Appliquer
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Colonne droite : inscriptions --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Historique des inscriptions</span>
                <a href="{{ route('admin.inscriptions.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Inscrire
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Formation</th>
                            <th>Session</th>
                            <th>Date</th>
                            <th>Paiement</th>
                            <th>Statut</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($apprenant->inscriptions as $inscription)
                        <tr>
                            <td class="ps-3 align-middle">
                                <div class="fw-semibold small">
                                    {{ $inscription->session->formation->titre }}
                                </div>
                                @php $niv = ['debutant'=>'success','intermediaire'=>'warning','avance'=>'danger']; @endphp
                                <span class="badge bg-{{ $niv[$inscription->session->formation->niveau] }}-subtle
                                             text-{{ $niv[$inscription->session->formation->niveau] }}"
                                      style="font-size:.62rem">
                                    {{ ucfirst($inscription->session->formation->niveau) }}
                                </span>
                            </td>
                            <td class="align-middle small text-muted">
                                <div>{{ $inscription->session->date_debut->format('d/m/Y') }}</div>
                                @if($inscription->session->est_en_ligne)
                                    <span class="badge bg-info-subtle text-info" style="font-size:.62rem">En ligne</span>
                                @elseif($inscription->session->lieu)
                                    <span>{{ $inscription->session->lieu }}</span>
                                @endif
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
                            <td colspan="6" class="text-center text-muted py-4">
                                Cet apprenant n'a aucune inscription.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection