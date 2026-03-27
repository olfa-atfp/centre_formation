@extends('layouts.app')
@section('title', 'Formateurs')

@section('breadcrumb')
    <li class="breadcrumb-item active">Formateurs</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Formateurs</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Nouveau formateur
    </a>
</div>

<div class="row g-3">
    @forelse($formateurs as $formateur)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">

                {{-- En-tête : avatar + nom + disponibilité --}}
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;font-size:1.2rem;color:#fff;font-weight:700">
                        {{ strtoupper(substr($formateur->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <h6 class="fw-bold mb-0 text-truncate">{{ $formateur->user->name }}</h6>
                        <small class="text-muted text-truncate d-block">{{ $formateur->user->email }}</small>
                    </div>
                    <span class="badge rounded-pill {{ $formateur->disponibilite ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} flex-shrink-0">
                        {{ $formateur->disponibilite ? 'Disponible' : 'Indisponible' }}
                    </span>
                </div>

                {{-- Spécialité & expérience --}}
                @if($formateur->specialite)
                <div class="d-flex align-items-center gap-2 mb-1 small text-muted">
                    <i class="bi bi-award"></i>
                    <span>{{ $formateur->specialite }}</span>
                </div>
                @endif

                @if($formateur->experience)
                <div class="d-flex align-items-center gap-2 mb-2 small text-muted">
                    <i class="bi bi-briefcase"></i>
                    <span>{{ $formateur->experience }}</span>
                </div>
                @endif

                @if($formateur->biographie)
                <p class="text-muted small mb-3" style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical">
                    {{ $formateur->biographie }}
                </p>
                @endif

                {{-- Stats --}}
                <div class="d-flex gap-3 mb-3">
                    <div class="text-center">
                        <div class="fw-bold text-primary">{{ $formateur->formations->count() }}</div>
                        <div class="text-muted" style="font-size:.7rem">Formations</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-bold text-success">{{ $formateur->sessions->count() }}</div>
                        <div class="text-muted" style="font-size:.7rem">Sessions</div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('admin.formateurs.show', $formateur) }}"
                       class="btn btn-sm btn-outline-primary flex-grow-1">
                        <i class="bi bi-eye me-1"></i>Voir
                    </a>
                    <a href="{{ route('admin.formateurs.edit', $formateur) }}"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('admin.formateurs.destroy', $formateur) }}"
                          onsubmit="return confirm('Supprimer ce formateur et son compte utilisateur ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-person-badge" style="font-size:3rem"></i>
                <p class="mt-2 mb-3">Aucun formateur enregistré.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i>Créer un formateur
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($formateurs->hasPages())
<div class="d-flex justify-content-center mt-4">
    {{ $formateurs->links() }}
</div>
@endif

@endsection