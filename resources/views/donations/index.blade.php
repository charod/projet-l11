@extends('layouts.app2')

@section('content')
<div class="container py-5">
    <!-- Titre principal -->
    <div class="text-center mb-5">
        <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-lg" 
             style="width: 130px; height: 130px;">
            <i class="bi bi-gift-fill fs-1"></i>
        </div>
        <h1 class="display-4 fw-bold text-danger mb-3">Dons gratuits</h1>
        <p class="lead text-muted fs-5">
            Trouvez des objets offerts gratuitement près de chez vous
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Formulaire de recherche + filtres -->
    <form action="{{ route('donations.index') }}" method="GET" class="mb-5 p-4 bg-white rounded-4 shadow-lg border">
        <div class="row g-3 align-items-end">

            <!-- Recherche par mot-clé -->
            <div class="col-lg-5">
                <label class="form-label fw-bold text-primary">
                    <i class="bi bi-search me-2"></i>Que cherchez-vous ?
                </label>
                <div class="input-group input-group-lg">
                    <input type="text" 
                           name="query" 
                           class="form-control rounded-pill shadow-sm" 
                           placeholder="ex: canapé, jouet, vélo..." 
                           value="{{ request('query') }}">
                    <button type="submit" class="btn btn-danger rounded-pill px-5">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <!-- Catégorie -->
            <div class="col-lg-4">
                <label class="form-label fw-bold text-primary">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Catégorie
                </label>
                <select name="category_id" class="form-select form-select-lg rounded-pill shadow-sm">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Proximité -->
            <div class="col-lg-3">
                <label class="form-label fw-bold text-primary">
                    <i class="bi bi-geo-alt-fill me-2"></i>Localisation
                </label>
                <button type="button" class="btn btn-outline-danger btn-lg w-100 rounded-pill shadow-sm" 
                        data-bs-toggle="modal" data-bs-target="#nearbyModal">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Près de moi
                </button>
            </div>
        </div>

        <!-- Bouton effacer filtres -->
        @if(request()->hasAny(['query', 'category_id', 'lat', 'radius']))
            <div class="text-center mt-3">
                <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-x-circle me-2"></i>Effacer les filtres
                </a>
            </div>
        @endif
    </form>

    <!-- Résultats -->
    @if($donations->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-inbox fs-1 text-muted mb-4"></i>
            <h3 class="text-muted">Aucun don trouvé</h3>
            <p class="text-muted">
                Essayez avec d'autres mots-clés ou élargissez votre recherche.
            </p>
            <a href="{{ route('donations.index') }}" class="btn btn-outline-primary mt-3">
                Voir tous les dons
            </a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
            @foreach($donations as $donation)
                <div class="col">
                    <div class="card h-100 border-0 shadow rounded-4 overflow-hidden position-relative hover-lift">
                        
                        <!-- Badge DON -->
                        <div class="position-absolute top-0 start-0 m-3 z-3">
                            <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill shadow animate__animated animate__pulse animate__infinite">
                                <i class="bi bi-gift-fill me-1"></i> DON
                            </span>
                        </div>

                        <!-- Photo -->
                        <a href="{{ route('donations.show', $donation) }}" class="text-decoration-none">
                            @if($donation->photos->isNotEmpty())
                                <img src="{{ $donation->photos->first()->url }}" 
                                     class="card-img-top" 
                                     style="height: 220px; object-fit: cover;"
                                     alt="{{ $donation->name }}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i class="bi bi-gift fs-1 text-muted"></i>
                                </div>
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title fw-bold text-dark mb-2">
                                {{ Str::limit($donation->name, 40) }}
                            </h5>
                            <p class="text-muted small mb-3 flex-grow-1">
                                {{ Str::limit($donation->description, 80) }}
                            </p>

                            <div class="d-flex justify-content-between align-items-end">
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $donation->city->name ?? 'Non précisé' }}
                                </small>
                                <small class="text-muted">
                                    {{ $donation->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>

                        <!-- Favori -->
                        @auth
                            <div class="position-absolute top-0 end-0 m-3">
                                <form action="{{ route('donations.favorite', $donation) }}" method="POST" class="favorite-form">
                                    @csrf
                                    @if(auth()->user()->favoriteDonations->contains($donation))
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle shadow">
                                            <i class="bi bi-heart-fill text-danger"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle shadow">
                                            <i class="bi bi-heart text-muted"></i>
                                        </button>
                                    @endif
                                </form>
                            </div>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            {{ $donations->withQueryString()->links() }}
        </div>
    @endif
</div>

{{-- MODAL PROXIMITÉ --}}
@include('partials.nearby_modal', ['route' => 'donations.index'])

{{-- STYLE LUXE --}}
<style>
.hover-lift {
    transition: all 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(220,53,69,0.25) !important;
}
</style>

{{-- SCRIPT FAVORIS AJAX --}}
<script>
document.querySelectorAll('.favorite-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const isDelete = !!form.querySelector('input[name="_method"]');
        
        fetch(form.action, {
            method: isDelete ? 'DELETE' : 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            const icon = form.querySelector('i');
            if (data.is_favorite) {
                icon.classList.replace('bi-heart', 'bi-heart-fill');
                icon.classList.replace('text-muted', 'text-danger');
            } else {
                icon.classList.replace('bi-heart-fill', 'bi-heart');
                icon.classList.replace('text-danger', 'text-muted');
            }
        });
    });
});
</script>
@endsection