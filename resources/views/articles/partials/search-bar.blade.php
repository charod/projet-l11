@php
    // Vérifie si la route actuelle est 'articles.nearby'
    $routeTarget = request()->routeIs('articles.nearby') ? 'articles.nearby' : 'articles.index';
@endphp

<div class="pt-3 pb-0">
    {{-- BARRE DE RECHERCHE PRINCIPALE --}}
    @if(!request()->filled('query'))
        <form action="{{ route($routeTarget) }}" method="GET" class="search-form mb-4 mb-md-5">
            {{-- CRITIQUE : Garder les coordonnées si on est en mode nearby --}}
            @if(request()->filled('lat'))
                <input type="hidden" name="lat" value="{{ request('lat') }}">
                <input type="hidden" name="lng" value="{{ request('lng') }}">
                <input type="hidden" name="radius" value="{{ request('radius', 10) }}">
            @endif

            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 position-relative" style="z-index: 1050;">
                    <div class="input-group input-group-lg border-0 shadow-lg rounded-pill overflow-hidden bg-white">
                        <input type="text" name="query" class="form-control border-0 px-4 search-input" 
                               placeholder="Que recherchez-vous ?" value="{{ request('query') }}">
                        <button type="submit" class="btn btn-primary search-btn flex-shrink-0">
                            <i class="bi bi-search me-md-2"></i> <span class="d-none d-md-inline">Rechercher</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @endif

    {{-- ZONE DE RECHERCHE ACTIVE + FILTRES --}}
    @if(request()->filled('query'))
        <div class="row justify-content-center mb-0"> {{-- mb-4 devient mb-0 --}}
            <div class="col-12 col-lg-10">
                {{-- On réduit le mb-4 en mb-2 pour coller les filtres au titre --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2"> 
                    <div class="d-flex align-items-center gap-3">
                    @if(!request()->routeIs('articles.nearby'))
                        <i class="bi bi-search fs-5 text-primary"></i> 
                   
                        <h2 class="h6 mb-0 fw-semibold"> {{-- h5 devient h6 pour plus de finesse --}}
                            Résultats pour <span class="text-primary">"{{ request('query') }}"</span>
                            
                                <small class="text-muted ms-2">(Proche de vous)</small>
                            @endif
                        </h2>
                    </div>
                 
                </div>
                <form action="{{ route($routeTarget) }}" method="GET" class="filters-form">
                    <input type="hidden" name="query" value="{{ request('query') }}">
                    {{-- Garder les coordonnées GPS pour les filtres si présentes --}}
                    @if(request()->filled('lat'))
                        <input type="hidden" name="lat" value="{{ request('lat') }}">
                        <input type="hidden" name="lng" value="{{ request('lng') }}">
                        <input type="hidden" name="radius" value="{{ request('radius', 10) }}">
                    @endif
                    
             
                   
                </form>
            </div>
        </div>
    @endif
</div>

{{-- MODAL DE LOCALISATION (le garder ici pour qu'il soit dispo partout) --}}
@include('articles.partials.location-modal')