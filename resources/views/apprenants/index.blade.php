@extends('layouts.app')
@section('title', 'Apprenants')

@section('breadcrumb')
    <li class="breadcrumb-item active">Apprenants</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Apprenants</h4>
        <p class="text-muted small mb-0">
            <i class="bi bi-people me-1"></i>
            {{ $apprenants->total() }} apprenant(s) enregistré(s)
        </p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-person-plus"></i>
        <span class="d-none d-sm-inline">Nouvel apprenant</span>
    </a>
</div>

{{-- Stats rapides --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-people text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->total() }}
                    </div>
                    <div class="text-white-50 small">Total</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#059669,#047857);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-person-check text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->where('statut','actif')->count() }}
                    </div>
                    <div class="text-white-50 small">Actifs</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#dc2626,#b91c1c);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-person-x text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->where('statut','suspendu')->count() }}
                    </div>
                    <div class="text-white-50 small">Suspendus</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#7c3aed,#6d28d9);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-clipboard-check text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->sum(fn($a) => $a->inscriptions->count()) }}
                    </div>
                    <div class="text-white-50 small">Inscriptions</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tableau --}}
<div class="card border-0 rounded-3 shadow-sm">

    {{-- Toolbar --}}
    <div class="card-header bg-white border-bottom d-flex align-items-center
                justify-content-between gap-3 py-3 px-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-video3 text-primary"></i>
            <span class="fw-semibold">Liste des apprenants</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm" style="width:220px;">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-muted" style="font-size:0.75rem;"></i>
                </span>
                <input type="text" id="searchInput"
                       class="form-control bg-light border-start-0"
                       placeholder="Rechercher..."
                       style="font-size:0.82rem;">
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="apprenantTable">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th class="ps-4 py-3 text-uppercase fw-semibold"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Apprenant
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-md-table-cell"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Niveau / Spécialité
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-lg-table-cell"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Téléphone
                        </th>
                        <th class="py-3 text-uppercase fw-semibold text-center"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Inscriptions
                        </th>
                        <th class="py-3 text-uppercase fw-semibold text-center"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Statut
                        </th>
                        <th class="py-3 text-uppercase fw-semibold text-end pe-4"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                @forelse($apprenants as $apprenant)
                    <tr class="apprenant-row" style="border-bottom:1px solid #f1f5f9;">
                        {{-- Apprenant --}}
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                {{-- Avatar --}}
                                @if($apprenant->photo_profil)
                                    <img src="{{ Storage::url($apprenant->photo_profil) }}"
                                         class="rounded-circle flex-shrink-0"
                                         style="width:40px;height:40px;object-fit:cover;
                                                border:2px solid #e2e8f0;">
                                @else
                                    <div class="rounded-circle fw-bold text-white flex-shrink-0
                                                d-flex align-items-center justify-content-center"
                                         style="width:40px;height:40px;font-size:0.9rem;
                                                background:linear-gradient(135deg,#2563eb,#7c3aed);">
                                        {{ strtoupper(substr($apprenant->user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold text-dark"
                                         style="font-size:0.88rem;">
                                        {{ $apprenant->user->name }}
                                    </div>
                                    <div class="text-muted" style="font-size:0.75rem;">
                                        {{ $apprenant->user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Niveau --}}
                        <td class="py-3 d-none d-md-table-cell">
                            <div class="text-dark small fw-semibold">
                                {{ $apprenant->niveau_etudes ?? '—' }}
                            </div>
                            @if($apprenant->specialite)
                            <div class="text-muted" style="font-size:0.75rem;">
                                <i class="bi bi-code-slash me-1"></i>
                                {{ $apprenant->specialite }}
                            </div>
                            @endif
                        </td>

                        {{-- Téléphone --}}
                        <td class="py-3 d-none d-lg-table-cell">
                            @if($apprenant->telephone)
                                <span class="d-flex align-items-center gap-1 small text-dark">
                                    <i class="bi bi-telephone text-primary"
                                       style="font-size:0.75rem;"></i>
                                    {{ $apprenant->telephone }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>

                        {{-- Inscriptions --}}
                        <td class="py-3 text-center">
                            <span class="badge rounded-pill px-3 py-2"
                                  style="background:rgba(37,99,235,0.1);
                                         color:#2563eb;font-size:0.78rem;font-weight:600;">
                                {{ $apprenant->inscriptions->count() }}
                            </span>
                        </td>

                        {{-- Statut --}}
                        <td class="py-3 text-center">
                            @php
                                $statuts = [
                                    'actif'    => ['bg' => 'rgba(5,150,105,0.1)', 'color' => '#059669', 'icon' => 'bi-check-circle'],
                                    'inactif'  => ['bg' => 'rgba(100,116,139,0.1)', 'color' => '#64748b', 'icon' => 'bi-dash-circle'],
                                    'suspendu' => ['bg' => 'rgba(220,38,38,0.1)', 'color' => '#dc2626', 'icon' => 'bi-x-circle'],
                                ];
                                $s = $statuts[$apprenant->statut];
                            @endphp
                            <span class="d-inline-flex align-items-center gap-1
                                         px-3 py-1 rounded-pill fw-semibold"
                                  style="background:{{ $s['bg'] }};
                                         color:{{ $s['color'] }};
                                         font-size:0.75rem;">
                                <i class="bi {{ $s['icon'] }}"></i>
                                {{ ucfirst($apprenant->statut) }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="py-3 text-end pe-4">
                            <div class="d-flex align-items-center justify-content-end gap-1">
                                <a href="{{ route('admin.apprenants.show', $apprenant) }}"
                                   class="btn btn-sm d-flex align-items-center justify-content-center
                                          rounded-2"
                                   style="width:32px;height:32px;background:rgba(37,99,235,0.08);
                                          border:none;color:#2563eb;"
                                   title="Voir le profil">
                                    <i class="bi bi-eye" style="font-size:0.85rem;"></i>
                                </a>
                                <a href="{{ route('admin.apprenants.edit', $apprenant) }}"
                                   class="btn btn-sm d-flex align-items-center justify-content-center
                                          rounded-2"
                                   style="width:32px;height:32px;background:rgba(245,158,11,0.1);
                                          border:none;color:#d97706;"
                                   title="Modifier">
                                    <i class="bi bi-pencil" style="font-size:0.85rem;"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.apprenants.destroy', $apprenant) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer cet apprenant ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm d-flex align-items-center
                                                   justify-content-center rounded-2"
                                            style="width:32px;height:32px;
                                                   background:rgba(220,38,38,0.08);
                                                   border:none;color:#dc2626;"
                                            title="Supprimer">
                                        <i class="bi bi-trash" style="font-size:0.85rem;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center
                                            rounded-circle"
                                     style="width:64px;height:64px;
                                            background:rgba(37,99,235,0.08);">
                                    <i class="bi bi-person-video3"
                                       style="font-size:1.8rem;color:#2563eb;"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark mb-1">
                                        Aucun apprenant enregistré
                                    </div>
                                    <div class="text-muted small mb-3">
                                        Commencez par créer un premier apprenant
                                    </div>
                                    <a href="{{ route('admin.users.create') }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-person-plus me-1"></i>
                                        Créer un apprenant
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($apprenants->hasPages())
    <div class="card-footer bg-white border-top d-flex align-items-center
                justify-content-between px-4 py-3">
        <div class="text-muted small">
            Affichage de {{ $apprenants->firstItem() }} à {{ $apprenants->lastItem() }}
            sur {{ $apprenants->total() }} apprenants
        </div>
        {{ $apprenants->links() }}
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    // Recherche côté client
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.apprenant-row').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>
@endpush