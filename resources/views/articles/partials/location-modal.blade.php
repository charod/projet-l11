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
