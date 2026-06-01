@php
    // --- Logique Statut ---
    $statusValue = $donation->status->value ?? $donation->status;
    $isUnavailable = in_array($statusValue, ['given', 'completed', 'reserved', 'shipped', 'delivered']);
    
    // --- Logique Avatar Dynamique ---
    $userName = $donation->user->name ?? 'Donateur';
    $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
    $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    $userAvatar = ($donation->user && $donation->user->avatar) 
        ? asset('storage/avatars/' . $donation->user->avatar) 
        : null;
@endphp

<div class="product-item-container {{ $isUnavailable ? 'opacity-75' : '' }} clickable-card hover-lift" 
     data-href="{{ route('donations.show', $donation->id) }}"
     onclick="if (!event.target.closest('.favorite-action')) window.location.href = this.getAttribute('data-href')">
    
    {{-- 1. SELLER INFO (Identique Article) --}}
    <div class="d-flex align-items-center mb-2 px-1 seller-info-header">
        <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden avatar-vendeur" 
             style="background-color: {{ $userAvatar ? '#f8f9fa' : $userColor }};">
            @if($userAvatar)
                <img src="{{ $userAvatar }}" alt="{{ $userName }}" class="w-100 h-100 object-fit-cover">
            @else
                <span class="text-white fw-bold initials-vendeur">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </span>
            @endif
        </div>
        <div class="d-flex align-items-center gap-1">
            <span class="fw-600 text-dark small text-truncate name-vendeur">{{ $userName }}</span>
            <span class="text-warning small d-flex align-items-center avis-vendeur">
                <i class="bi bi-star-fill"></i>
                <b class="ms-1 text-dark">{{ $donation->user ? number_format($donation->user->moyenneAvis(), 1) : '0.0' }}</b>
            </span>
        </div>
    </div>

    {{-- 2. CADRE IMAGE FORMAT 4:5 PORTRAIT (Identique Article) --}}
    <div class="position-relative rounded-3 overflow-hidden mb-2 photo-wrapper-portrait shadow-sm-hover">
        <div class="photo-neutral-bg"></div>

        @php $firstPhoto = $donation->photos->first(); @endphp
        <img src="{{ $firstPhoto ? $firstPhoto->url : asset('images/default-donation.jpg') }}" 
             class="w-100 h-100 object-fit-cover article-image-processed {{ $isUnavailable ? 'grayscale' : '' }}" 
             alt="{{ $donation->name }}"
             loading="lazy">

        <div class="image-light-studio-filter"></div>

        {{-- Badge Indisponible --}}
        @if($isUnavailable)
            <div class="position-absolute inset-0 d-flex align-items-center justify-content-center unavailable-overlay">
                @php
                    $statusLabel = ($statusValue === 'reserved') ? 'RÉSERVÉ' : 'DONNÉ';
                    $badgeClass = ($statusValue === 'reserved') ? 'bg-warning text-dark' : 'bg-dark';
                @endphp
                <span class="badge {{ $badgeClass }} px-3 py-2 border border-white rounded-pill text-uppercase fw-800 fs-xs">{{ $statusLabel }}</span>
            </div>
        @endif

        {{-- Badge Catégorie (Don) --}}
        @if(!$isUnavailable)
            <div class="position-absolute top-0 start-0 m-2 z-index-2">
                <span class="badge rounded-pill bg-white text-dark glass-badge shadow-sm">
                    <i class="bi bi-gift-fill me-1 text-primary-indigo"></i> Don
                </span>
            </div>
        @endif

        {{-- Bouton Favoris --}}
        <div class="position-absolute top-0 end-0 p-2 z-index-3 favorite-action" onclick="event.stopPropagation()">
            @auth
                <form action="{{ route('donations.favorite', $donation) }}" method="POST" class="favorite-form-donation">
                    @csrf
                    @if(auth()->user()->favoriteDonations->contains($donation))
                        @method('DELETE')
                        <button type="submit" class="btn btn-fav-processed active">
                            <i class="bi bi-heart-fill text-danger"></i>
                        </button>
                    @else
                        <button type="submit" class="btn btn-fav-processed">
                            <i class="bi bi-heart text-muted"></i>
                        </button>
                    @endif
                </form>
            @endauth
        </div>
    </div>

    {{-- 3. INFOS TEXTE --}}
    <div class="px-1">
        <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 0.95rem;">{{ $donation->name }}</h6>
        
        <div class="fw-800 {{ $isUnavailable ? 'text-muted' : 'text-success' }} mb-1 badge-glow-text" style="font-size: 1.1rem;">
            GRATUIT
        </div>

        {{-- Condition/Type (Équivalent Livraison sur article) --}}
        <div class="text-muted mb-1" style="font-size: 12px;">
            <i class="bi bi-box-seam me-1"></i> Don généreux
        </div>

      {{-- Ville & Distance --}}
<div class="text-muted small mb-1" style="font-size: 11px;">
    <i class="bi bi-geo-alt me-1"></i> 
    {{ Str::limit($donation->city->name ?? 'France', 12, '...') }}
    
    @if(isset($donation->distance))
        • <span class="text-primary-indigo fw-700">à {{ ceil($donation->distance) }} km</span>
    @endif
</div>

        {{-- Date --}}
        <div class="text-muted" style="font-size: 11px;">
            {{ $donation->created_at->diffForHumans() }}
        </div>
    </div>
</div>
<style>
/* --- TEXTE / BADGES --- */
.badge-glow-text {
    color: #10b981;
    text-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
    letter-spacing: -0.5px;
}

/* --- CONTENEUR GLOBAL DE LA CARD --- */
.product-item-container {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border: 1px solid var(--border-color);
    border-radius: 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
}

.clickable-card {
    cursor: pointer;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
}

[data-theme="dark"] .hover-lift:hover {
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35);
}

/* --- IMAGE FORMAT 4:5 --- */
.photo-wrapper-portrait {
    width: 100%;
    padding-top: 125%;
    position: relative;
    background: var(--bg-secondary) !important;
    border: 1px solid var(--border-color);
}

.article-image-processed {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    filter: brightness(1.02) contrast(1.03) saturate(1.05);
    transition: transform 0.6s cubic-bezier(0.33, 1, 0.68, 1);
    z-index: 2;
}

.clickable-card:hover .article-image-processed {
    transform: scale(1.08);
}

/* --- OVERLAYS ET FILTRES --- */
.photo-neutral-bg {
    position: absolute;
    inset: 0;
    background: radial-gradient(
        circle at center,
        rgba(255,255,255,0.12) 0%,
        rgba(0,0,0,0.04) 100%
    );
    z-index: 1;
}

[data-theme="dark"] .photo-neutral-bg {
    background: radial-gradient(
        circle at center,
        rgba(255,255,255,0.04) 0%,
        rgba(0,0,0,0.22) 100%
    );
}

.image-light-studio-filter {
    position: absolute;
    inset: 0 0 auto 0;
    height: 40%;
    background: linear-gradient(
        to bottom,
        rgba(255,255,255,0.10) 0%,
        transparent 100%
    );
    pointer-events: none;
    z-index: 3;
}

[data-theme="dark"] .image-light-studio-filter {
    background: linear-gradient(
        to bottom,
        rgba(255,255,255,0.04) 0%,
        transparent 100%
    );
}

.unavailable-overlay {
    background: rgba(30, 27, 75, 0.35) !important;
    backdrop-filter: blur(2px);
    z-index: 5;
}

/* --- INFOS VENDEUR / DONATEUR --- */
.avatar-vendeur {
    width: 24px;
    height: 24px;
    border: 1px solid var(--border-color) !important;
}

.initials-vendeur {
    font-size: 10px;
}

.name-vendeur {
    font-weight: 600;
    letter-spacing: -0.2px;
    color: var(--text-primary) !important;
}

/* --- BOUTON FAVORIS --- */
.btn-fav-processed {
    width: 34px;
    height: 34px;
    background: rgba(255, 255, 255, 0.85) !important;
    color: #0f172a !important;
    backdrop-filter: blur(6px);
    border: none !important;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

[data-theme="dark"] .btn-fav-processed {
    background: rgba(15, 23, 42, 0.85) !important;
    color: var(--text-primary) !important;
    box-shadow: 0 4px 14px rgba(0,0,0,0.35);
}

.btn-fav-processed:active {
    transform: scale(0.9);
}

/* --- BADGES GLASS --- */
.glass-badge {
    backdrop-filter: blur(4px);
    background: rgba(255, 255, 255, 0.75);
    border: 1px solid rgba(255,255,255,0.4);
    color: #1e1b4b;
    font-weight: 700;
    font-size: 0.65rem;
    text-transform: uppercase;
    padding: 4px 8px;
}

[data-theme="dark"] .glass-badge {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(255,255,255,0.08);
    color: var(--text-primary);
}

/* --- TYPOGRAPHIE ET COULEURS --- */
.text-indigo-night {
    color: var(--text-primary) !important;
}

.text-primary-indigo {
    color: var(--primary-indigo) !important;
}

.text-dark {
    color: var(--text-primary) !important;
}

.text-muted {
    color: var(--text-secondary) !important;
}

.fw-800 { font-weight: 800; }
.fw-700 { font-weight: 700; }
.fw-600 { font-weight: 600; }

/* --- ÉTAT INDISPONIBLE --- */
.grayscale {
    filter: grayscale(100%) opacity(0.6) !important;
}

/* --- OVERRIDE DARK MODE SÉCURITÉ --- */
[data-theme="dark"] .product-item-container,
[data-theme="dark"] .photo-wrapper-portrait {
    background-color: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .photo-wrapper-portrait {
    background-color: var(--bg-secondary) !important;
}
</style>