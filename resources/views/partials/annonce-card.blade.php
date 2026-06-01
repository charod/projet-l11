@php
    $modelName = class_basename($item);
    $statusValue = $item->status->value ?? $item->status ?? 'available';
    $isUnavailable = in_array($statusValue, ['sold', 'shipped', 'delivered', 'reserved', 'given', 'completed']);
    
    $config = [
        'Article' => ['route' => route('articles.show', $item->id), 'price' => number_format($item->price, 0, ',', ' ').' €', 'color' => 'bg-primary'],
        'Echange' => ['route' => route('echanges.show', $item->id), 'price' => 'Troc', 'color' => 'bg-warning text-dark'],
        'Donation' => ['route' => route('donations.show', $item->id), 'price' => 'Gratuit', 'color' => 'bg-success'],
    ][$modelName] ?? ['route' => '#', 'price' => 'N/A', 'color' => 'bg-secondary'];

    $firstPhoto = $item->photos->first();
    $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : asset('images/default.jpg');

    $userName = $item->user->name ?? 'Utilisateur';
    $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
    $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    $userAvatar = ($item->user && $item->user->avatar) ? asset('storage/avatars/' . $item->user->avatar) : null;

@endphp

<div class="product-item-container {{ $isUnavailable ? 'opacity-75' : '' }} clickable-card hover-lift" 
     onclick="window.location.href='{{ $config['route'] }}'">
    
    {{-- 1. SELLER INFO --}}
    <div class="d-flex align-items-center mb-2 px-1 seller-info-header">
        <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden avatar-vendeur" 
             style="background-color: {{ $userAvatar ? '#f8f9fa' : $userColor }}; width: 24px; height: 24px;">
            @if($userAvatar)
                <img src="{{ $userAvatar }}" alt="{{ $userName }}" class="w-100 h-100 object-fit-cover">
            @else
                <span class="text-white fw-bold" style="font-size: 10px;">{{ strtoupper(substr($userName, 0, 1)) }}</span>
            @endif
        </div>
        <div class="d-flex align-items-center gap-1">
            <span class="fw-600 text-dark small text-truncate" style="max-width: 85px;">{{ $userName }}</span>
            @if ($item->user && $item->user->moyenneAvis() > 0)
            <span class="text-warning small d-flex align-items-center" style="font-size: 11px;">
                <i class="bi bi-star-fill"></i>
                <b class="ms-1 text-dark">{{ $item->user ? number_format($item->user->moyenneAvis(), 1) : '0.0' }}</b>
            </span>
            @endif
        </div>
    </div>

{{-- 2. IMAGE CARD --}}
<div class="position-relative rounded-4 overflow-hidden mb-2 photo-wrapper-portrait shadow-sm">
    <div class="photo-neutral-bg"></div>
    <img src="{{ $imageSrc }}" class="article-image-processed {{ $isUnavailable ? 'grayscale' : '' }}" loading="lazy">
    <div class="image-light-studio-filter"></div>

    @if($isUnavailable)
        <div class="position-absolute inset-0 d-flex align-items-center justify-content-center unavailable-overlay" 
             style="z-index: 10; background: rgba(0,0,0,0.2);">
            <span class="badge bg-dark px-3 py-2 border border-white rounded-pill text-uppercase fw-800 fs-xs">
                Indisponible
            </span>
        </div>
   @elseif($item->created_at->gt(now()->subDays(3)))
    <div class="position-absolute top-0 end-0 m-2" style="z-index: 4;">
        <span class="badge rounded-pill bg-danger shadow-sm badge-nouveau" 
              style="font-size:0.75rem; font-weight:700; padding: 5px 10px;">
            <i class="bi bi-lightning-fill me-1"></i>Nouveau
        </span>
    </div>
    @endif
</div>

    {{-- 3. INFOS TEXTE --}}
    <div class="px-1">
        <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 0.95rem;">{{ $item->name }}</h6>
        <div class="fw-800 text-dark mb-1" style="font-size: 1.1rem;">{{ $config['price'] }}</div>

        <div class="text-muted d-flex justify-content-between align-items-center" style="font-size: 10px;">
            <span class="text-truncate" style="max-width: 65%;">
                <i class="bi bi-geo-alt me-1"></i>{{ $item->city->name ?? 'France' }}
            </span>
            <span>{{ $item->created_at->diffForHumans(null, true) }}</span>
        </div>
    </div>
</div>
<style>
/* Animation badge nouveau */
@keyframes clignoter {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.35; }
}

.badge-nouveau {
    animation: clignoter 1.2s ease-in-out infinite;
}

/* Swiper */
.swiper {
    width: 100%;
    overflow: hidden;
    padding: 10px 0 !important;
}

.swiper-wrapper {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
}

.swiper-slide {
    width: 180px !important;
    height: auto !important;
    flex-shrink: 0 !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
    box-sizing: border-box !important;
}

.swiper-slide .product-item-container {
    margin: 0 !important;
    width: 100% !important;
}

/* Carte annonce */
.product-item-container {
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;

    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 6px;
    overflow: hidden;

    transition:
        transform 0.2s ease,
        background-color 0.25s ease,
        color 0.25s ease,
        border-color 0.25s ease,
        box-shadow 0.25s ease;
}

.product-item-container:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
}

[data-theme="dark"] .product-item-container:hover {
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35);
}

/* Textes dans la carte */
.product-item-container .text-dark,
.product-item-container h6,
.product-item-container b,
.product-item-container .fw-600,
.product-item-container .fw-800 {
    color: var(--text-primary) !important;
}

.product-item-container .text-muted {
    color: var(--text-secondary) !important;
}

/* Header vendeur */
.seller-info-header {
    color: var(--text-primary) !important;
}

.avatar-vendeur {
    border: 1px solid var(--border-color) !important;
    background: var(--bg-secondary);
}

/* Image */
.photo-wrapper-portrait {
    width: 100%;
    padding-top: 125%;
    position: relative;
    background: var(--bg-secondary) !important;
    overflow: hidden;
    border-radius: 12px;
}

.article-image-processed {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;

    object-fit: cover;
    object-position: center;

    filter: brightness(1.02) contrast(1.03) saturate(1.05);
    transition:
        transform 0.6s cubic-bezier(0.33, 1, 0.68, 1),
        filter 0.3s ease;

    z-index: 2;
}

.clickable-card:hover .article-image-processed {
    transform: scale(1.08);
    filter: brightness(1.05) contrast(1.05);
}

/* Filtres studio */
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

/* Favoris / badges */
.btn-fav-processed {
    width: 32px;
    height: 32px;
    background: rgba(255, 255, 255, 0.9) !important;
    backdrop-filter: blur(4px);
    border: none !important;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.2s ease;
}

[data-theme="dark"] .btn-fav-processed {
    background: rgba(15, 23, 42, 0.82) !important;
    color: var(--text-primary) !important;
}

.glass-badge {
    backdrop-filter: blur(3px);
    background: rgba(255, 255, 255, 0.75);
    border: 1px solid rgba(255,255,255,0.4);
    font-weight: 700;
    font-size: 0.65rem;
    text-transform: uppercase;
    color: #1e1b4b;
}

[data-theme="dark"] .glass-badge {
    background: rgba(15, 23, 42, 0.78);
    border-color: rgba(255,255,255,0.08);
    color: var(--text-primary);
}

/* Indisponible */
.grayscale {
    filter: grayscale(100%) opacity(0.6) contrast(0.8) !important;
}

.unavailable-overlay {
    background: rgba(0,0,0,0.35) !important;
}

/* Catégories */
.category-section h4 i {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 40px;
    height: 40px;

    background-color: rgba(79, 70, 229, 0.12);
    color: var(--primary-indigo);
    border-radius: 12px;
}

[data-theme="dark"] .category-section h4 i {
    background-color: rgba(129, 140, 248, 0.16);
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialise tous les Swipers qui commencent par mySwiper-
    document.querySelectorAll('[class*="mySwiper-"]').forEach((el) => {
        new Swiper(el, {
            slidesPerView: 2.3,
            spaceBetween: 15,
            freeMode: true,
            pagination: {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
            },
            breakpoints: {
                768: { slidesPerView: 3.5 },
                1024: { slidesPerView: 5.2 }
            }
        });
    });
});
</script>