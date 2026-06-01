             @php
    use App\Enums\EchangeStatus;
@endphp
<div class="container py-4">
    <h1 class="mb-4 text-center text-primary">Découvrez nos échanges</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

  @php 
    $hasQuery = request()->has('query') && filled(request('query')); 
    $currentCategoryId = request('category_id');
@endphp

<form action="{{ route('echanges.search') }}" method="GET" class="mb-5 search-form-container">
    <div class="row justify-content-center">
        {{-- BARRE DE RECHERCHE PRINCIPALE --}}
        <div class="col-12 col-lg-8 position-relative" style="z-index: 1050;">
            <div class="input-group input-group-lg border-0 shadow-lg rounded-pill overflow-hidden bg-white">
                <input type="text" name="query" id="searchQuery" class="form-control border-0 px-4 search-input" 
                       placeholder="Que recherchez-vous en échange ?" value="{{ request('query') }}">
                
                {{-- BOUTON FILTRES (Visible seulement si une recherche est lancée ou si on veut forcer l'affichage) --}}
                <button class="btn btn-link text-decoration-none border-start px-3 py-0" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-sliders2 text-primary"></i>
                    <span class="ms-2 d-none d-md-inline text-dark fw-medium">Filtres</span>
                </button>

                <button type="submit" class="btn btn-primary search-btn flex-shrink-0 d-flex align-items-center justify-content-center px-4">
                    <i class="bi bi-search me-0 me-md-2"></i> <span class="d-none d-md-inline">Rechercher</span>
                </button>
            </div>
        </div>

        {{-- OPTIONS DE FILTRAGE (COLLAPSE) --}}
        <div class="collapse {{ $hasQuery || request('category_id') ? 'show' : '' }} mt-3" id="filterCollapse">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-center py-2">
                
                {{-- Pill: Catégories --}}
                <div class="dropdown">
                    <button class="btn btn-filter-pill dropdown-toggle {{ $currentCategoryId ? 'active-pill' : '' }}" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-tag me-1"></i> 
                        {{ $categories->firstWhere('id', $currentCategoryId)->name ?? 'Toutes catégories' }}
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['category_id' => '']) }}">Toutes</a></li>
                        @foreach($categories as $category)
                            <li>
                                <a class="dropdown-item rounded-3 {{ $currentCategoryId == $category->id ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['category_id' => $category->id]) }}">
                                   {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Pill: Localisation (Ouvre votre modale existante) --}}
                <button type="button" class="btn btn-filter-pill {{ request('radius') ? 'active-pill' : '' }}" data-bs-toggle="modal" data-bs-target="#nearbyModal">
                    <i class="bi bi-geo-alt me-1"></i> 
                    {{ request('radius') ? 'Rayon: '.request('radius').'km' : 'Autour de moi' }}
                </button>

                {{-- Pill: Statut de l'échange --}}
                <div class="dropdown">
                    <button class="btn btn-filter-pill dropdown-toggle {{ request('status') ? 'active-pill' : '' }}" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-info-circle me-1"></i> Statut
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['status' => '']) }}">Tous les statuts</a></li>
                        <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['status' => 'available']) }}">Disponible</a></li>
                        <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['status' => 'reserved']) }}">Réservé</a></li>
                    </ul>
                </div>

                {{-- Pill: Trier par --}}
                <div class="dropdown">
                    <button class="btn btn-filter-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sort-down me-1"></i> Trier
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}">Plus récents</a></li>
                        <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['sort' => 'distance']) }}">Les plus proches</a></li>
                    </ul>
                </div>

                {{-- Bouton réinitialiser (Visible si des filtres sont actifs) --}}
                @if($currentCategoryId || request('radius') || request('status'))
                    <a href="{{ route('echanges.index') }}" class="btn btn-sm btn-link text-danger text-decoration-none fw-bold">
                        Effacer tout
                    </a>
                @endif
            </div>
        </div>
    </div>
</form>

    <div class="modal fade" id="nearbyModal" tabindex="-1" aria-labelledby="nearbyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content search-form">
                <form id="nearbyForm" action="{{ route('echanges.nearby') }}" method="GET">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-semibold text-primary" id="nearbyModalLabel">Recherche par Localisation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
