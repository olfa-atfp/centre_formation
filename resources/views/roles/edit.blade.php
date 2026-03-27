@extends('layouts.app')
@section('title', 'Modifier le rôle')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Rôles</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Modifier le rôle : <span class="text-primary">{{ $role->nom }}</span></span>
        <span class="badge bg-secondary-subtle text-secondary rounded-pill">
            {{ $role->users->count() }} utilisateur(s)
        </span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nom du rôle <span class="text-danger">*</span></label>
                <input type="text" name="nom"
                       class="form-control @error('nom') is-invalid @enderror"
                       value="{{ old('nom', $role->nom) }}"
                       placeholder="Ex: moderateur">
                <div class="form-text">Utilisez des minuscules sans espaces.</div>
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Décrivez les permissions de ce rôle...">{{ old('description', $role->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Avertissement si rôle utilisé --}}
            @if($role->users->count() > 0)
            <div class="alert alert-warning d-flex gap-2 align-items-start py-2 small mb-4">
                <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0"></i>
                <span>
                    Ce rôle est assigné à <strong>{{ $role->users->count() }}</strong> utilisateur(s).
                    Le changement de nom s'appliquera immédiatement à tous.
                </span>
            </div>
            @endif

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2 me-1"></i>Enregistrer
                </button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Annuler</a>
            </div>
        </form>
    </div>
</div>

{{-- Liste des utilisateurs ayant ce rôle --}}
@if($role->users->count() > 0)
<div class="card mt-3">
    <div class="card-header">
        <span class="fw-semibold small">Utilisateurs avec ce rôle</span>
    </div>
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            @foreach($role->users->take(5) as $user)
            <li class="list-group-item d-flex justify-content-between align-items-center small">
                <span class="fw-semibold">{{ $user->name }}</span>
                <span class="text-muted">{{ $user->email }}</span>
            </li>
            @endforeach
            @if($role->users->count() > 5)
            <li class="list-group-item text-center text-muted small py-2">
                + {{ $role->users->count() - 5 }} autre(s)...
            </li>
            @endif
        </ul>
    </div>
</div>
@endif

</div>
</div>
@endsection