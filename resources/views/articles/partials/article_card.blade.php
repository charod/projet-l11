<div class="col">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 article-card position-relative transition-hover" 
         data-href="{{ route('articles.show', $article->id) }}"
         onclick="window.location.href = this.getAttribute('data-href')">

        <!-- Photo uniformisée avec crop + filtre léger -->
        <div class="position-relative overflow-hidden" style="height: 220px; background: #f8f9fa;">
            <img src="{{ $article->main_photo }}" 
                 class="w-100 h-100 object-fit-cover article-img"
                 alt="{{ $article->name }}"
                 loading="lazy">

            <!-- Overlay subtil pour contraste + badge urgent/premium -->
            <div class="position-absolute inset-0 bg-gradient-to-b from-black/30 to-black/60"></div>

            @if($article->is_urgent)
                <span class="badge bg-danger text-white position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 shadow">
                    🚨 Urgent
                </span>
            @elseif($article->is_premium)
                <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 shadow">
                    ⭐ Premium
                </span>
            @endif

            <!-- Favori (zone pouce droite, one-handed) -->
            <div class="position-absolute top-0 end-0 m-3" onclick="event.stopPropagation()">
                @auth
                    <form action="{{ route('articles.favorite', $article) }}" method="POST" class="favorite-form">
                        @csrf
                        @if(auth()->user()->favoriteArticles->contains($article))
                            @method('DELETE')
                            <button type="submit" class="btn btn-light rounded-circle p-2 shadow-sm favorite-btn active">
                                <i class="bi bi-heart-fill text-danger fs-5"></i>
                            </button>
                        @else
                            <button type="submit" class="btn btn-light rounded-circle p-2 shadow-sm favorite-btn">
                                <i class="bi bi-heart text-muted fs-5"></i>
                            </button>
                        @endif
                    </form>
                @endauth
            </div>
        </div>

        <!-- Contenu texte -->
        <div class="card-body p-3 d-flex flex-column">
            <h5 class="fw-bold text-white text-truncate mb-2 article-title" style="font-size: 1.1rem; line-height: 1.3;">
                {{ $article->name }}
            </h5>

            <p class="text-white-75 small mb-3 text-truncate" style="font-size: 0.9rem;">
                {{ Str::limit($article->description, 60) }}
            </p>

            <!-- Prix ultra dominant + ville/date -->
            <div class="mt-auto d-flex justify-content-between align-items-center">
                <div class="fw-bold text-warning fs-4 price-dominant">
                    {{ number_format($article->price, 0, ',', ' ') }} €
                </div>

                <div class="text-white-75 small d-flex align-items-center">
                    <i class="bi bi-geo-alt me-1"></i>
                    {{ $article->city->name ?? 'France' }}
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .article-card {
    transition: all 0.3s ease;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
}

.article-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.article-img {
    transition: transform 0.4s ease;
    filter: brightness(0.95) contrast(1.05) saturate(1.1);
}

.article-card:hover .article-img {
    transform: scale(1.08);
}

.article-title {
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 6px rgba(0,0,0,0.6);
}

.price-dominant {
    font-size: 1.4rem !important;
    font-weight: 800;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 6px rgba(0,0,0,0.4);
}

.favorite-btn {
    transition: transform 0.2s ease;
}

.favorite-btn:hover {
    transform: scale(1.15);
}

.favorite-btn.active i {
    animation: pulse-heart 1.2s infinite;
}

@keyframes pulse-heart {
    0%   { transform: scale(1); }
    50%  { transform: scale(1.3); }
    100% { transform: scale(1); }
}

/* One-handed mobile optimization */
@media (max-width: 576px) {
    .article-card {
        margin-bottom: 1.5rem;
    }
    .favorite-btn {
        width: 44px !important;
        height: 44px !important;
        padding: 0 !important;
    }
    .favorite-btn i {
        font-size: 1.4rem !important;
    }
    .price-dominant {
        font-size: 1.6rem !important;
    }
}
</style>