@extends('layouts.app2')

@section('title', 'Mes transactions réalisées')
@section('page-title', 'Mes transactions réalisées')

@section('content')
<div class="container-fluid px-3 px-md-4 py-5">
    <h1 class="display-6 fw-bold mb-5 text-center text-primary d-flex align-items-center justify-content-center gap-3">
        <i class="bi bi-clock-history"></i> Mes transactions réalisées
    </h1>

    {{-- Onglets principaux --}}
    <ul class="nav nav-tabs justify-content-center mb-4 border-bottom-0" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'all' ? 'active fw-bold border-bottom border-primary border-3' : 'text-muted' }}" 
               href="{{ route('history.index', ['tab' => 'all', 'subfilter' => $subfilter]) }}">
                <i class="bi bi-grid-fill me-2"></i>Tout
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'dons' ? 'active fw-bold border-bottom border-primary border-3' : 'text-muted' }}" 
               href="{{ route('history.index', ['tab' => 'dons', 'subfilter' => $subfilter]) }}">
                <i class="bi bi-gift-fill me-2"></i>Dons
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'echanges' ? 'active fw-bold border-bottom border-primary border-3' : 'text-muted' }}" 
               href="{{ route('history.index', ['tab' => 'echanges', 'subfilter' => $subfilter]) }}">
                <i class="bi bi-arrow-left-right me-2"></i>Échanges
            </a>
        </li>
    </ul>

    {{-- Sous-filtres --}}
    <div class="text-center mb-5">
        <div class="btn-group shadow-sm bg-white p-1 rounded-pill" role="group">
            <a href="{{ route('history.index', ['tab' => $tab, 'subfilter' => 'all']) }}" 
               class="btn rounded-pill px-4 {{ $subfilter === 'all' ? 'btn-primary' : 'btn-light text-muted' }}">Tout</a>
            <a href="{{ route('history.index', ['tab' => $tab, 'subfilter' => 'given']) }}" 
               class="btn rounded-pill px-4 {{ $subfilter === 'given' ? 'btn-success' : 'btn-light text-muted' }}">Donné / Envoyé</a>
            <a href="{{ route('history.index', ['tab' => $tab, 'subfilter' => 'received']) }}" 
               class="btn rounded-pill px-4 {{ $subfilter === 'received' ? 'btn-info' : 'btn-light text-muted' }}">Reçu</a>
        </div>
    </div>

    @if($history->isEmpty())
        <div class="text-center py-5">
            <div class="bg-light rounded-4 p-5 shadow-sm mx-auto" style="max-width: 500px;">
                <i class="bi bi-inbox display-1 text-muted opacity-50 mb-4"></i>
                <h4 class="text-muted fw-medium mb-3">Aucun historique trouvé</h4>
                <p class="text-muted mb-4">Dès qu'une transaction sera finalisée, elle apparaîtra ici.</p>
                <a href="{{ route('donations.index') }}" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                    <i class="bi bi-search me-2"></i> Parcourir les annonces
                </a>
            </div>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-3">
            @foreach($history as $item)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition-all">
                        {{-- Image de l'article principal --}}
                        <div class="position-relative" style="height: 140px;">
                            @if($item->photos && $item->photos->isNotEmpty())
                                <img src="{{ $item->photos->first()->url }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->name }}">
                            @else
                                <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                    <i class="bi {{ $item->type == 'don' ? 'bi-gift' : 'bi-arrow-left-right' }} fs-2 opacity-25"></i>
                                </div>
                            @endif
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge {{ $item->type == 'don' ? 'bg-success' : 'bg-primary' }} rounded-pill shadow-sm small">
                                    {{ $item->type == 'don' ? 'DON' : 'ÉCHANGE' }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-3 d-flex flex-column">
                            {{-- Nom de l'article de l'annonce --}}
                            <h6 class="fw-bold mb-2 text-dark text-truncate" title="{{ $item->name }}">
                                {{ $item->name }}
                            </h6>

                    @if($item->type === 'echange')
    @php
        $offre = $item->acceptedOffre;
        $isCreator = $item->user_id == Auth::id();
        $receivedName = $item->article_recu_name ?? 'Article reçu';
        $partnerName = $item->partner_name ?? 'Anonyme';
        $givenName = $isCreator ? "Cet article" : ($offre->echangePropose?->name ?? $offre->description_propose_hors_bdd ?? 'Mon article');
    @endphp

<div class="received-item-box bg-light rounded-3 p-2 mb-2 border-start border-primary border-3">
        <div class="mb-1">
            <small class="text-muted d-block" style="font-size: 0.6rem;">VOUS AVEZ REÇU :</small>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-arrow-down-left text-success small"></i>
                <span class="fw-medium small text-truncate" title="{{ $receivedName }}">{{ $receivedName }}</span>
            </div>
        </div>

{{-- Photos de l'article reçu (uniquement pour le propriétaire car il reçoit un article externe) --}}
        @if($isCreator && $offre)
            @if($item->is_hors_bdd && !empty($offre->photos_propose_hors_bdd))
                <div class="mt-2">
                    <img src="{{ Storage::url($offre->photos_propose_hors_bdd[0]) }}" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                </div>
            @elseif(!$item->is_hors_bdd && $offre->echangePropose?->photos?->isNotEmpty())
                <div class="mt-2">
                    <img src="{{ $offre->echangePropose->photos->first()->url }}" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                </div>
            @endif
        @endif

    {{-- Section "CONTRE (DONNÉ)" avec image si hors BDD --}}
    <div class="mt-3 pt-2 border-top">
        <small class="text-muted d-block" style="font-size: 0.6rem;">CONTRE (VOUS AVEZ DONNÉ) :</small>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-arrow-up-right text-danger small"></i>
            <span class="fw-medium small text-truncate">{{ $givenName }}</span>
        </div>

        {{-- Si l'article donné est hors BDD, on affiche sa première photo --}}
        @if(!$isCreator && $offre->photos_propose_hors_bdd && count($offre->photos_propose_hors_bdd) > 0)
            <div class="mt-2">
                <img src="{{ Storage::url($offre->photos_propose_hors_bdd[0]) }}"
                     class="rounded shadow-sm"
                     style="width: 60px; height: 60px; object-fit: cover;">
            </div>
        @endif
    </div>
</div>
                                <small class="text-muted mb-2 d-block">Avec <strong>{{ $partnerName ?? 'Anonyme' }}</strong></small>

                            @else {{-- Cas des DONS --}}
                                @php
                                    $isDonor = $item->user_id == Auth::id();
                                    $partner = $isDonor ? $item->acceptedReservationRequest?->user?->name : $item->user?->name;
                                @endphp
                                <p class="text-muted mb-2 flex-grow-1" style="font-size: 0.75rem;">
                                    {{ $isDonor ? 'Donné à' : 'Reçu de' }} <strong>{{ $partner ?? 'Anonyme' }}</strong>
                                </p>
                            @endif

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                    <span class="text-truncate"><i class="bi bi-geo-alt me-1"></i>{{ $item->city?->name }}</span>
                                    <span class="text-nowrap ms-1">{{ \Carbon\Carbon::parse($item->completed_at ?? $item->created_at)->format('d/m/y') }}</span>
                                </div>
                                <a href="{{ $item->type == 'don' ? route('donations.show', $item->id) : route('donations.show', $item->id) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-bold">Détails</a>
                            </div>
                        </div>

                        <div class="card-footer bg-light border-0 text-center py-1">
                            <small class="text-success fw-bold" style="font-size: 0.65rem;">
                                <i class="bi bi-check-circle-fill"></i> FINALISÉ
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $history->links('vendor.pagination.bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }
    .nav-tabs .nav-link {
        border-radius: 0.5rem 0.5rem 0 0;
        font-weight: 600;
        transition: all 0.2s;
    }
    .nav-tabs .nav-link.active {
        background-color: #fff;
        border-bottom: 3px solid #0d6efd !important;
        color: #0d6efd !important;
    }
    .card { transition: all 0.3s ease; }
    .received-item-box {
        border-left: 4px solid #0d6efd;
    }
</style>
@endpush