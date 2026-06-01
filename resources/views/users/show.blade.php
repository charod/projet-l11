@extends('layouts.app2')

@section('content')
<div class="container py-4">
    
    {{-- Section Profil, ancienneté et badges --}}
    <div class="d-flex align-items-center mb-4">
        @auth
          <a href="{{ route('users.select', ['id' => auth()->user()->id]) }}" class="d-flex align-items-center text-decoration-none text-gray-900">
            <div class="me-3">
                <img class="img-profile rounded-circle border" 
                     src="{{ auth()->user()->avatar ? asset('storage/avatars/'.auth()->user()->avatar) : asset('img/undraw_profile.svg') }}" 
                     alt="Photo de profil" 
                     style="width: 80px; height: 80px; object-fit: cover;">
            </div>
        </a>
            <div>
                <h1 class="h4 text-gray-900 mb-0">
                    Bonjour, <span class="text-primary">{{ auth()->user()->name }}</span>
                    {{-- Affichage du badge de vérification KYC --}}
                    @if (auth()->user()->is_kyc_verified)
                        <span class="badge bg-success" title="Compte vérifié">
                            <i class="bi bi-patch-check-fill"></i> Vérifié
                        </span>
                    @endif
                </h1>
            @php
    $premium = auth()->user()->userPremium;
    $isPremiumActive = $premium && $premium->is_featured && $premium->featured_until && $premium->featured_until->isFuture();
@endphp
@if(!$isPremiumActive)
        <form action="{{ route('premium.checkout') }}" method="POST" class="mt-2">
            @csrf
            <input type="hidden" name="type" value="user">
            <button type="submit" class="btn btn-sm btn-outline-warning fw-bold border-2 shadow-sm">
                <i class="bi bi-lightning-charge-fill me-1"></i> 
                Boostez tous vos articles (2.99€ / 30j)
            </button>
        </form>
    @else
    <div class="mt-2">
        <span class="badge bg-success p-2">
            <i class="fas fa-check-circle me-1"></i> Premium actif jusqu'au {{ $premium->featured_until->format('d/m/Y') }}
        </span>
    </div>
@endif
                
                {{-- Boucle pour afficher les badges de l'utilisateur --}}
                <div class="mt-2">
                    @foreach (auth()->user()->badges as $badge)
                        @php
                            // Associer un style et une icône à chaque type de badge
                            $badgeClasses = '';
                            $badgeIcon = '';
                            switch ($badge->slug) {
                                case 'nouveau-membre':
                                    $badgeClasses = 'bg-info text-dark';
                                    $badgeIcon = 'bi bi-person-fill';
                                    break;
                                case 'ancien':
                                    $badgeClasses = 'bg-primary';
                                    $badgeIcon = 'bi bi-clock-fill';
                                    break;
                                case 'vendeur-chevronne':
                                    $badgeClasses = 'bg-warning text-dark';
                                    $badgeIcon = 'bi bi-award-fill';
                                    break;
                                case 'bonne-reputation':
                                    $badgeClasses = 'bg-success';
                                    $badgeIcon = 'bi bi-star-fill';
                                    break;
                                default:
                                    $badgeClasses = 'bg-secondary';
                                    $badgeIcon = 'bi bi-dot';
                                    break;
                            }
                        @endphp
                        <span class="badge {{ $badgeClasses }}" title="{{ $badge->description }}">
                            <i class="{{ $badgeIcon }}"></i> {{ $badge->name }}
                        </span>
                    @endforeach
                </div>
                {{-- Affichage de l'ancienneté du compte --}}
                <p class="text-muted small mb-0 mt-1">
                    <i class="bi bi-clock me-1"></i> Membre depuis le {{ auth()->user()->created_at->isoFormat('LL') }}
                </p>
            </div>
        @endauth
    </div>
</div>
   {{-- Section Portefeuille --}}
<div class="card border-0 rounded-4 overflow-hidden mb-4 shadow-sm wallet-card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h2 class="h6 text-uppercase fw-800 ls-1 text-muted-indigo mb-1">Solde disponible</h2>
                <div class="d-flex align-items-baseline">
                    <span class="h2 fw-900 text-indigo-night mb-0">
                        {{ number_format((auth()->user()->wallet->balance ?? 0) / 100, 2, ',', ' ') }}
                    </span>
                    <span class="h4 fw-bold text-indigo-night ms-1">€</span>
                </div>
            </div>
            <div class="bg-soft-indigo p-3 rounded-circle">
                <i class="bi bi-wallet2 fs-4 text-primary-indigo"></i>
            </div>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('wallet.index') }}" class="btn btn-primary-indigo rounded-pill px-4 btn-sm fw-bold">
                Gérer mon solde
            </a>
       <a href="{{ route('wallet.transactions' ) }}" class="btn btn-outline-primary-indigo rounded-pill px-4 btn-sm fw-bold">
               Mes transactions
            </a>
        </div>
    </div>
</div>

{{-- Section Liens rapides --}}
<h2 class="h5 mb-3 fw-800 text-indigo-night ps-2"></h2>
<div class="list-group list-group-flush shadow-sm rounded-4 overflow-hidden border">
    
    {{-- Mes annonces --}}
    <a href="{{ route('users.articles', $user->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-indigo text-primary-indigo me-3">
                <i class="bi bi-box-seam"></i>
            </div>
            <span class="fw-600">Mes annonces</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Mes ventes --}}
    <a href="{{ route('user.sold.items') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-emerald text-success me-3">
                <i class="bi bi-tags-fill"></i>
            </div>
            <span class="fw-600">Mes ventes</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>
 {{-- Mes favoris        --}}
    <a href="{{ route('user.favorites', $user->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-indigo-night me-3">
                <i class="bi bi-heart-fill"></i>
            </div>
            <span class="fw-600">Mes favoris</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>
    {{-- Mes achats --}}
    <a href="{{ route('user.purchases') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-indigo-night me-3">
                <i class="bi bi-bag-check-fill"></i>
            </div>
            <span class="fw-600">Mes achats</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Mes messages --}}
    <a href="{{ route('messages.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-warning text-warning me-3">
                <i class="bi bi-chat-dots"></i>
            </div>
            <span class="fw-600">Mes messages</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Mes alertes --}}
    <a href="{{ route('search.alerts.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-info text-info me-3">
                <i class="bi bi-bell-fill"></i>
            </div>
            <span class="fw-600">Mes alertes activées</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Historique Dons & Échanges --}}
    <a href="{{ route('history.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-secondary me-3">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <span class="fw-600">Historique dons & échanges</span>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-light text-muted border-0 rounded-pill me-2 fw-normal" style="font-size: 0.7rem;">Réalisés</span>
            <i class="bi bi-chevron-right text-muted small"></i>
        </div>
    </a>

  {{-- Litiges --}}
<a href="{{ route('disputes.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
    <div class="d-flex align-items-center">
        <div class="icon-box bg-soft-danger text-danger me-3">
            <i class="bi bi-shield-exclamation"></i> {{-- Changé ici --}}
        </div>
        <span class="fw-600">Litiges</span>
    </div>
    <i class="bi bi-chevron-right text-muted small"></i>
</a>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .fw-600 {
        font-weight: 600;
    }

    /* =========================
       ICON BOX
    ========================== */

    .icon-box {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 1.05rem;
        flex-shrink: 0;
        transition:
            transform .2s ease,
            background-color .25s ease;
    }

    /* =========================
       SOFT COLORS
    ========================== */

    .bg-soft-indigo {
        background-color: rgba(79, 70, 229, 0.10);
        color: #4f46e5;
    }

    .bg-soft-emerald {
        background-color: rgba(16, 185, 129, 0.10);
        color: #10b981;
    }

    .bg-soft-warning {
        background-color: rgba(255, 193, 7, 0.12);
        color: #f59e0b;
    }

    .bg-soft-info {
        background-color: rgba(13, 202, 240, 0.12);
        color: #06b6d4;
    }

    .bg-soft-danger {
        background-color: rgba(220, 53, 69, 0.10);
        color: #ef4444;
    }

    /* =========================
       LIST ITEM
    ========================== */

    .list-group-item-action {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-left: 3px solid transparent;
        border-radius: 1rem !important;
        transition:
            background-color .22s ease,
            border-color .22s ease,
            transform .22s ease,
            padding-left .22s ease;
    }

    .list-group-item-action:hover {
        background-color: var(--bg-secondary);
        border-left-color: var(--primary-indigo);
        padding-left: 1.25rem;
        transform: translateY(-1px);
    }

    /* =========================
       ICÔNES
    ========================== */

    .list-group-item-action:hover .icon-box {
        transform: scale(1.05);
    }

    .list-group-item-action:hover .bi-chevron-right {
        transform: translateX(4px);
        color: var(--primary-indigo) !important;
    }

    .bi-chevron-right {
        transition:
            transform .2s ease,
            color .2s ease;
    }

    /* =========================
       DARK MODE
    ========================== */

    [data-theme="dark"] .list-group-item-action {
        background: var(--card-bg);
        border-color: var(--border-color);
    }

    [data-theme="dark"] .list-group-item-action:hover {
        background: #263449;
    }

    [data-theme="dark"] .bg-soft-indigo {
        background-color: rgba(129, 140, 248, 0.15);
        color: #a5b4fc;
    }

    [data-theme="dark"] .bg-soft-emerald {
        background-color: rgba(16, 185, 129, 0.15);
        color: #34d399;
    }

    [data-theme="dark"] .bg-soft-warning {
        background-color: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
    }

    [data-theme="dark"] .bg-soft-info {
        background-color: rgba(6, 182, 212, 0.15);
        color: #67e8f9;
    }

    [data-theme="dark"] .bg-soft-danger {
        background-color: rgba(239, 68, 68, 0.15);
        color: #f87171;
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media (max-width: 768px) {

        .icon-box {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            font-size: 1rem;
        }

        .list-group-item-action {
            border-radius: .9rem !important;
        }
    }
</style>
 {{-- Section Mon Profil & Paramètres --}}
<h2 class="h5 mb-3 fw-800 text-indigo-night ps-2"></h2>
    <i class="bi bi-person-circle me-2"></i> Mon Profil & Paramètres
</h2>

<div class="list-group list-group-flush shadow-sm rounded-4 overflow-hidden border mb-4">
    
    {{-- Modifier mon profil --}}
    <a href="{{ route('users.edit', Auth::user()->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-indigo text-primary-indigo me-3">
                <i class="bi bi-pencil-square"></i>
            </div>
            <span class="fw-600">Modifier mon profil</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Informations bancaires --}}
    <a href="{{ route('profile', ['id' => Auth::id()]) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-secondary me-3">
                <i class="bi bi-credit-card"></i>
            </div>
            <span class="fw-600">Informations bancaires</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Sécurité (2FA) --}}
    <a href="{{ route('profile.security') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-indigo text-primary-indigo me-3">
                <i class="bi bi-shield-lock"></i>
            </div>
            <span class="fw-600">Sécurité (2FA)</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Vérifier mon identité (KYC) --}}
    <a href="{{ route('kyc.show') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-emerald text-success me-3">
                <i class="bi bi-person-badge-fill"></i>
            </div>
            <span class="fw-600">Vérifier mon identité (KYC)</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- GESTION DES ABONNEMENTS (HUB CENTRALISÉ) --}}
    @php 
      $activeAd = auth()->user()->advertisements()->where('expires_at', '>', now())->first();
      $userPremium = auth()->user()->userPremium;
    @endphp
    <a href="{{ route('subscriptions.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-indigo-night text-white me-3 shadow-sm">
                <i class="bi bi-star-fill text-warning"></i>
            </div>
            <div>
                <span class="fw-800 d-block">Mes Abonnements & Boosts</span>
                @if($activeAd || (isset($userPremium) && $userPremium))
                    <span class="badge bg-success-soft text-success p-0 fw-bold" style="font-size: 0.75rem;">
                        <i class="bi bi-check-circle-fill me-1"></i>Service actif
                    </span>
                @endif
            </div>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Administration --}}
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 bg-light-subtle">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-dark text-white me-3">
                    <i class="bi bi-gear-fill"></i>
                </div>
                <span class="fw-600">Administration</span>
            </div>
            <span class="badge bg-danger rounded-pill px-2" style="font-size: 0.65rem;">Staff</span>
        </a>
    @endif

</div>
<style>
    /* Badge de statut doux (Soft Success) */
    .bg-success-soft {
        background-color: rgba(16, 185, 129, 0.1) !important;
    }
    
    /* On force l'alignement vertical quand on a deux lignes (Abonnements) */
    .list-group-item .icon-box {
        flex-shrink: 0;
    }

    /* Style spécifique pour l'item Premium */
    .bg-indigo-night {
        background-color: var(--indigo-night) !important;
    }
</style>
    {{-- Section Informations et Support --}}
<h2 class="h5 mb-3 fw-800 text-indigo-night ps-2">
    <i class="bi bi-info-circle me-2"></i> Informations et Support
</h2>

<div class="list-group list-group-flush shadow-sm rounded-4 overflow-hidden border mb-5">
    
    {{-- Centre d'aide --}}
    <a href="{{ route('help.center') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-indigo text-primary-indigo me-3">
                <i class="bi bi-life-preserver"></i>
            </div>
            <span class="fw-600">Centre d'aide</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>
{{-- Soutenir l'équipe --}}
<a href="{{ route('support.coffee') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
    <div class="d-flex align-items-center">
        <div class="icon-box bg-warning-subtle text-warning me-3">
            <i class="bi bi-cup-hot-fill"></i>
        </div>
        <div>
            <span class="fw-800 d-block">Soutenir l’équipe</span>
            <small class="text-muted">Nous offrir un café — 0,99 €</small>
        </div>
    </div>
    <i class="bi bi-chevron-right text-muted small"></i>
</a>
    {{-- FAQ --}}
    <a href="{{ route('faq') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-indigo-night me-3">
                <i class="bi bi-question-lg"></i>
            </div>
            <span class="fw-600">FAQ</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- CGV Ventes --}}
    <a href="{{ route('cgv') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-secondary me-3">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <span class="fw-600">Conditions Générales de Vente (CGV)</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- CGV Echanges --}}
    <a href="{{ route('cgtd') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-light text-secondary me-3">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <span class="fw-600">Conditions Échanges et Dons</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Charte de bonne conduite --}}
    <a href="{{ route('cdc') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-emerald text-success me-3">
                <i class="bi bi-chat-heart"></i>
            </div>
            <span class="fw-600">Charte de bonne conduite</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

    {{-- Politique de vie privée --}}
    <a href="{{ route('pvp') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            <div class="icon-box bg-soft-indigo text-primary-indigo me-3">
                <i class="bi bi-shield-check"></i>
            </div>
            <span class="fw-600">Politique de vie privée</span>
        </div>
        <i class="bi bi-chevron-right text-muted small"></i>
    </a>

</div>
<style>
    /* Pour un espacement harmonieux en bas de page */
    .mb-5 { margin-bottom: 3rem !important; }
    
    /* On change l'icône du centre d'aide pour quelque chose de plus "support" */
    .bi-life-preserver { animation: spin-slow 8s linear infinite; }

    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>
@endsection

@section('styles')
<style>
    /* =========================
       GLOBAL
    ========================== */

    body {
        background: var(--bg-primary);
        color: var(--text-primary);
    }

    .container {
        max-width: 800px;
    }

    /* =========================
       CARD
    ========================== */

    .card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 1.25rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        transition:
            transform .25s ease,
            box-shadow .25s ease,
            background-color .25s ease,
            border-color .25s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }

    [data-theme="dark"] .card:hover {
        box-shadow: 0 12px 30px rgba(0,0,0,0.35);
    }

    /* =========================
       LIST GROUP
    ========================== */

    .list-group-item {
        background: var(--card-bg);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        border-radius: .85rem !important;
        margin-bottom: .65rem;
        padding: 1rem 1.1rem;
        transition:
            background-color .2s ease,
            transform .2s ease,
            border-color .2s ease;
    }

    .list-group-item:hover {
        background: var(--bg-secondary);
        transform: translateX(4px);
        border-color: rgba(79,70,229,.25);
    }

    .list-group-item i {
        font-size: 1.15rem;
        min-width: 24px;
        color: var(--primary-indigo);
    }

    /* =========================
       BADGES
    ========================== */

    .badge {
        font-size: .72rem;
        font-weight: 700;
        vertical-align: middle;
        margin-left: .35rem;
        border-radius: 999px;
        padding: .45rem .7rem;
    }

    /* =========================
       IMAGE PROFIL
    ========================== */

    .img-profile {
        border: 3px solid var(--border-color);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        transition:
            transform .25s ease,
            border-color .25s ease;
    }

    .img-profile:hover {
        transform: scale(1.03);
        border-color: var(--primary-indigo);
    }

    /* =========================
       DARK MODE FIXES
    ========================== */

    [data-theme="dark"] .list-group-item {
        background: var(--card-bg);
        color: var(--text-primary);
    }

    [data-theme="dark"] .list-group-item:hover {
        background: #263449;
    }

    [data-theme="dark"] .text-muted {
        color: var(--text-secondary) !important;
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media (max-width: 768px) {

        .card {
            border-radius: 1rem;
        }

        .list-group-item {
            padding: .9rem 1rem;
        }

        .img-profile {
            width: 90px !important;
            height: 90px !important;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    
    document.addEventListener('DOMContentLoaded', function () {
        // Log pour confirmer que le script principal est atteint
        console.log('Script de déconnexion : Le DOM est chargé.');

        const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
        const logoutForm = document.getElementById('logout-form');

        // Log pour confirmer si les éléments ont été trouvés
        console.log('Bouton de confirmation trouvé :', !!confirmLogoutBtn);
        console.log('Formulaire masqué trouvé :', !!logoutForm);

        if (confirmLogoutBtn && logoutForm) {
            confirmLogoutBtn.addEventListener('click', function (e) {
                e.preventDefault(); 
                
                // Log pour confirmer que le clic est enregistré
                console.log('CLIC ENREGISTRÉ : Soumission du formulaire.'); 
                
                logoutForm.submit();
            });
        } else {
            // Log en cas d'échec de la sélection
            console.error('Élément(s) de déconnexion manquant(s). Vérifiez les IDs.');
        }
    });
</script>
@endsection