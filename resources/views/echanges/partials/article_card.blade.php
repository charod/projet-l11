<div class="col">
    <div class="card h-100 shadow-sm">
        @if($echange->photos->isNotEmpty())
        <div class="position-relative">
            <img src="{{ $echange->photos->first()->url }}" class="card-img-top object-fit-cover" style="height: 200px;" alt="{{ $article->name }}">
            
            <!-- Bouton favori -->
            <div class="position-absolute top-0 end-0 p-2">
                <form action="{{ route('echange.favorite', $echange) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 btn-favorite">
                        <i class="bi bi-heart-fill fs-5"></i>
                    </button>
                </form>
            </div>
            
            @if($echange->photos->count() > 1)
                <span class="position-absolute bottom-0 end-0 bg-white px-2 py-1 m-1 rounded-circle border">
                    {{ $echange->photos->count() }} <i class="bi bi-images"></i>
                </span>
            @endif
        </div>
        @else
        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
            <span class="text-muted">Aucune photo</span>
        </div>
        @endif

        <div class="card-body">
            <h5 class="card-title">{{ $echange->name }}</h5>
            <p class="card-text text-muted small">{{ Str::limit($echange->description, 60) }}</p>
          
            <div class="d-flex justify-content-between align-items-center mt-3">
                <strong class="text-primary">{{ number_format($echange->price, 2) }} €</strong>
                <small class="text-muted">
                    @if($echange->city)
                        <i class="bi bi-geo-alt"></i> {{ $echange->city->name }}
                    @endif
                </small>
            </div>
        </div>

        <div class="card-footer bg-white border-top-0">
            <a href="{{ route('echanges.show', $echange->id) }}" class="btn btn-sm btn-outline-primary w-100">
                Voir l'article
            </a>
        </div>
    </div>
</div>