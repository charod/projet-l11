@php
    $statusValue = $article->status->value ?? $article->status;
    $isUnavailable = in_array($statusValue, ['sold', 'shipped', 'delivered', 'reserved', 'given', 'completed']);
    
    // --- Logique Avatar Dynamique ---
    $userName = $article->user->name ?? 'Vendeur';
    $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
    $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    $userAvatar = ($article->user && $article->user->avatar) 
        ? asset('storage/avatars/' . $article->user->avatar) 
        : null;
@endphp

<div class="product-item-container {{ $isUnavailable ? 'opacity-75' : '' }} clickable-card hover-lift" 
     data-href="{{ route('articles.show', $article->id) }}"
     onclick="if (!event.target.closest('.favorite-action')) window.location.href = this.getAttribute('data-href')">
    
    {{-- 1. SELLER INFO (Plus discret, style App) --}}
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
                <b class="ms-1 text-dark">{{ $article->user ? number_format($article->user->moyenneAvis(), 1) : '0.0' }}</b>
            </span>
        </div>
    </div>

    {{-- 2. CADRE IMAGE FORMAT 4:5 PORTRAIT AVEC TRAITEMENT --}}
    <div class="position-relative rounded-3 overflow-hidden mb-2 photo-wrapper-portrait shadow-sm-hover">
        
        {{-- Fond neutre gris studio --}}
        <div class="photo-neutral-bg"></div>

        <img src="{{ $article->main_photo }}" 
             class="w-100 h-100 object-fit-cover article-image-processed {{ $isUnavailable ? 'grayscale' : '' }}" 
             alt="{{ $article->name }}"
             loading="lazy">

        {{-- Filtre de lumière subtil --}}
        <div class="image-light-studio-filter"></div>

        {{-- Badge Indisponible repositionné --}}
        @if($isUnavailable)
            <div class="position-absolute inset-0 d-flex align-items-center justify-content-center unavailable-overlay">
                @php
                    $badgeClass = $statusValue === 'sold' ? 'bg-dark' : ($statusValue === 'reserved' ? 'bg-warning text-dark' : 'bg-secondary');
                    $statusLabel = $statusValue === 'sold' ? 'VENDU' : ($statusValue === 'reserved' ? 'RÉSERVÉ' : 'TERMINÉ');
                @endphp
                <span class="badge {{ $badgeClass }} px-3 py-2 border border-white rounded-pill text-uppercase fw-800 fs-xs">{{ $statusLabel }}</span>
            </div>
        @endif

        {{-- Badges Urgent/Premium (Plus petits, style glassmorphism) --}}
        @if(!$isUnavailable)
            <div class="position-absolute top-0 start-0 m-2 z-index-2">
                @if($article->is_urgent)
                    <span class="badge rounded-pill bg-danger glass-badge shadow-sm">Urgent</span>
                @elseif($article->is_premium)
                    <span class="badge rounded-pill bg-warning text-dark glass-badge shadow-sm">Premium</span>
                @endif
            </div>
        @endif

        {{-- Bouton Favoris (Plus grand, ergonomie mobile One-Handed) --}}
<div class="position-absolute top-0 end-0 p-2 favorite-action" style="z-index: 99 !important;">
    @auth
        {{-- AJOUT DE LA CLASSE favorite-form-article ICI --}}
        <form action="{{ route('articles.favorite', $article) }}" method="POST" class="favorite-form-article">
            @csrf
            @if(auth()->user()->favoriteArticles->contains($article))
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                    <i class="bi bi-heart-fill text-danger"></i>
                </button>
            @else
                <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                    <i class="bi bi-heart text-dark"></i>
                </button>
            @endif
        </form>
    @endauth
</div>
    </div>

    {{-- 3. INFOS TEXTE --}}
    <div class="px-1">
        <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 0.95rem;">{{ $article->name }}</h6>
        
        <div class="fw-800 {{ $isUnavailable ? 'text-muted text-decoration-line-through' : 'text-dark' }} mb-1" style="font-size: 1.1rem;">
            {{ number_format((float) $article->price, 0, ',', ' ') }} €
        </div>

        {{-- Livraison / Main Propre Dynamique --}}
        <div class="text-muted mb-1" style="font-size: 12px;">
            @if($article->type_remise === 'main_propre')
                <i class="bi bi-hand-index-thumb me-1"></i> Main propre
            @else
                <i class="bi bi-truck me-1"></i> Livraison possible
            @endif
        </div>

        {{-- Ville & Distance --}}
        <div class="text-muted small mb-1" style="font-size: 11px;">
            <i class="bi bi-geo-alt me-1"></i> {{ $article->city->name ?? 'France' }}
            @if(isset($article->distance))
                • <span class="text-primary-indigo fw-700">à {{ ceil($article->distance) }} km</span>
            @endif
        </div>

        {{-- Date --}}
        <div class="text-muted" style="font-size: 11px;">
            {{ $article->created_at->diffForHumans() }}
        </div>
    </div>
</div>
<style>
    .grayscale { filter: grayscale(100%); transition: filter 0.3s ease; }
    .clickable-card { cursor: pointer; transition: transform 0.2s ease; }
    .clickable-card:hover { transform: translateY(-4px); }
    .bg-indigo-main { background-color: #4f46e5; }
    .text-primary-indigo { color: #4f46e5; }
    .btn-white { background: white; }
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    /* --- TRAITEMENT IMAGE HARMONISÉ --- */
.article-image-processed {
    /* Crop automatique via object-fit-cover déjà présent */
    
    /* Filtres de traitement lumineux */
    filter: brightness(1.02) contrast(1.05) saturate(1.1);
    transition: all 0.3s ease;
}

/* Overlay pour donner un aspect "lumière de studio" */
.image-light-filter {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: radial-gradient(circle at center, transparent 30%, rgba(255,255,255,0.05) 100%);
    pointer-events: none;
    z-index: 1;
}

/* Effet au survol : on retire un peu de filtre pour dynamiser */
.clickable-card:hover .article-image-processed {
    filter: brightness(1.1) contrast(1.1) saturate(1.2);
    transform: scale(1.05); /* Zoom léger dans le cadre */
}

/* Fond de secours si l'image a des bords (si tu changeais object-fit en contain) */
.photo-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 0 15px rgba(0,0,0,0.02); /* Ombre interne pour la profondeur */
}

/* Adaptation pour les images indisponibles */
.grayscale { 
    filter: grayscale(100%) opacity(0.6) !important; 
}
/* --- FORMAT 4:5 PORTRAIT & CROP CENTRÉ --- */
.photo-wrapper-portrait {
    width: 100%;
    /* L'astuce magique pour le format 4:5 pur CSS */
    padding-top: 125%; /* (5 / 4) * 100% */
    position: relative;
    background-color: #f1f5f9; /* Gris neutre Slate 100 */
    border: 1px solid rgba(0,0,0,0.03); /* Légère bordure de secours */
}

/* On force l'image à remplir le conteneur 4:5 */
.article-image-processed {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover; /* CROP CENTRÉ AUTOMATIQUE */
    object-position: center; /* Assure que le centre est privilégié */
    
    /* Traitement visuel premium */
    filter: brightness(1.02) contrast(1.03) saturate(1.05);
    transition: transform 0.6s cubic-bezier(0.33, 1, 0.68, 1), filter 0.3s ease;
    z-index: 2;
}

/* Micro-Animation : Zoom dans le cadre au survol */
.clickable-card:hover .article-image-processed {
    transform: scale(1.08); /* Zoom léger */
    filter: brightness(1.05) contrast(1.05); /* Plus de lumière */
}

/* Fond neutre s'affichant si l'image charge mal */
.photo-neutral-bg {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background-color: #f1f5f9;
    background-image: radial-gradient(circle at center, rgba(255,255,255,0.2) 0%, rgba(0,0,0,0.02) 100%);
    z-index: 1;
}

/* Filtre lumière studio */
.image-light-studio-filter {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 40%;
    background: linear-gradient(to bottom, rgba(255,255,255,0.1) 0%, transparent 100%);
    pointer-events: none;
    z-index: 3;
}

/* --- AJUSTEMENTS ERGONOMIQUES & STYLE (One-Handed) --- */

.avatar-vendeur { width: 22px; height: 22px; border: 1px solid rgba(0,0,0,0.05); }
.initials-vendeur { font-size: 9px; }
.name-vendeur { max-width: 90px; }
.text-indigo-night { color: #1e1b4b; }
.text-muted-light { color: #94a3b8; }
.shadow-sm-hover { transition: box-shadow 0.3s ease; }
.clickable-card:hover .shadow-sm-hover { box-shadow: 0 5px 15px rgba(0,0,0,0.08) !important; }

/* Bouton favoris premium "App Style" */
.btn-fav-processed {
    width: 36px; height: 36px;
    background: rgba(255, 255, 255, 0.85) !important;
    backdrop-filter: blur(4px);
    border: none !important;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.btn-fav-processed:active { transform: scale(0.85); background: white !important; }
.btn-fav-processed.active { color: white !important; background: white !important; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }

/* Badges subtils (Glassmorphism) */
.glass-badge {
    backdrop-filter: blur(3px);
    background: rgba(255, 255, 255, 0.7);
    border: 1px solid rgba(255,255,255,0.3);
    font-weight: 700; font-size: 0.6rem; text-transform: uppercase;
}
.bg-danger.glass-badge { color: #b91c1c; }
.bg-warning.glass-badge { color: #a16207; }

/* Grayscale pour produits indisponibles */
.grayscale { 
    filter: grayscale(100%) opacity(0.5) contrast(0.8) !important; 
}
.unavailable-overlay {
    background: rgba(30, 27, 75, 0.2);
    backdrop-filter: blur(1px);
    z-index: 5;
}
category-section {
    padding-left: 0 !important;
    padding-right: 0 !important;
}

.swiper {
    width: 100%;
    margin-left: 0;
    margin-right: 0;
}

.swiper-slide {
    /* Ajustez selon le nombre de cartes que vous voulez voir */
    width: auto; 
    display: flex;
    justify-content: flex-start;
}
/* Utilitaires de texte compacts */
.fs-xs { font-size: 0.7rem; }
.font-xs { font-size: 0.75rem; }
.product-title { font-size: 0.9rem; letter-spacing: -0.2px; }
.product-price { font-size: 1.05rem; letter-spacing: -0.5px; color: #1e1b4b; }
</style>
