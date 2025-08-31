<div class="col">
    <div class="card h-100 shadow-sm">
        @if($article->photos->isNotEmpty())
        <div class="position-relative">
            <img src="{{ $article->photos->first()->url }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $article->name }}">
            
            <!-- Bouton favori -->
            <div class="position-absolute top-0 end-0 p-2">
                <form action="{{ route('articles.favorite', $article) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 btn-favorite">
                        <i class="bi bi-heart-fill fs-5"></i>
                    </button>
                </form>
            </div>
            
            @if($article->photos->count() > 1)
                <span class="position-absolute bottom-0 end-0 bg-white px-2 py-1 m-1 rounded-circle border">
                    {{ $article->photos->count() }} <i class="bi bi-images"></i>
                </span>
            @endif
        </div>
        @else
        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
            <span class="text-muted">Aucune photo</span>
        </div>
        @endif

        <div class="card-body">
            <h5 class="card-title">{{ $article->name }}</h5>
            <p class="card-text text-muted small">{{ Str::limit($article->description, 60) }}</p>
          
            <div class="d-flex justify-content-between align-items-center mt-3">
                <strong class="text-primary">{{ number_format($article->price, 2) }} €</strong>
                <small class="text-muted">
                    @if($article->city)
                        <i class="bi bi-geo-alt"></i> {{ $article->city->name }}
                    @endif
                </small>
            </div>
        </div>

        <div class="card-footer bg-white border-top-0">
            <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm btn-outline-primary w-100">
                Voir l'article
            </a>
        </div>
        
    </div>
</div>