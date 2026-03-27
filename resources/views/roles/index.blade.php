@extends('layouts.app')
@section('title', 'Rôles')
@section('breadcrumb')
    <li class="breadcrumb-item active">Rôles</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gestion des rôles</h4>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nouveau rôle
    </a>
</div>
<div class="row g-3">
    @forelse($roles as $role)
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0 text-capitalize">{{ $role->nom }}</h6>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">{{ $role->users_count }} user(s)</span>
                </div>
                <p class="text-muted small mb-3">{{ $role->description ?? 'Aucune description.' }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Modifier
                    </a>
                    @if($role->users_count == 0)
                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                          onsubmit="return confirm('Supprimer ce rôle ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Supprimer</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12 text-center text-muted py-5">Aucun rôle trouvé.</div>
    @endforelse
</div>
@endsection
