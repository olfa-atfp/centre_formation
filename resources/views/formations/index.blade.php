@extends('layouts.app')
@section('title', 'Formations')
@section('breadcrumb')
    <li class="breadcrumb-item active">Formations</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Formations</h4>
    <a href="{{ route('admin.formations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle formation
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Titre</th>
                <th>Niveau</th>
                <th>Durée</th>
                <th>Tarif</th>
                <th>Sessions</th>
                <th class="text-end pe-3">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($formations as $formation)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $formation->titre }}</td>
                    <td>
                        @php $niv = ['debutant'=>'success','intermediaire'=>'warning','avance'=>'danger']; @endphp
                        <span class="badge bg-{{ $niv[$formation->niveau] }}-subtle text-{{ $niv[$formation->niveau] }}">
                            {{ ucfirst($formation->niveau) }}
                        </span>
                    </td>
                    <td class="text-muted">{{ $formation->duree_totale ?? '—' }}h</td>
                    <td class="text-muted">{{ $formation->tarif ? number_format($formation->tarif, 0, ',', ' ').' TND' : 'Gratuit' }}</td>
                    <td><span class="badge bg-info-subtle text-info">{{ $formation->sessions_count }}</span></td>
                    <td class="text-end pe-3">
                        <a href="{{ route('admin.formations.show', $formation) }}" class="btn btn-sm btn-light me-1"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.formations.edit', $formation) }}" class="btn btn-sm btn-light me-1"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.formations.destroy', $formation) }}" class="d-inline"
                              onsubmit="return confirm('Supprimer cette formation ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune formation.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($formations->hasPages())
    <div class="card-footer bg-white">{{ $formations->links() }}</div>
    @endif
</div>
@endsection
