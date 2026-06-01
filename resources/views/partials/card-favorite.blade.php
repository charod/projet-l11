@php
    $isArticle = isset($item->price);
    $modelName = class_basename($item); 
    $isDonation = ($modelName === 'Donation'); 
    $isEchange = ($modelName === 'Echange');
    
    $typeLabel = $isArticle ? 'Article' : ($isDonation ? 'Don' : 'Échange');
    $badgeClass = $isArticle ? 'bg-primary' : ($isDonation ? 'bg-success' : 'bg-warning text-dark');
    
    $detailRoute = $isArticle ? route('articles.show', $item->id) : ($isDonation ? route('donations.show', $item->id) : route('echanges.show', $item->id));
    $favoriteRoute = $isArticle ? route('articles.favorite', $item->id) : ($isDonation ? route('donations.favorite', $item->id) : route('echanges.favorite', $item->id));

    $firstPhoto = $item->photos->first();
    $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : null;
    
    // Correction de la méthode selon ton besoin controller
    $formMethod = $isDonation ? 'POST' : 'DELETE';
@endphp

<div class="card border-0 bg-transparent h-100 favorite-card-vinted position-relative" id="favorite-item-{{ $item->id }}">
    {{-- Lien global sur la carte (sauf sur le bouton favoris) --}}
    <a href="{{ $detailRoute }}" class="stretched-link"></a>

    {{-- 1. SECTION IMAGE --}}
    <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm" style="height: 190px; z-index: 1;">
        @if($imageSrc)
            <img src="{{ $imageSrc }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->name }}">
        @else
            <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                <i class="bi bi-image text-muted fs-1"></i>
            </div>
        @endif

        {{-- Badge Type (Haut gauche) --}}
        <div class="position-absolute top-0 start-0 m-2">
            <span class="badge {{ $badgeClass }} rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.6rem; font-weight: 600;">
                {{ strtoupper($typeLabel) }}
            </span>
        </div>

        {{-- Bouton Favoris (Haut droite) --}}
        <div class="position-absolute top-0 end-0 m-2" style="z-index: 5;">
            <form action="{{ $favoriteRoute }}" method="POST" class="favorite-toggle-form">
                @csrf
                @method($formMethod) 
                <button type="submit" class="btn btn-white shadow-sm rounded-circle d-flex align-items-center justify-content-center p-0" 
                        style="width: 32px; height: 32px; border: none; background: white !important;">
                    <i class="bi bi-heart-fill text-danger" style="font-size: 0.9rem;"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- 2. SECTION INFOS --}}
    <div class="px-1" style="z-index: 2;">
        <h6 class="text-dark mb-0 text-truncate fw-500" style="font-size: 0.95rem; letter-spacing: -0.2px;">
            {{ $item->name }}
        </h6>
        
        <div class="fw-bold text-dark my-1" style="font-size: 1.1rem;">
            @if($isArticle)
                {{ number_format($item->price, 0, ',', ' ') }} €
            @else
                <span class="text-success small fw-600">{{ $isDonation ? 'Don gratuit' : 'Échange' }}</span>
            @endif
        </div>

        <div class="text-muted d-flex align-items-center" style="font-size: 0.75rem; opacity: 0.8;">
            <span class="text-truncate">{{ $item->city->name ?? 'France' }}</span>
            <span class="mx-1 text-secondary">•</span>
            <span>{{ $item->created_at ? $item->created_at->diffForHumans() : 'Récemment' }}</span>
        </div>
    </div>
</div>

<style>
    /* Style Leboncoin / Vinted */
    .favorite-card-vinted {
        transition: transform 0.2s ease;
        cursor: pointer;
    }

    .favorite-card-vinted:hover {
        transform: translateY(-3px);
    }

    /* Empêcher le stretched-link de bloquer le bouton favoris */
    .favorite-toggle-form {
        position: relative;
        z-index: 10;
    }

    .favorite-card-vinted .fw-500 {
        font-weight: 500;
    }

    .favorite-card-vinted .object-fit-cover {
        object-fit: cover;
    }

    /* Supprime l'effet bleu Bootstrap sur les liens */
    .favorite-card-vinted a {
        text-decoration: none !important;
        color: inherit;
    }
</style>