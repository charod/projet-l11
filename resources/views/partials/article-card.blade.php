<div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
    @if($article->is_featured)
        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2 z-index-100">
            <i class="bi bi-star-fill"></i> Mis en avant
        </span>
    @endif

    <div class="card-img-container" style="height: 200px;">
        <img src="{{ $article->main_photo }}" class="card-img-top h-100 w-100 object-fit-cover" alt="Photo de {{ $article->name }}">
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title fw-bold text-truncate">{{ $article->name }}</h5>
        <p class="card-text text-secondary mb-2">{{ Str::limit($article->description, 50) }}</p>
        <div class="mt-auto">
            <div class="d-flex align-items-center mb-2">
                <span class="badge bg-success py-2 px-3 rounded-pill me-2">
                    <i class="bi bi-currency-euro me-1"></i> {{ number_format($article->price, 2) }}
                </span>
                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i> {{ $article->city->name ?? 'N/A' }}</small>
            </div>
            <div class="d-flex align-items-center text-muted mb-2">
                <i class="bi bi-tag me-1"></i>
                <small>{{ $article->category->name }}</small>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 pt-0 pb-3">
        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-primary w-100 rounded-pill">
            <i class="bi bi-eye me-2"></i>Voir l'annonce
        </a>
    </div>
</div>
