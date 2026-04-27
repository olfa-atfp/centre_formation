@extends('layouts.app')
@section('title', 'Mes inscriptions')
@section('breadcrumb')
    <li class="breadcrumb-item active">Mes inscriptions</li>
@endsection

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Mes inscriptions</h4>
        <p class="text-muted small mb-0">
            <i class="bi bi-clipboard-check me-1"></i>
            {{ $inscriptions->total() }} inscription(s) au total
        </p>
    </div>
    <a href="{{ route('apprenant.catalogue') }}"
       class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-book"></i>
        <span class="d-none d-sm-inline">Parcourir le catalogue</span>
    </a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#2563eb,#1d4ed8);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-clipboard-check text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $inscriptions->total() }}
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
                    <i class="bi bi-check-circle text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $inscriptions->where('statut','validee')->count() }}
                    </div>
                    <div class="text-white-50 small">Validées</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 rounded-3 h-100"
             style="background:linear-gradient(135deg,#d97706,#b45309);">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:44px;height:44px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-hourglass-split text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $inscriptions->where('statut','en_attente')->count() }}
                    </div>
                    <div class="text-white-50 small">En attente</div>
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
                    <i class="bi bi-x-circle text-white" style="font-size:1.2rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:1.5rem;line-height:1;">
                        {{ $inscriptions->whereIn('statut',['annulee','refusee'])->count() }}
                    </div>
                    <div class="text-white-50 small">Annulées</div>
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
            <i class="bi bi-list-check text-primary"></i>
            <span class="fw-semibold">Liste de mes inscriptions</span>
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
            <table class="table table-hover align-middle mb-0" id="inscriptionTable">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th class="ps-4 py-3 text-uppercase fw-semibold"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Formation
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-md-table-cell"
                            style="font-size:0.72rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:2px solid #e2e8f0;">
                            Session
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-lg-table-cell"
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
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                @forelse($inscriptions as $insc)
                    <tr class="inscription-row" style="border-bottom:1px solid #f1f5f9;">

                        {{-- Formation --}}
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center
                                            rounded-3 flex-shrink-0"
                                     style="width:40px;height:40px;
                                            background:rgba(37,99,235,0.08);
                                            border:1px solid rgba(37,99,235,0.15);">
                                    <i class="bi bi-book" style="color:#2563eb;font-size:1rem;"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark"
                                         style="font-size:0.88rem;">
                                        {{ $insc->session->formation->titre }}
                                    </div>
                                    <div class="text-muted" style="font-size:0.75rem;">
                                        <i class="bi bi-calendar2 me-1"></i>
                                        Inscrit le {{ $insc->date_inscription
                                            ? \Carbon\Carbon::parse($insc->date_inscription)->format('d/m/Y')
                                            : '—' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Session --}}
                        <td class="py-3 d-none d-md-table-cell">
                            <div class="text-dark small fw-semibold">
                                <i class="bi bi-calendar-event me-1 text-primary"></i>
                                {{ $insc->session->date_debut->format('d/m/Y') }}
                            </div>
                            <div class="text-muted" style="font-size:0.75rem;margin-top:2px;">
                                @if($insc->session->est_en_ligne)
                                    <i class="bi bi-globe me-1"></i>En ligne
                                @else
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $insc->session->lieu ?? 'CFPTI Tozeur' }}
                                @endif
                            </div>
                        </td>

                        {{-- Paiement --}}
                        <td class="py-3 d-none d-lg-table-cell">
                            <div class="d-flex flex-column gap-1">
                                @if($insc->est_payee)
                                    <span class="d-inline-flex align-items-center gap-1
                                                 px-2 py-1 rounded-pill fw-semibold"
                                          style="background:rgba(5,150,105,0.1);
                                                 color:#059669;font-size:0.72rem;
                                                 width:fit-content;">
                                        <i class="bi bi-check-circle-fill"></i>Payé
                                    </span>
                                @else
                                    <span class="d-inline-flex align-items-center gap-1
                                                 px-2 py-1 rounded-pill fw-semibold"
                                          style="background:rgba(217,119,6,0.1);
                                                 color:#d97706;font-size:0.72rem;
                                                 width:fit-content;">
                                        <i class="bi bi-clock"></i>Non payé
                                    </span>
                                @endif
                                @if($insc->mode_paiement)
                                <div class="text-muted" style="font-size:0.72rem;">
                                    {{ $insc->mode_paiement }}
                                </div>
                                @endif
                            </div>
                        </td>

                        {{-- Statut --}}
                        <td class="py-3 text-center">
                            @php
                                $statuts = [
                                    'en_attente' => ['bg' => 'rgba(217,119,6,0.1)',  'color' => '#d97706', 'icon' => 'bi-hourglass-split'],
                                    'validee'    => ['bg' => 'rgba(5,150,105,0.1)',  'color' => '#059669', 'icon' => 'bi-check-circle'],
                                    'annulee'    => ['bg' => 'rgba(100,116,139,0.1)','color' => '#64748b', 'icon' => 'bi-dash-circle'],
                                    'refusee'    => ['bg' => 'rgba(220,38,38,0.1)',  'color' => '#dc2626', 'icon' => 'bi-x-circle'],
                                ];
                                $s = $statuts[$insc->statut] ?? $statuts['annulee'];
                            @endphp
                            <span class="d-inline-flex align-items-center gap-1
                                         px-3 py-1 rounded-pill fw-semibold"
                                  style="background:{{ $s['bg'] }};
                                         color:{{ $s['color'] }};
                                         font-size:0.75rem;">
                                <i class="bi {{ $s['icon'] }}"></i>
                                {{ ucfirst(str_replace('_',' ',$insc->statut)) }}
                            </span>
                        </td>

                        {{-- Action --}}
                        <td class="py-3 text-end pe-4">
                            @if($insc->statut === 'en_attente')
                                <form method="POST"
                                      action="{{ route('apprenant.inscriptions.annuler', $insc) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Annuler cette inscription ?')">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            class="btn btn-sm d-flex align-items-center gap-1
                                                   rounded-2 ms-auto"
                                            style="background:rgba(220,38,38,0.08);
                                                   border:1px solid rgba(220,38,38,0.2);
                                                   color:#dc2626;font-size:0.78rem;
                                                   padding:6px 12px;">
                                        <i class="bi bi-x-circle"></i>
                                        Annuler
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center
                                            rounded-circle"
                                     style="width:64px;height:64px;
                                            background:rgba(37,99,235,0.08);">
                                    <i class="bi bi-clipboard-x"
                                       style="font-size:1.8rem;color:#2563eb;"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark mb-1">
                                        Aucune inscription pour le moment
                                    </div>
                                    <div class="text-muted small mb-3">
                                        Parcourez le catalogue pour vous inscrire à une formation
                                    </div>
                                    <a href="{{ route('apprenant.catalogue') }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-book me-1"></i>
                                        Parcourir le catalogue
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
    @if($inscriptions->hasPages())
    <div class="card-footer bg-white border-top d-flex align-items-center
                justify-content-between px-4 py-3">
        <div class="text-muted small">
            Affichage de {{ $inscriptions->firstItem() }} à {{ $inscriptions->lastItem() }}
            sur {{ $inscriptions->total() }} inscriptions
        </div>
        {{ $inscriptions->links() }}
    </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.inscription-row').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
        });
    });
</script>
@endpush