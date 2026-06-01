@extends('layouts.app2')

@section('content')
<div class="container py-5 px-3 px-md-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">
            <i class="bi bi-rocket-takeoff-fill text-primary me-2"></i>
            Mes Services & Abonnements
        </h2>
        <p class="text-muted">Gérez vos boosts et votre visibilité en un seul endroit</p>
    </div>
{{-- LOGIQUE D'ALERTE EXPIRATION PROCHE --}}
@php
    $showExpiryAlert = false;
    $expiryMessage = "";

    // Check Pub Swiper
    if($activeAd && now()->diffInHours($activeAd->expires_at, false) <= 48 && now()->diffInHours($activeAd->expires_at, false) > 0) {
        $showExpiryAlert = true;
        $expiryMessage = "Votre publicité Swiper expire dans moins de 48h !";
    } 
    // Check Premium
    elseif($userPremium && now()->diffInHours($userPremium->featured_until, false) <= 48 && now()->diffInHours($userPremium->featured_until, false) > 0) {
        $showExpiryAlert = true;
        $expiryMessage = "Votre Pack Premium expire bientôt. Ne perdez pas votre visibilité !";
    }
@endphp

@if($showExpiryAlert)
    <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center mb-4 animate__animated animate__pulse animate__infinite">
        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
        <div class="flex-grow-1">
            <span class="fw-bold">{{ $expiryMessage }}</span>
        </div>
        <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" onclick="document.getElementById('premium-tab').click()">Renouveler</button>
    </div>
@endif
    <ul class="nav nav-pills nav-fill gap-2 p-1 bg-white border rounded-pill shadow-sm mb-5" id="subscriptionTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold py-3" id="ads-tab" data-bs-toggle="tab" data-bs-target="#ads" type="button" role="tab">
                <i class="bi bi-megaphone-fill me-2"></i> Publicité Swiper
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold py-3" id="premium-tab" data-bs-toggle="tab" data-bs-target="#premium" type="button" role="tab">
                <i class="bi bi-star-fill me-2"></i> Mise en avant
            </button>
        </li>
    </ul>

    <div class="tab-content" id="subscriptionTabsContent">
        
        <div class="tab-pane fade show active" id="ads" role="tabpanel" aria-labelledby="ads-tab">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mx-auto" style="max-width: 800px;">
                <div class="card-header bg-gradient-primary text-white py-4">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-megaphone me-2"></i>Statut Publicité</h5>
                </div>
                <div class="card-body p-4">
                    @if($activeAd)
                        <div class="bg-light rounded-4 p-4 mb-4 border-start border-5 border-primary">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-primary px-3 py-2 mb-2 text-uppercase">{{ $activeAd->plan }}</span>
                                    <h4 class="fw-bold mb-1 text-primary">{{ $activeAd->title }}</h4>
                                </div>
                                <div class="text-end">
                                    <span class="d-block badge bg-white text-dark border shadow-sm">Expire le {{ $activeAd->expires_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            
                            @php
                                $daysLeftAd = now()->diffInDays($activeAd->expires_at, false);
                                $progressAd = max(0, min(100, ($daysLeftAd / 30) * 100));
                            @endphp
                            <label class="small text-muted mb-2 d-block fw-bold">Temps restant</label>
                          <div class="progress mb-3" style="height: 12px; border-radius: 10px;">
    <div class="progress-bar progress-bar-striped progress-bar-animated {{ $daysLeftAd <= 2 ? 'bg-danger' : 'bg-primary' }}" 
         role="progressbar" 
         style="width: {{ $progressAd }}%;">
    </div>
</div>

                            <a href="{{ route('ads.index') }}" class="btn btn-primary rounded-pill w-100 py-3 fw-bold shadow-sm">
                                <i class="bi bi-pencil-square me-2"></i>Modifier ma publicité
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="icon-circle bg-light text-muted mx-auto mb-4">
                                <i class="bi bi-megaphone fs-1"></i>
                            </div>
                            <h5 class="fw-bold">Aucune publicité active</h5>
                            <p class="text-muted mb-4 px-md-5">Affichez votre bannière tout en haut du site pour attirer tous les regards.</p>
                            <a href="{{ route('ads.create') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold">
                                <i class="bi bi-plus-lg me-2"></i>Lancer une publicité
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="premium" role="tabpanel" aria-labelledby="premium-tab">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mx-auto" style="max-width: 800px;">
                <div class="card-header bg-gradient-warning text-dark py-4">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-star-fill me-2"></i>Mises en avant Articles</h5>
                </div>
                <div class="card-body p-4">
                    @if($userPremium)
                        <div class="bg-warning-subtle rounded-4 p-4 mb-4 border border-warning shadow-sm">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-dark text-warning px-3 py-2 mb-2">FULL PACK ACTIF</span>
                                    <h4 class="fw-bold mb-1">Visibilité 100% Boostée</h4>
                                </div>
                                <span class="badge bg-white text-dark border shadow-sm">Jusqu'au {{ $userPremium->featured_until->format('d/m/Y') }}</span>
                            </div>

                            @php
                                $daysLeftPrem = now()->diffInDays($userPremium->featured_until, false);
                                $progressPrem = max(0, min(100, ($daysLeftPrem / 30) * 100));
                            @endphp
<div class="progress mb-3" style="height: 12px; border-radius: 10px;">
    <div class="progress-bar {{ $daysLeftPrem <= 2 ? 'bg-danger' : 'bg-warning' }}" 
         role="progressbar" 
         style="width: {{ $progressPrem }}%;">
    </div>
</div>

                            <a href="{{ route('users.articles', auth()->id()) }}" class="btn btn-dark rounded-pill w-100 py-3 fw-bold">
                                <i class="bi bi-grid-3x3-gap me-2"></i>Voir mes articles boostés
                            </a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <h5 class="fw-bold mb-4">Choisissez votre type de boost :</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card h-100 border rounded-4 hover-lift p-4 bg-light shadow-sm">
                                        <i class="bi bi-file-earmark-post fs-1 text-secondary mb-3"></i>
                                        <h6 class="fw-bold">À l'unité</h6>
                                        <p class="small text-muted">Booster un seul article spécifique en haut de liste.</p>
                                        <span class="h5 fw-bold text-dark">0.99€</span>
                                        <a href="{{ route('users.articles', auth()->id()) }}" class="btn btn-outline-dark rounded-pill btn-sm mt-3 stretched-link">Choisir un article</a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card h-100 border-warning rounded-4 hover-lift p-4 bg-warning-subtle shadow-sm">
                                        <i class="bi bi-stack fs-1 text-warning mb-3"></i>
                                        <h6 class="fw-bold text-dark">Pack Complet</h6>
                                        <p class="small text-muted text-dark">Tous vos articles actuels et futurs sont boostés.</p>
                                        <span class="h5 fw-bold text-dark">2.99€</span>
                                        <form action="{{ route('premium.checkout') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="type" value="user">
                                            <button type="submit" class="btn btn-warning rounded-pill btn-sm mt-3 w-100 fw-bold stretched-link">Tout booster</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Style pour les onglets */
    #subscriptionTabs .nav-link {
        color: #6c757d;
        transition: all 0.3s ease;
    }
    #subscriptionTabs .nav-link.active {
        background-color: #0d6efd;
        color: white;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
    }
    
    /* Onglet spécifique Premium quand il est actif */
    #subscriptionTabs .nav-link#premium-tab.active {
        background-color: #ffc107;
        color: #212529;
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
    }
@keyframes pulse-red {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}
.alert-danger {
    animation: pulse-red 2s infinite;
}
    .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-gradient-primary { background: linear-gradient(135deg, #0d6efd, #0043a4); }
    .bg-gradient-warning { background: linear-gradient(135deg, #ffc107, #ff9800); }

    .hover-lift { transition: transform 0.2s ease; cursor: pointer; }
    .hover-lift:hover { transform: translateY(-5px); }
</style>
@endsection