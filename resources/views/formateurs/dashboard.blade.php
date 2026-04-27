@extends('layouts.app')
@section('title', 'Dashboard Formateur')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
@php $formateur = auth()->user()->formateur; @endphp

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">
            Bonjour, {{ auth()->user()->name }} 👋
        </h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            <i class="bi bi-code-slash me-1" style="color:#059669;"></i>
            {{ $formateur->specialite ?? 'Formateur' }}
            @if($formateur->disponibilite)
                <span class="ms-2 d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill"
                      style="background:#d1fae5;color:#059669;font-size:0.7rem;font-weight:600;">
                    <i class="bi bi-check-circle-fill"></i>Disponible
                </span>
            @endif
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3"
         style="background:#f8fafc;border:1px solid #e2e8f0;">
        <i class="bi bi-calendar3" style="color:#059669;font-size:0.85rem;"></i>
        <span style="font-size:0.82rem;font-weight:600;color:#374151;">
            {{ now()->translatedFormat('d F Y') }}
        </span>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4 h-100"
             style="background:linear-gradient(135deg,#059669,#047857);
                    box-shadow:0 4px 15px rgba(5,150,105,.3);">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-calendar3 text-white" style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:2rem;line-height:1;">
                        {{ $formateur->sessions->count() }}
                    </div>
                    <div class="text-white-50 small">Mes sessions</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4 h-100"
             style="background:linear-gradient(135deg,#2563eb,#1d4ed8);
                    box-shadow:0 4px 15px rgba(37,99,235,.3);">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-book-fill text-white" style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:2rem;line-height:1;">
                        {{ $formateur->formations->count() }}
                    </div>
                    <div class="text-white-50 small">Formations</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4 h-100"
             style="background:linear-gradient(135deg,#7c3aed,#6d28d9);
                    box-shadow:0 4px 15px rgba(124,58,237,.3);">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-people-fill text-white" style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:2rem;line-height:1;">
                        {{ $formateur->apprenants()->count() }}
                    </div>
                    <div class="text-white-50 small">Apprenants</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 rounded-4 h-100"
             style="background:linear-gradient(135deg,#d97706,#b45309);
                    box-shadow:0 4px 15px rgba(217,119,6,.3);">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width:48px;height:48px;background:rgba(255,255,255,0.2);">
                    <i class="bi bi-hourglass-split text-white" style="font-size:1.3rem;"></i>
                </div>
                <div>
                    <div class="fw-bold text-white" style="font-size:2rem;line-height:1;">
                        {{ $formateur->sessions()->whereHas('inscriptions', fn($q) => $q->where('statut','en_attente'))->count() }}
                    </div>
                    <div class="text-white-50 small">En attente</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Prochaines sessions --}}
<div class="card border-0 rounded-4 shadow-sm">
    <div class="card-header bg-white border-0 px-4 pt-4 pb-0 rounded-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h6 class="fw-bold mb-0" style="color:#0f172a;">
                    <i class="bi bi-calendar-event-fill me-2" style="color:#059669;"></i>
                    Mes prochaines sessions
                </h6>
                <p class="text-muted mb-0 mt-1" style="font-size:0.72rem;">
                    Sessions planifiées à venir
                </p>
            </div>
            <a href="{{ route('formateur.mes-sessions') }}"
               class="btn btn-sm rounded-pill px-3"
               style="background:#f0fdf4;color:#059669;
                      border:none;font-size:0.75rem;font-weight:600;">
                Voir tout <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th class="ps-4 py-3 text-uppercase fw-semibold"
                            style="font-size:0.68rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:1px solid #f1f5f9;">
                            Formation
                        </th>
                        <th class="py-3 text-uppercase fw-semibold"
                            style="font-size:0.68rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:1px solid #f1f5f9;">
                            Début
                        </th>
                        <th class="py-3 text-uppercase fw-semibold d-none d-md-table-cell"
                            style="font-size:0.68rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:1px solid #f1f5f9;">
                            Lieu
                        </th>
                        <th class="py-3 text-uppercase fw-semibold text-center"
                            style="font-size:0.68rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:1px solid #f1f5f9;">
                            Places
                        </th>
                        <th class="py-3 text-uppercase fw-semibold text-center pe-4"
                            style="font-size:0.68rem;letter-spacing:0.8px;color:#64748b;
                                   border-bottom:1px solid #f1f5f9;">
                            Statut
                        </th>
                    </tr>
                </thead>
                <tbody>
                @forelse($formateur->sessions()->with('formation')->where('date_debut','>=',now())->take(5)->get() as $session)
                    <tr style="border-bottom:1px solid #f8fafc;">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="d-flex align-items-center justify-content-center
                                            rounded-3 flex-shrink-0"
                                     style="width:38px;height:38px;background:#f0fdf4;">
                                    <i class="bi bi-book-fill"
                                       style="color:#059669;font-size:0.95rem;"></i>
                                </div>
                                <div class="fw-semibold" style="font-size:0.85rem;color:#0f172a;">
                                    {{ Str::limit($session->formation->titre, 35) }}
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <span style="font-size:0.82rem;color:#374151;">
                                <i class="bi bi-calendar3 me-1" style="color:#059669;"></i>
                                {{ $session->date_debut->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="py-3 d-none d-md-table-cell">
                            <span class="text-muted" style="font-size:0.82rem;">
                                {{ $session->est_en_ligne ? '🌐 En ligne' : ($session->lieu ?? '—') }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="fw-semibold px-2 py-1 rounded-pill"
                                  style="background:#f1f5f9;color:#374151;font-size:0.75rem;">
                                {{ $session->placesRestantes() }}/{{ $session->capacite_max }}
                            </span>
                        </td>
                        <td class="py-3 text-center pe-4">
                            @php
                                $sc = [
                                    'planifiee' => ['#f1f5f9','#64748b'],
                                    'ouverte'   => ['#d1fae5','#059669'],
                                    'fermee'    => ['#fef3c7','#d97706'],
                                    'annulee'   => ['#fee2e2','#dc2626'],
                                    'terminee'  => ['#eff6ff','#2563eb'],
                                ];
                                $c = $sc[$session->statut] ?? $sc['planifiee'];
                            @endphp
                            <span class="rounded-pill px-3 py-1 fw-semibold"
                                  style="background:{{ $c[0] }};color:{{ $c[1] }};font-size:0.72rem;">
                                {{ ucfirst($session->statut) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-2">
                                <i class="bi bi-calendar-x"
                                   style="font-size:2rem;color:#cbd5e1;"></i>
                                <p class="text-muted small mb-0">
                                    Aucune session à venir
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection