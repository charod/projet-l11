@php
    $userName = $echange->user->name ?? 'Utilisateur';
    $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
    $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    $userAvatar = ($echange->user && $echange->user->avatar) ? asset('storage/avatars/'.$echange->user->avatar) : null;
    $firstPhoto = $echange->photos->first();
    $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/'.$firstPhoto->path)) : asset('images/default.jpg');
    
    $statusValue = $echange->status->value ?? $echange->status;
    $isUnavailable = in_array($statusValue, ['exchanged', 'completed', 'reserved']);
@endphp

<div class="product-item-container {{ $isUnavailable ? 'opacity-75' : '' }} clickable-card shadow-sm-hover" 
     data-href="{{ route('echanges.show', $echange->id) }}"
     style="width: 250px; flex-shrink: 0;"> {{-- Force la largeur identique aux articles --}}
    
    {{-- 1. HEADER : Identique Article --}}
    <div class="d-flex align-items-center mb-2 px-1 seller-info-header">
        <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden avatar-vendeur" 
             style="background-color: {{ $userAvatar ? '#f8f9fa' : $userColor }};">
            @if($userAvatar)
                <img src="{{ $userAvatar }}" alt="{{ $userName }}" class="w-100 h-100 object-fit-cover">
            @else
                <span class="text-white fw-bold initials-vendeur">{{ strtoupper(substr($userName, 0, 1)) }}</span>
            @endif
        </div>
        <div class="d-flex align-items-center gap-1">
            <span class="fw-600 text-dark small text-truncate name-vendeur">{{ $userName }}</span>
            <span class="text-warning small d-flex align-items-center">
                <i class="bi bi-star-fill" style="font-size: 10px;"></i>
                <b class="ms-1 text-dark" style="font-size: 10px;">{{ $echange->user ? number_format($echange->user->moyenneAvis(), 1) : '0.0' }}</b>
            </span>
        </div>
    </div>

    {{-- 2. IMAGE : Format 4:5 avec tes filtres premium --}}
    <div class="photo-wrapper-portrait rounded-3 overflow-hidden mb-2">
        <div class="photo-neutral-bg"></div>
        
        <img src="{{ $imageSrc }}" class="article-image-processed {{ $isUnavailable ? 'grayscale' : '' }}" alt="{{ $echange->name }}">
        
        <div class="image-light-studio-filter"></div>

        {{-- Badge Glassmorphism "Échange" --}}
        @if(!$isUnavailable)
            <div class="position-absolute top-0 start-0 m-2" style="z-index: 4;">
                <span class="badge glass-badge rounded-pill py-1 px-2 shadow-sm text-dark">
                    <i class="bi bi-arrow-left-right me-1 text-primary-indigo"></i> Échange
                </span>
            </div>
        @endif

        {{-- Bouton Favoris Premium --}}
        <div class="position-absolute top-0 end-0 p-2 favorite-action" style="z-index: 10;" onclick="event.stopPropagation()">
            <button class="btn-fav-processed">
                <i class="bi bi-heart text-muted"></i>
            </button>
        </div>
    </div>

    {{-- 3. TEXTES : Alignés sur le CSS Article --}}
    <div class="px-1">
        <h6 class="product-title fw-600 text-dark mb-1 text-truncate">{{ $echange->name }}</h6>
        
        <div class="product-price fw-800 text-primary-indigo mb-1">
            À ÉCHANGER
        </div>

        <div class="text-muted mb-1 fs-xs">
            <i class="bi bi-hand-index-thumb me-1"></i> Main propre
        </div>

        <div class="text-muted-light d-flex justify-content-between align-items-center font-xs">
            <span class="text-truncate" style="max-width: 65%;">
                <i class="bi bi-geo-alt me-1"></i>{{ $echange->city->name ?? 'France' }}
            </span>
            <span class="flex-shrink-0">{{ $echange->created_at->diffForHumans(null, true) }}</span>
        </div>
    </div>
</div>
<style>
    /* Force l'alignement horizontal du Swiper */
    .categorySwiper {
        width: 100%;
        height: auto;
        overflow: hidden; /* Cache ce qui dépasse du conteneur parent */
        position: relative;
    }

    .categorySwiper .swiper-wrapper {
        display: flex !important; /* Force l'alignement en ligne */
        flex-direction: row !important;
    }

    .categorySwiper .swiper-slide {
        /* Ne pas mettre de width fixe ici, Swiper s'en occupe via JS */
        height: auto;
        flex-shrink: 0; /* Empêche les cartes de s'écraser */
    }

    /* Ratio 4:5 Portrait */
    .photo-wrapper-portrait {
        width: 100%;
        padding-top: 125%; /* H/W = 5/4 = 1.25 */
        position: relative;
    }

    .article-image-processed {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        object-fit: cover;
    }

    /* Supprime les marges Bootstrap qui pourraient forcer le passage à la ligne */
    .categorySwiper .product-item-container {
        margin: 0 !important;
        width: 100% !important; /* La largeur est gérée par le slide */
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var swiper = new Swiper(".categorySwiper", {
            // Paramètres par défaut (Mobile)
            slidesPerView: 2.2, // Affiche 2 slides complets + 20% du suivant
            spaceBetween: 12,   // Espace entre les cartes
            centeredSlides: false,
            grabCursor: true,
            
            // Pagination (les petits points en bas)
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },

            // Ajustement selon la taille de l'écran
            breakpoints: {
                // Quand l'écran est >= 768px (Tablette)
                768: {
                    slidesPerView: 3.2,
                    spaceBetween: 20
                },
                // Quand l'écran est >= 1024px (Desktop)
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 25,
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                    },
                }
            }
        });
    });
</script>