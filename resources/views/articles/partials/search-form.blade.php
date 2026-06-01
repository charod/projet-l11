
    {{-- BARRE DE RECHERCHE : affichée UNIQUEMENT si on n'est PAS en recherche --}}
    
    @if(!request()->filled('query'))
        <form action="{{ route('articles.index') }}" method="GET" class="search-form mb-2 mb-md-3">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 position-relative" style="z-index: 1050;">
                    <div class="input-group input-group-lg border-0 shadow-lg rounded-pill overflow-hidden bg-white">
                        <input type="text" name="query" id="searchQuery" class="form-control border-0 px-4 search-input" 
                               placeholder="Que recherchez-vous ?" value="{{ request('query') }}">
                        <button type="submit" class="btn btn-primary search-btn flex-shrink-0 d-flex align-items-center justify-content-center">
                            <i class="bi bi-search me-0 me-md-2"></i> 
                            <span class="d-none d-md-inline">Rechercher</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @endif

    {{-- ZONE DE RECHERCHE ACTIVE : affichée UNIQUEMENT si on est en recherche --}}
    @if(request()->filled('query'))
     {{-- FORMULAIRE DE FILTRES --}}
                <form action="{{ route('articles.index') }}" method="GET" class="filters-form">
                    {{-- Champ caché pour conserver la query --}}
                    <input type="hidden" name="query" value="{{ request('query') }}">
                    
                    {{-- OPTIONS DE RECHERCHE RAFFINÉES --}}
                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-center py-2 mb-3">
                        {{-- Pill: Catégories --}}
                        <div class="dropdown">
                            <button class="btn btn-filter-pill dropdown-toggle {{ request('category_id') ? 'border-primary text-primary' : '' }}" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-tag me-1"></i> 
                                {{ $categories->firstWhere('id', request('category_id'))->name ?? 'Catégories' }}
                            </button>
                            <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                                <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['category_id' => '']) }}">Toutes</a></li>
                                @foreach($categories as $category)
                                    <li><a class="dropdown-item rounded-3 {{ request('category_id') == $category->id ? 'active' : '' }}" 
                                           href="{{ request()->fullUrlWithQuery(['category_id' => $category->id]) }}">{{ $category->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- SECTION AUTO SPECIFIQUE (ID 11) --}}
                        @if(request('category_id') == 11)
                            <div class="dropdown">
                                <button class="btn btn-filter-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-calendar3 me-1"></i> 
                                    {{ request('year_min') || request('year_max') ? request('year_min').'-'.request('year_max') : 'Année' }}
                                </button>
                                <div class="dropdown-menu shadow-lg border-0 rounded-4 p-3" style="min-width: 280px;">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Période de mise en circulation</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="number" name="year_min" class="form-control form-control-sm border-light bg-light rounded-3" placeholder="Min" value="{{ request('year_min') }}" onchange="location.href=updateQueryString('year_min', this.value)">
                                        <span class="text-muted">-</span>
                                        <input type="number" name="year_max" class="form-control form-control-sm border-light bg-light rounded-3" placeholder="Max" value="{{ request('year_max') }}" onchange="location.href=updateQueryString('year_max', this.value)">
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-filter-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear-wide-connected me-1"></i> Technique
                                </button>
                                <div class="dropdown-menu shadow-lg border-0 rounded-4 p-3" style="min-width: 300px;">
                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Transmission</label>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @foreach(['manuelle' => 'Manuelle', 'automatique' => 'Auto'] as $val => $label)
                                            <a href="{{ request()->fullUrlWithQuery(['transmission' => $val]) }}" 
                                               class="price-chip {{ request('transmission') == $val ? 'active' : '' }}">
                                                {{ $label }}
                                            </a>
                                        @endforeach
                                    </div>

                                    <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Carburant</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach(['essence', 'diesel', 'hybride', 'electrique'] as $f)
                                            <a href="{{ request()->fullUrlWithQuery(['fuel_type' => $f]) }}" 
                                               class="price-chip {{ request('fuel_type') == $f ? 'active' : '' }} text-capitalize">
                                                {{ $f }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Pill: Localisation --}}
                        <button type="button" class="btn btn-filter-pill" data-bs-toggle="modal" data-bs-target="#nearbyModal">
                            <i class="bi bi-geo-alt me-1"></i> Autour de moi
                        </button>

                        {{-- Pill: Prix --}}
                        <div class="dropdown">
                            <button class="btn btn-filter-pill dropdown-toggle {{ request('price_max') ? 'border-primary text-primary' : '' }}" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-currency-euro me-1"></i> {{ request('price_max') ? number_format(request('price_max'), 0, '.', ' ').'€ max' : 'Prix' }}
                            </button>
                            <div class="dropdown-menu shadow-lg border-0 rounded-4 p-3" style="min-width: 220px;">
                                <label class="small fw-bold text-muted text-uppercase mb-2 d-block">Budget Maximum</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @php $prices = request('category_id') == 11 ? [5000, 10000, 20000, 30000, 50000] : [10, 20, 50, 100, 500]; @endphp
                                    @foreach($prices as $p)
                                        <a href="{{ request()->fullUrlWithQuery(['price_max' => $p]) }}" 
                                           class="price-chip {{ request('price_max') == $p ? 'active' : '' }}">
                                            {{ number_format($p, 0, '.', ' ') }}€
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Pill: Tri --}}
                        <div class="dropdown">
                            <button class="btn btn-filter-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-sort-down me-1"></i> Tri
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2">
                                <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['sort_by' => 'price_asc']) }}">Prix croissant</a></li>
                                <li><a class="dropdown-item rounded-3" href="{{ request()->fullUrlWithQuery(['sort_by' => 'date_desc']) }}">Plus récents</a></li>
                            </ul>
                        </div>

                        {{-- Bouton Effacer : Apparaît si n'importe quel filtre est actif --}}
                        @if(request()->anyFilled(['category_id', 'price_max', 'sort_by', 'year_min', 'transmission', 'fuel_type']))
                            <a href="{{ route('articles.index', ['query' => request('query')]) }}" class="btn btn-link btn-sm text-danger text-decoration-none">
                                <i class="bi bi-x-circle"></i> Effacer les filtres
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL DE LOCALISATION --}}
    <div class="modal fade" id="nearbyModal" tabindex="-1" aria-labelledby="nearbyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form id="nearbyForm" action="{{ route('articles.nearby') }}" method="GET">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-800 mb-0">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>Localisation
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>

                    <div class="modal-body">
                        {{-- Catégorie --}}
                        <div class="mb-3">
                            <label for="nearbyCategorySelect" class="fw-600 small text-muted mb-2">Catégorie</label>
                            <select name="category_id" id="nearbyCategorySelect" class="form-select border rounded-3 py-2 shadow-none">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Options Rapides --}}
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button type="button" class="btn btn-outline-primary w-100 rounded-pill py-2 fw-600" id="btn-use-location">
                                <i class="bi bi-cursor-fill me-2"></i>Autour de moi
                            </button>
                            <button type="submit" 
                                    onclick="this.form.action='{{ route('articles.index') }}'; this.form.submit();" 
                                    class="btn btn-light w-100 rounded-pill py-2 fw-600 border shadow-sm">
                                <i class="bi bi-map me-2"></i>Toute la France
                            </button>
                        </div>

                        <hr class="my-3 opacity-50">

                        {{-- Recherche par ville --}}
                        <div class="position-relative mb-3">
                            <label class="fw-600 small text-muted mb-2">Rechercher une ville</label>
                            <div class="input-group border rounded-3 bg-white px-2">
                                <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="city-autocomplete" class="form-control border-0 shadow-none py-2"
                                       placeholder="Ex: Paris, Lyon..." autocomplete="off">
                            </div>
                            <div id="city-suggestions" class="list-group position-absolute w-100 shadow rounded-3 d-none"
                                 style="z-index: 1060; top: 100%; margin-top: 4px;">
                            </div>
                        </div>

                        {{-- Périmètre (caché par défaut) --}}
                        <div id="radius-bloc" class="mb-3" style="display: none;">
                            <label class="fw-600 small text-muted mb-2 d-flex justify-content-between">
                                <span><i class="bi bi-arrows-fullscreen me-1"></i>Périmètre</span>
                                <strong class="text-primary"><span id="radiusValueDisplay">10</span> km</strong>
                            </label>
                            
                            <input type="range" class="form-range accent-indigo" name="radius" id="radiusSlider" 
                                   min="1" max="200" step="5" value="10">
                            
                            <div class="d-flex justify-content-between small text-muted mt-1">
                                <span>1 km</span>
                                <span>100 km</span>
                                <span>200 km</span>
                            </div>
                        </div>

                        {{-- Champs cachés pour l'envoi au Controller --}}
                        <input type="hidden" name="lat" id="nearby-lat">
                        <input type="hidden" name="lng" id="nearby-lng">
                        
                        {{-- Si on est en recherche, on conserve la query --}}
                        @if(request()->filled('query'))
                            <input type="hidden" name="query" value="{{ request('query') }}">
                        @endif
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-700 py-2">
                            Appliquer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>