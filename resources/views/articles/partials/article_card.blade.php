<div class="card h-100 shadow-sm clickable-card" data-href="{{ route('articles.show', $article->id) }}">
    <div class="position-relative">
        {{-- Image principale --}}
        <img src="{{ $article->main_photo }}" class="card-img-top object-fit-cover" alt="{{ $article->name }}">

        {{-- Badge Urgent ou Premium --}}
        @if($article->is_urgent)
            <span class="badge rounded-pill bg-danger text-light position-absolute top-0 start-0 m-2">🚨 Urgent</span>
        @elseif($article->is_premium)
            <span class="badge rounded-pill bg-warning text-dark position-absolute top-0 start-0 m-2">⭐ Premium</span>
        @endif

        {{-- Bouton favoris --}}
        <div class="position-absolute top-0 end-0 p-2" onclick="event.stopPropagation()">
            @auth
                <form id="favorite-form-{{ $article->id }}" action="{{ route('articles.favorite', $article) }}" method="POST" class="d-inline">
                    @csrf
                    @if(auth()->user()->favoriteArticles->contains($article))
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm btn-favorite">
                            <i class="bi bi-heart-fill text-danger fs-5"></i>
                        </button>
                    @else
                        <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm btn-favorite">
                            <i class="bi bi-heart text-muted fs-5"></i>
                        </button>
                    @endif
                </form>
            @endauth
        </div>
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title text-truncate">{{ $article->name }}</h5>
        <p class="card-text text-muted mb-2">{{ Str::limit($article->description, 50) }}</p>
        
        <div class="d-flex justify-content-between align-items-center mt-auto">
            <strong class="text-primary">{{ number_format($article->price, 2) }} €</strong>
            <small class="text-muted">
                <i class="bi bi-geo-alt"></i> {{ $article->city->name ?? 'Ville inconnue' }}
            </small>
        </div>
    </div>
</div>
