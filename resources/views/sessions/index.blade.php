@extends('layouts.app')
@section('title', 'Sessions')
@section('breadcrumb')
    <li class="breadcrumb-item active">Sessions</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Sessions de formation</h4>
    <a href="{{ route('admin.sessions.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle session
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Formation</th>
                <th>Dates</th>
                <th>Lieu</th>
                <th>Places</th>
                <th>Statut</th>
                <th class="text-end pe-3">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($sessions as $session)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $session->formation->titre }}</td>
                    <td class="text-muted small">
                        {{ $session->date_debut->format('d/m/Y') }} → {{ $session->date_fin->format('d/m/Y') }}
                    </td>
                    <td class="text-muted">{{ $session->est_en_ligne ? 'En ligne' : ($session->lieu ?? '—') }}</td>
                    <td>
                        <span class="badge bg-secondary-subtle text-secondary">
                            {{ $session->placesRestantes() }} / {{ $session->capacite_max }}
                        </span>
                    </td>
                    <td>
                        @php $sc = ['planifiee'=>'secondary','ouverte'=>'success','fermee'=>'warning','annulee'=>'danger','terminee'=>'dark']; @endphp
                        <span class="badge bg-{{ $sc[$session->statut] }}-subtle text-{{ $sc[$session->statut] }}">
                            {{ ucfirst($session->statut) }}
                        </span>
                    </td>
                    <td class="text-end pe-3">
                        @if($session->statut === 'planifiee')
                            <form method="POST" action="{{ route('admin.sessions.ouvrir', $session) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success me-1" title="Ouvrir"><i class="bi bi-unlock"></i></button>
                            </form>
                        @elseif($session->statut === 'ouverte')
                            <form method="POST" action="{{ route('admin.sessions.fermer', $session) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-warning me-1" title="Fermer"><i class="bi bi-lock"></i></button>
                            </form>
                        @endif
                        <a href="{{ route('admin.sessions.edit', $session) }}" class="btn btn-sm btn-light me-1"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}" class="d-inline"
                              onsubmit="return confirm('Supprimer cette session ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune session.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($sessions->hasPages())
    <div class="card-footer bg-white">{{ $sessions->links() }}</div>
    @endif
</div>
@endsection
