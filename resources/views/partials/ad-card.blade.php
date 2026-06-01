@php
    $modelName = class_basename($item);
    $statusValue = $item->status->value ?? $item->status ?? 'available';
    $isUnavailable = in_array($statusValue, ['sold', 'shipped', 'delivered', 'reserved', 'given', 'completed']);
    
    // Détermination dynamique pour le menu d'options
    $adId = $item->id;
    $type = $modelName; // Article, Echange, Donation
    $adName = $item->name;
    $routePrefix = strtolower(Str::plural($modelName)); // articles, echanges, donations
    if($routePrefix == 'donations') $routePrefix = 'donations'; // Ajuste si ton préfixe est 'dons'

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

    // Vérification des droits
    $canBeModified = auth()->check() && (auth()->id() === $item->user_id || auth()->user()->hasRole('admin'));
@endphp

<div id="card_{{ $adId }}" 
     class="product-item-container {{ $isUnavailable ? 'opacity-75' : '' }} clickable-card hover-lift long-pressable" 
     data-ad-id="{{ $adId }}"
     onclick="handleCardClick(event, '{{ $config['route'] }}')">
    
    {{-- 1. SELLER INFO + OPTIONS BUTTON --}}
    <div class="d-flex align-items-center justify-content-between mb-2 px-1 seller-info-header">
        <div class="d-flex align-items-center overflow-hidden">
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
                    <b class="ms-1 text-dark">{{ number_format($item->user->moyenneAvis(), 1) }}</b>
                </span>
                @endif
            </div>
        </div>

        {{-- BOUTON 3 POINTS --}}
      @if ($canBeModified)
            <div class="dropdown">
                <button class="btn btn-link text-muted p-0 border-0 d-md-block d-none" 
                        id="adOptionsButton_{{ $adId }}" 
                        data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="adOptionsButton_{{ $adId }}" style="font-size: 0.85rem;">
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="{{ route($routePrefix . '.edit', $adId) }}">
                            <i class="bi bi-pencil me-2 text-primary"></i> Modifier
                        </a>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item text-danger d-flex align-items-center py-2 delete-ad-btn" 
                                data-bs-toggle="modal" data-bs-target="#deleteArticleModal" 
                                data-ad-id="{{ $adId }}" data-ad-name="{{ $adName }}">
                            <i class="bi bi-trash me-2"></i> Supprimer
                        </button>
                    </li>
                    @if ($type === 'Article')
                        <li><hr class="dropdown-divider"></li>
                        @if (!$item->is_urgent || ($item->urgent_until && $item->urgent_until->isPast()))
                            <li>
                                <form action="{{ route('premium.checkout') }}" method="POST" class="px-3 py-1">
                                    @csrf
                                    <input type="hidden" name="type" value="article">
                                    <input type="hidden" name="article_id" value="{{ $adId }}">
                                    <button type="submit" class="btn btn-sm btn-outline-warning w-100" style="font-size: 0.75rem;">
                                        <i class="bi bi-lightning-fill me-1"></i> Rendre urgent
                                    </button>
                                </form>
                            </li>
                        @else
                            <li><span class="dropdown-item text-success small"><i class="bi bi-check-circle-fill me-2"></i> Urgent actif</span></li>
                        @endif
                    @endif
                </ul>
            </div>
        @endif
    </div>

    {{-- 2. IMAGE CARD --}}
    <div class="position-relative rounded-4 overflow-hidden mb-2 photo-wrapper-portrait shadow-sm">
        <div class="photo-neutral-bg"></div>
        <img src="{{ $imageSrc }}" class="article-image-processed {{ $isUnavailable ? 'grayscale' : '' }}" loading="lazy">
        <div class="image-light-studio-filter"></div>

        @if($isUnavailable)
            <div class="position-absolute inset-0 d-flex align-items-center justify-content-center" style="z-index: 5; background: rgba(0,0,0,0.2);">
                <span class="badge bg-dark px-3 py-2 border border-white rounded-pill text-uppercase fw-800 fs-xs">Indisponible</span>
            </div>
        @elseif($item->created_at->gt(now()->subDays(3)))
            <div class="position-absolute top-0 end-0 m-2" style="z-index: 4;">
                <span class="badge rounded-pill bg-danger shadow-sm badge-nouveau">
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
    /* --- 1. BASE DU SWIPER (L'ALIGNE GAUCHE-DROITE) --- */
    @keyframes clignoter {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.3; }
}

.badge-nouveau {
    animation: clignoter 1.2s ease-in-out infinite;
}
 /* Force le conteneur à ne pas dépasser et à rester sur une ligne */
   .swiper {
        width: 100%;
        overflow: hidden;
        /* Ajout d'un padding vertical pour ne pas couper l'ombre (hover-lift) */
        padding: 10px 0 !important; 
    }

    .swiper-wrapper {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
    }

    .swiper-slide {
        /* On définit une largeur de base */
        width: 180px !important; 
        height: auto !important;
        flex-shrink: 0 !important;
        
        /* --- L'ASTUCE POUR L'ESPACE : --- */
        /* On ajoute du padding sur les côtés de chaque slide */
        padding-left: 8px !important;
        padding-right: 8px !important;
        box-sizing: border-box !important;
    }

    .swiper-slide .product-item-container {
        margin: 0 !important;
        width: 100% !important;
        /* On s'assure que la carte prend bien tout l'espace restant après le padding */
        border-radius: 12px; 
        overflow: hidden;
    }

    /* --- 2. FORMAT 4:5 PORTRAIT & CROP --- */
    .photo-wrapper-portrait {
        width: 100%;
        padding-top: 125%; 
        position: relative;
        background-color: #f1f5f9;
        overflow: hidden;
        /* Arrondis pour coller au style Vinted */
        border-radius: 8px; 
    }

    /* --- 2. FORMAT 4:5 PORTRAIT & CROP --- */
    .photo-wrapper-portrait {
        width: 100%;
        padding-top: 125%; /* Ratio 4:5 (5/4 = 1.25) */
        position: relative;
        background-color: #f1f5f9;
        overflow: hidden;
    }

    .article-image-processed {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover; /* Crop centré automatique */
        object-position: center;
        filter: brightness(1.02) contrast(1.03) saturate(1.05);
        transition: transform 0.6s cubic-bezier(0.33, 1, 0.68, 1), filter 0.3s ease;
        z-index: 2;
    }

    /* Effet de zoom au survol */
    .clickable-card:hover .article-image-processed {
        transform: scale(1.08);
        filter: brightness(1.05) contrast(1.05);
    }

    /* --- 3. INFOS VENDEUR & TEXTE --- */
    .avatar-vendeur {
        border: 1px solid rgba(0,0,0,0.05);
    }

    .product-item-container {
        cursor: pointer;
        transition: transform 0.2s ease;
        background: white;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-item-container:hover {
        transform: translateY(-4px);
    }

    /* --- 4. BOUTON FAVORIS & BADGES --- */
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

    .glass-badge {
        backdrop-filter: blur(3px);
        background: rgba(255, 255, 255, 0.75);
        border: 1px solid rgba(255,255,255,0.4);
        font-weight: 700;
        font-size: 0.65rem;
        text-transform: uppercase;
        color: #1e1b4b;
    }

    /* --- 5. FILTRES STUDIO --- */
    .photo-neutral-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at center, rgba(255,255,255,0.2) 0%, rgba(0,0,0,0.02) 100%);
        z-index: 1;
    }

    .image-light-studio-filter {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 40%;
        background: linear-gradient(to bottom, rgba(255,255,255,0.15) 0%, transparent 100%);
        pointer-events: none;
        z-index: 3;
    }

    /* Gestion état indisponible */
    .grayscale {
        filter: grayscale(100%) opacity(0.6) contrast(0.8) !important;
    }
    .category-section h4 i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: rgba(13, 110, 253, 0.1); /* Bleu très clair derrière l'icône */
        border-radius: 10px;
    }

    /* Espace entre les cartes pour une meilleure visibilité */
    .swiper-slide {
        padding-left: 10px !important;
        padding-right: 10px !important;
    }
    .long-pressable {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    -webkit-touch-callout: none; /* Désigne le menu contextuel natif iOS */
}
</style>
<script>
// 1. Variables globales pour le Long Press
let longPressTimer;
let isLongPress = false;

// 2. Gestion du clic normal (court)
function handleCardClick(event, route) {
    // Si c'est un appui long qui vient d'avoir lieu, on ignore le clic
    if (isLongPress) {
        isLongPress = false;
        return;
    }
    // Si l'utilisateur a cliqué sur un élément du menu dropdown, on ne redirige pas
    if (event.target.closest('.dropdown-menu') || event.target.closest('.delete-ad-btn')) {
        return;
    }
    // Sinon, redirection normale
    window.location.href = route;
}

document.addEventListener('DOMContentLoaded', function() {
    // --- Initialisation des Swipers ---
    document.querySelectorAll('[class*="mySwiper-"]').forEach((el) => {
        new Swiper(el, {
            slidesPerView: 2.3,
            spaceBetween: 15,
            freeMode: true,
            breakpoints: {
                768: { slidesPerView: 3.5 },
                1024: { slidesPerView: 5.2 }
            }
        });
    });

    // --- Gestion du Long Press ---
    const cards = document.querySelectorAll('.long-pressable');
    cards.forEach(card => {
        const adId = card.getAttribute('data-ad-id');
        const dropdownBtn = document.getElementById('adOptionsButton_' + adId);
        
        if (!dropdownBtn) return; 

        const start = (e) => {
            isLongPress = false;
            longPressTimer = setTimeout(() => {
                isLongPress = true;
                if (window.navigator.vibrate) window.navigator.vibrate(50);
                
                // On utilise l'API Bootstrap pour ouvrir le menu
                const bsDropdown = bootstrap.Dropdown.getOrCreateInstance(dropdownBtn);
                bsDropdown.toggle();
            }, 600); 
        };

        const cancel = () => {
            clearTimeout(longPressTimer);
        };

        // Tactile
        card.addEventListener('touchstart', start, { passive: true });
        card.addEventListener('touchend', cancel);
        card.addEventListener('touchmove', cancel);
        
        // Souris (pour test desktop)
        card.addEventListener('mousedown', start);
        card.addEventListener('mouseup', cancel);
        card.addEventListener('mouseleave', cancel);
    });
});
</script>