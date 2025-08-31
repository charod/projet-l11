@extends('layouts.app')

@section('content')
<style>
    .form-control:focus, .form-select:focus {
        border-color: #6c63ff;
        box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }

    .btn-outline-secondary:hover {
        background-color: #6c63ff;
        color: #fff;
        border-color: #6c63ff;
    }

    #locate-btn.loading::after {
        content: '⏳';
        margin-left: 6px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    .card {
        border-radius: 1rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .card-title {
        color: #6c63ff;
        font-weight: 600;
    }
</style>
<div class="container my-5">

    <!-- Bouton Retour -->
  <div class="mb-4" style="z-index: 9999; position: relative; background: yellow;">
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
        ← Retour
    </a>
</div>


    <h1 class="mb-4 text-center text-primary">Recherche d'articles</h1>


    <form action="{{ route('echanges.search') }}" method="GET" class="row g-3 align-items-end mb-5">
        <div class="col-md-4">
            <label for="query" class="form-label">Mot-clé</label>
            <input type="text" name="query" id="query" value="{{ request('query') }}"
                   class="form-control" placeholder="Nom ou description…">
        </div>

        <div class="col-md-3">
            <label for="category_id" class="form-label">Catégorie</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">Toutes catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label for="radius" class="form-label">Rayon (km)</label>
            <input type="number" id="radius" name="radius"
                   value="{{ request('radius', 10) }}"
                   min="1" max="100" step="1"
                   class="form-control">
        </div>

        <div class="col-md-1 d-grid">
            <button id="locate-btn" type="button" class="btn btn-outline-secondary">
                📍
            </button>
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
    </form>

    @if($echanges->count())
        <div class="row">
            @foreach($echanges as $echange)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($echange->photos->first())
                            <img src="{{ $echange->photos->first()->url }}"
                                 class="card-img-top" style="object-fit:cover; height:200px; border-top-left-radius:1rem; border-top-right-radius:1rem;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $echange->name }}</h5>
                            <p class="card-text text-muted text-truncate">{{ $echange->description }}</p>
                            <p class="mt-auto"><strong>{{ $echange->price }} €</strong></p>
                            <a href="{{ route('echanges.show', $echange->id) }}"
                               class="btn btn-outline-primary btn-sm mt-2">Voir détail</a>
                        </div>
                    </div>
                </div>
                   <div class="position-absolute top-0 end-0 p-2" onclick="event.stopPropagation()">
                        @auth
                            <form id="favorite-form-{{ $echange->id }}" action="{{ route('echanges.favorite', $echange) }}" method="POST" class="d-inline">
                                @csrf
                                @if(auth()->user()->favoriteEchanges->contains($echange))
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
                    
                    
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $echanges->links() }}
        </div>
    @else
        <p class="text-center text-muted">Aucun article ne correspond à votre recherche.</p>
    @endif
</div>

@push('scripts')
<script>
    document.getElementById('locate-btn').addEventListener('click', function () {
        const btn = this;
        btn.classList.add('loading');

        if (!navigator.geolocation) {
            alert('Géolocalisation non supportée');
            btn.classList.remove('loading');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                const lat    = pos.coords.latitude;
                const lng    = pos.coords.longitude;
                const radius = document.getElementById('radius').value || 10;

                window.location.href = `{{ route('echanges.nearby') }}?lat=${lat}&lng=${lng}&radius=${radius}`;
            },
            function (err) {
                console.error('Geolocation error', err);
                alert('Impossible de récupérer la position : ' + err.message);
                btn.classList.remove('loading');
            },
            { timeout: 10000 }
        );
    });
</script>
@endpush

@endsection
