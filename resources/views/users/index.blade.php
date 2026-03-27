{{-- ════════════════════════════════════════════════
    resources/views/users/index.blade.php
════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('breadcrumb')
    <li class="breadcrumb-item active">Utilisateurs</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Utilisateurs</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Nouvel utilisateur
    </a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr>
                <th class="ps-3">Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Inscription</th>
                <th class="text-end pe-3">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td class="ps-3 fw-semibold">{{ $user->name }}</td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        @php $colors = ['administrateur'=>'danger','formateur'=>'success','apprenant'=>'primary']; @endphp
                        <span class="badge bg-{{ $colors[$user->role->nom] ?? 'secondary' }}-subtle text-{{ $colors[$user->role->nom] ?? 'secondary' }} rounded-pill">
                            {{ $user->role->nom }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                    <td class="text-end pe-3">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-light me-1"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-light me-1"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                              onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer bg-white border-top-0">{{ $users->links() }}</div>
    @endif
</div>
@endsection
