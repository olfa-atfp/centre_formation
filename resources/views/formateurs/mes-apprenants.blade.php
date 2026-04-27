@extends('layouts.app')
@section('title', 'Mes apprenants')

@section('breadcrumb')
    <li class="breadcrumb-item active">Mes apprenants</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">Mes apprenants</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Apprenants inscrits dans vos sessions de formation
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
         style="background:#f8fafc;border:1px solid #e2e8f0;">
        <i class="bi bi-people-fill" style="color:#2563eb;font-size:0.85rem;"></i>
        <span style="font-size:0.82rem;font-weight:600;color:#374151;">
            {{ $apprenants->total() }} apprenant(s)
        </span>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-people-fill text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->total() }}
                    </div>
                    <div class="text-white-50 small">Total apprenants</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#059669,#047857);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-check-circle-fill text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->sum(fn($a) => $a->inscriptions->where('statut','validee')->count()) }}
                    </div>
                    <div class="text-white-50 small">Validées</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#d97706,#b45309);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-hourglass-split text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->sum(fn($a) => $a->inscriptions->where('statut','en_attente')->count()) }}
                    </div>
                    <div class="text-white-50 small">En attente</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#7c3aed,#6d28d9);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-cash-coin text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $apprenants->sum(fn($a) => $a->inscriptions->where('est_payee',true)->count()) }}
                    </div>
                    <div class="text-white-50 small">Payées</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tableau --}}
<div class="card border-0 rounded-4 shadow-sm">

    {{-- Toolbar --}}
    <div class="card-header bg-white border-0 px-4 pt-4 pb-3 d-flex align-items-center
                justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people-fill text-primary"></i>
            <span class="fw-semibold" style="color:#0f172a;">Liste des apprenants</span>
        </div>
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
                        <th class="py-3 text-uppercase fw-semibold"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Formation / Session
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-lg-table-cell"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Date inscription
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-md-table-cell"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Paiement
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
                    @foreach($apprenant->inscriptions as $inscription)
                    <tr class="apprenant-row" style="border-bottom:1px solid #f1f5f9;">

                        {{-- Apprenant --}}
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle fw-bold text-white flex-shrink-0
                                            d-flex align-items-center justify-content-center"
                                     style="width:38px;height:38px;font-size:0.88rem;
                                            background:linear-gradient(135deg,#2563eb,#7c3aed);">
                                    {{ strtoupper(substr($apprenant->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold"
                                         style="font-size:0.85rem;color:#0f172a;">
                                        {{ $apprenant->user->name }}
                                    </div>
                                    <div class="text-muted" style="font-size:0.72rem;">
                                        {{ $apprenant->user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Formation / Session --}}
                        <td class="py-3">
                            <div class="fw-semibold"
                                 style="font-size:0.85rem;color:#0f172a;">
                                {{ Str::limit($inscription->session->formation->titre, 30) }}
                            </div>
                            <div class="text-muted d-flex align-items-center gap-1 mt-1"
                                 style="font-size:0.72rem;">
                                <i class="bi bi-calendar3"></i>
                                {{ $inscription->session->date_debut->format('d/m/Y') }}
                                @if($inscription->session->est_en_ligne)
                                    <span class="ms-1 px-2 py-0 rounded-pill"
                                          style="background:#eff6ff;color:#2563eb;
                                                 font-size:0.65rem;font-weight:600;">
                                        🌐 En ligne
                                    </span>
                                @elseif($inscription->session->lieu)
                                    <span class="ms-1">· {{ $inscription->session->lieu }}</span>
                                @endif
                            </div>
                        </td>

                        {{-- Date inscription --}}
                        <td class="py-3 d-none d-lg-table-cell">
                            <span class="text-muted" style="font-size:0.82rem;">
                                <i class="bi bi-calendar2-check me-1"></i>
                                {{ $inscription->date_inscription
                                    ? \Carbon\Carbon::parse($inscription->date_inscription)->format('d/m/Y')
                                    : '—' }}
                            </span>
                        </td>

                        {{-- Paiement --}}
                        <td class="py-3 d-none d-md-table-cell">
                            @if($inscription->est_payee)
                                <span class="d-inline-flex align-items-center gap-1
                                             px-2 py-1 rounded-pill fw-semibold"
                                      style="background:#d1fae5;color:#059669;font-size:0.72rem;">
                                    <i class="bi bi-check-circle-fill"></i>Payé
                                </span>
                            @else
                                <span class="d-inline-flex align-items-center gap-1
                                             px-2 py-1 rounded-pill fw-semibold"
                                      style="background:#fef3c7;color:#d97706;font-size:0.72rem;">
                                    <i class="bi bi-clock"></i>Non payé
                                </span>
                            @endif
                        </td>

                        {{-- Statut --}}
                        <td class="py-3 text-center">
                            @php
                                $statuts = [
                                    'en_attente' => ['#fef3c7','#d97706','bi-hourglass-split'],
                                    'validee'    => ['#d1fae5','#059669','bi-check-circle-fill'],
                                    'annulee'    => ['#f1f5f9','#64748b','bi-dash-circle'],
                                    'refusee'    => ['#fee2e2','#dc2626','bi-x-circle-fill'],
                                ];
                                $s = $statuts[$inscription->statut] ?? $statuts['annulee'];
                            @endphp
                            <span class="d-inline-flex align-items-center gap-1
                                         px-3 py-1 rounded-pill fw-semibold"
                                  style="background:{{ $s[0] }};color:{{ $s[1] }};
                                         font-size:0.72rem;">
                                <i class="bi {{ $s[2] }}"></i>
                                {{ ucfirst(str_replace('_',' ',$inscription->statut)) }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="py-3 text-end pe-4">
                            @if($inscription->statut === 'en_attente')
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <form method="POST"
                                          action="{{ route('formateur.inscriptions.valider', $inscription) }}"
                                          class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm d-flex align-items-center
                                                       justify-content-center rounded-2"
                                                style="width:32px;height:32px;
                                                       background:#d1fae5;border:none;
                                                       color:#059669;"
                                                title="Valider">
                                            <i class="bi bi-check-lg"
                                               style="font-size:0.85rem;"></i>
                                        </button>
                                    </form>
                                    <form method="POST"
                                          action="{{ route('formateur.inscriptions.refuser', $inscription) }}"
                                          class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="btn btn-sm d-flex align-items-center
                                                       justify-content-center rounded-2"
                                                style="width:32px;height:32px;
                                                       background:#fee2e2;border:none;
                                                       color:#dc2626;"
                                                title="Refuser">
                                            <i class="bi bi-x-lg"
                                               style="font-size:0.85rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center
                                            rounded-circle"
                                     style="width:64px;height:64px;background:#eff6ff;">
                                    <i class="bi bi-people"
                                       style="font-size:1.8rem;color:#2563eb;"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1" style="color:#0f172a;">
                                        Aucun apprenant inscrit
                                    </div>
                                    <p class="text-muted small mb-0">
                                        Aucun apprenant n'est inscrit dans vos sessions pour le moment.
                                    </p>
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
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.apprenant-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
        });
    });
</script>
@endpush