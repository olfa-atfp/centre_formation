@extends('layouts.app')
@section('title', 'Catalogue des formations')
@section('breadcrumb')
    <li class="breadcrumb-item active">Catalogue</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Catalogue des formations</h4>
</div>

<div class="row g-3">
    @forelse($formations as $formation)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            @if($formation->image_couverture)
                <img src="{{ Storage::url($formation->image_couverture) }}" class="card-img-top" style="height:160px;object-fit:cover">
            @else
                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height:160px">
                    <i class="bi bi-book text-muted" style="font-size:3rem"></i>
                </div>
            @endif
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    @php $niv = ['debutant'=>'success','intermediaire'=>'warning','avance'=>'danger']; @endphp
                    <span class="badge bg-{{ $niv[$formation->niveau] }}-subtle text-{{ $niv[$formation->niveau] }}">
                        {{ ucfirst($formation->niveau) }}
                    </span>
                    <span class="fw-bold text-primary">
                        {{ $formation->tarif ? number_format($formation->tarif,0,',',' ').' TND' : 'Gratuit' }}
                    </span>
                </div>
                <h6 class="fw-bold mb-1">{{ $formation->titre }}</h6>
                <p class="text-muted small flex-grow-1">{{ Str::limit($formation->description, 100) }}</p>
                <div class="d-flex align-items-center gap-3 text-muted small mb-3">
                    @if($formation->duree_totale)
                        <span><i class="bi bi-clock me-1"></i>{{ $formation->duree_totale }}h</span>
                    @endif
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $formation->sessionsActives->count() }} session(s)</span>
                </div>

                {{-- Sessions disponibles --}}
                @if($formation->sessionsActives->isNotEmpty())
                    @foreach($formation->sessionsActives->take(2) as $session)
                    <div class="border rounded p-2 mb-2 small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold">{{ $session->date_debut->format('d/m/Y') }}</span>
                            <span class="text-muted">{{ $session->est_en_ligne ? 'En ligne' : $session->lieu }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">{{ $session->placesRestantes() }} place(s)</span>
                            @php
                                $dejainscrit = auth()->user()->apprenant
                                    ->inscriptions()
                                    ->where('session_id', $session->id)
                                    ->exists();
                            @endphp
                            @if($dejainscrit)
                                <span class="badge bg-success-subtle text-success">Déjà inscrit</span>
                            @elseif($session->estComplete())
                                <span class="badge bg-secondary-subtle text-secondary">Complet</span>
                            @else
                                <form method="POST" action="{{ route('apprenant.inscrire') }}">
                                    @csrf
                                    <input type="hidden" name="session_id" value="{{ $session->id }}">
                                    <button class="btn btn-sm btn-primary">S'inscrire</button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-muted small text-center py-2 bg-light rounded">Aucune session ouverte</div>
                @endif
            </div>
        </div>
    </div>
    @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-book" style="font-size:3rem"></i>
            <p class="mt-2">Aucune formation disponible pour le moment.</p>
        </div>
    @endforelse
</div>

@if($formations->hasPages())
<div class="d-flex justify-content-center mt-4">{{ $formations->links() }}</div>
@endif
@endsection
