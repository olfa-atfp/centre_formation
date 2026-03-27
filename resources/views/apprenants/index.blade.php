@extends('layouts.app')
@section('title', 'Apprenants')

@section('breadcrumb')
    <li class="breadcrumb-item active">Apprenants</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Apprenants</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Nouvel apprenant
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">Apprenant</th>
                    <th>Niveau d'études</th>
                    <th>Téléphone</th>
                    <th>Inscriptions</th>
                    <th>Statut</th>
                    <th class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($apprenants as $apprenant)
                <tr>
                    <td class="ps-3">
                        <div class="d-flex align-items-center gap-2">
                            {{-- Avatar initiale --}}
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
                    <td class="text-muted small align-middle">
                        {{ $apprenant->niveau_etudes ?? '—' }}
                    </td>
                    <td class="text-muted small align-middle">
                        {{ $apprenant->telephone ?? '—' }}
                    </td>
                    <td class="align-middle">
                        <span class="badge bg-info-subtle text-info">
                            {{ $apprenant->inscriptions->count() }}
                        </span>
                    </td>
                    <td class="align-middle">
                        @php
                            $sc = ['actif' => 'success', 'inactif' => 'secondary', 'suspendu' => 'danger'];
                        @endphp
                        <span class="badge bg-{{ $sc[$apprenant->statut] }}-subtle text-{{ $sc[$apprenant->statut] }} rounded-pill">
                            {{ ucfirst($apprenant->statut) }}
                        </span>
                    </td>
                    <td class="text-end pe-3 align-middle">
                        <a href="{{ route('admin.apprenants.show', $apprenant) }}"
                           class="btn btn-sm btn-light me-1" title="Voir">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.apprenants.edit', $apprenant) }}"
                           class="btn btn-sm btn-light me-1" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST"
                              action="{{ route('admin.apprenants.destroy', $apprenant) }}"
                              class="d-inline"
                              onsubmit="return confirm('Supprimer cet apprenant et son compte utilisateur ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-person-video3 d-block mb-2" style="font-size:2rem"></i>
                        Aucun apprenant enregistré.
                        <div class="mt-2">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-person-plus me-1"></i>Créer un apprenant
                            </a>
                        </div>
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