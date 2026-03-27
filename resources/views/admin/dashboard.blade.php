@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Tableau de bord</h4>
        <small class="text-muted">Bienvenue, {{ auth()->user()->name }}</small>
    </div>
    <span class="text-muted small">{{ now()->format('d/m/Y') }}</span>
</div>

{{-- Statistiques --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ \App\Models\User::count() }}</div>
                    <div class="text-muted small">Utilisateurs</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-book-fill"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ \App\Models\Formation::count() }}</div>
                    <div class="text-muted small">Formations</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-calendar3"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ \App\Models\SessionFormation::where('statut','ouverte')->count() }}</div>
                    <div class="text-muted small">Sessions ouvertes</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-info-subtle text-info"><i class="bi bi-clipboard-check-fill"></i></div>
                <div>
                    <div class="fw-bold fs-4">{{ \App\Models\Inscription::where('statut','en_attente')->count() }}</div>
                    <div class="text-muted small">Inscriptions en attente</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Derniers utilisateurs --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Derniers utilisateurs</span>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr>
                        <th class="ps-3">Nom</th><th>Email</th><th>Rôle</th><th>Inscrit le</th>
                    </tr></thead>
                    <tbody>
                    @foreach(\App\Models\User::with('role')->latest()->take(5)->get() as $user)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $user->name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @php $colors = ['administrateur'=>'danger','formateur'=>'success','apprenant'=>'primary']; @endphp
                                <span class="badge bg-{{ $colors[$user->role->nom] ?? 'secondary' }}-subtle text-{{ $colors[$user->role->nom] ?? 'secondary' }}">
                                    {{ $user->role->nom }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Accès rapides --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><span class="fw-semibold">Accès rapides</span></div>
            <div class="card-body d-flex flex-column gap-2">
                <a href="{{ route('admin.formations.create') }}" class="btn btn-outline-primary text-start">
                    <i class="bi bi-plus-circle me-2"></i>Nouvelle formation
                </a>
                <a href="{{ route('admin.sessions.create') }}" class="btn btn-outline-success text-start">
                    <i class="bi bi-plus-circle me-2"></i>Nouvelle session
                </a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-outline-secondary text-start">
                    <i class="bi bi-person-plus me-2"></i>Nouvel utilisateur
                </a>
                <a href="{{ route('admin.inscriptions.index') }}" class="btn btn-outline-warning text-start">
                    <i class="bi bi-clipboard-check me-2"></i>Gérer les inscriptions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
