@extends('layouts.app2')

@section('content')
<div class="container py-5">
<div class="search-container mb-4">
    <div class="search-bloc mb-4">

    {{-- Barre de recherche --}}
    <div class="input-group search-bar-fancy mb-3">
        <span class="input-group-text search-icon-left">
            <i class="bi bi-search"></i>
        </span>
        <input type="text" id="main-search" class="form-control search-input-fancy"
               placeholder="Rechercher dans {{ $categoryName }}..."
               value="{{ $search ?? '' }}" autocomplete="off">
        <button class="btn btn-primary px-4 fw-bold rounded-end-pill" id="btn-search-submit">
            Rechercher
        </button>
    </div>

    {{-- Filtres --}}
    <div class="d-flex flex-wrap gap-2 align-items-center">

        {{-- Type --}}
        <div class="dropdown">
            <button class="btn btn-filter-pill dropdown-toggle {{ $type ? 'active' : '' }}"
                    type="button" data-bs-toggle="dropdown">
                <i class="bi bi-tag-fill me-1"></i>
                <span id="label-type">
                    {{ $type === 'article' ? 'Vente' : ($type === 'echange' ? 'Troc' : ($type === 'donation' ? 'Don' : 'Type')) }}
                </span>
            </button>
            <ul class="dropdown-menu shadow border-0 rounded-3 mt-1">
                <li><a class="dropdown-item filter-link" data-key="type" data-value=""><i class="bi bi-grid me-2"></i>Tous</a></li>
                <li><a class="dropdown-item filter-link" data-key="type" data-value="article"><i class="bi bi-bag me-2 text-primary"></i>Vente</a></li>
                <li><a class="dropdown-item filter-link" data-key="type" data-value="echange"><i class="bi bi-arrow-left-right me-2 text-warning"></i>Troc</a></li>
                <li><a class="dropdown-item filter-link" data-key="type" data-value="donation"><i class="bi bi-gift me-2 text-success"></i>Don</a></li>
            </ul>
        </div>

        {{-- Localisation --}}
        <button type="button" class="btn btn-filter-pill {{ $postalCode ? 'active' : '' }}"
                data-bs-toggle="modal" data-bs-target="#locationModal">
            <i class="bi bi-geo-alt-fill me-1"></i>
            <span id="display-location">
                {{ $postalCode ? $postalCode . ($radius > 0 ? " · {$radius} km" : '') : 'Toute la France' }}
            </span>
        </button>

        {{-- Reset --}}
        @if($search || $type || $postalCode)
            <a href="{{ route('explorer.category', $categoryName) }}"
               class="btn btn-filter-pill btn-reset-filters">
                <i class="bi bi-x-lg me-1"></i>Réinitialiser
            </a>
        @endif

    </div>
</div>

{{-- Champs cachés --}}
<input type="hidden" id="hidden-postal-code" value="{{ $postalCode ?? '' }}">
<input type="hidden" id="hidden-radius"      value="{{ $radius ?? 0 }}">

{{-- MODAL LOCALISATION --}}
<div class="modal fade" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-800 mb-0"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Localisation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                {{-- Autour de moi --}}
                <button type="button" class="btn btn-outline-primary w-100 rounded-pill mb-2 py-2 fw-600" id="btn-around-me">
                    <i class="bi bi-cursor-fill me-2"></i>Autour de moi
                </button>

                {{-- Toute la France --}}
                <button type="button" class="btn btn-light w-100 rounded-pill mb-3 py-2 fw-600" id="btn-france-entiere">
                    <i class="bi bi-map me-2"></i>Toute la France
                </button>

                <hr class="my-3">

                {{-- Autocomplétion ville --}}
                <div class="position-relative mb-3">
                    <div class="input-group border rounded-3 bg-white px-2">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="city-autocomplete" class="form-control border-0 shadow-none py-2"
                               placeholder="Ville ou code postal..." autocomplete="off">
                    </div>
                    <div id="city-suggestions"
                         class="list-group position-absolute w-100 shadow rounded-3 d-none"
                         style="z-index: 1060; top: 100%; margin-top: 4px;">
                    </div>
                </div>

                {{-- Périmètre --}}
                <div id="radius-bloc" class="{{ $postalCode ? '' : 'd-none' }}">
                    <label class="fw-600 small text-muted mb-2">
                        <i class="bi bi-arrows-fullscreen me-1"></i>
                        Périmètre : <strong id="radius-label">{{ $radius > 0 ? $radius : 'Exact' }} km</strong>
                    </label>
                    <input type="range" class="form-range accent-indigo" id="radius-range"
                           min="0" max="200" step="5" value="{{ $radius ?? 0 }}">
                    <div class="d-flex justify-content-between small text-muted mt-1">
                        <span>Exact</span>
                        <span>50 km</span>
                        <span>200 km</span>
                    </div>
                </div>

                {{-- Bouton Appliquer --}}
                <button type="button" class="btn btn-primary w-100 rounded-pill mt-3 fw-700 py-2" id="btn-apply-location">
                    Appliquer
                </button>
            </div>
        </div>
    </div>
</div>
    <div class="d-flex align-items-center mb-4 justify-content-between">
         @php 
         
           $categoryIcons = [
            'Mode & Accessoires' => 'bi bi-shirt',
            'Électronique' => 'bi bi-phone',
            'Informatique & High-Tech' => 'bi bi-laptop',
            'Cuisine & Art de la table' => 'bi bi-cup-straw',
            'Santé & Bien-être' => 'bi bi-heart-pulse',
            'Beauté & Cosmétique' => 'bi bi-stars',
            'Voyage & Loisirs' => 'bi bi-umbrella',
            'Finance & Investissements' => 'bi bi-piggy-bank',
            'Immobilier' => 'bi bi-building',
            'Automobile & Motos' => 'bi bi-car-front',
            'Divertissement' => 'bi bi-tv',
            'Meubles' => 'bi bi-cup-straw',
            'Éducation & Formations' => 'bi bi-book',
            'Bricolage & Outillage' => 'bi bi-tools',
            'Jeux vidéo & Gaming' => 'bi bi-controller',
            'Jardinage & Paysagisme' => 'bi bi-tree',
            'Musique & Instruments' => 'bi bi-music-note',
            'Animaux & Animalerie' => 'bi bi-bug',
            'Service & Prestation' => 'bi bi-briefcase',
            'Sport & Fitness' => 'bi bi-basketball',
            'Maison & Déco' => 'bi bi-house',
            'Entreprise & B2B' => 'bi bi-building',
            'Art & Design' => 'bi bi-palette',
            'Enfants & Périculture' => 'bi bi-emoji-smile',
            'Autres' => 'bi bi-grid-fill'
         ];
$iconClass = isset($categoryName) && is_string($categoryName) 
    ? ($categoryIcons[$categoryName] ?? 'bi bi-grid-fill') 
    : 'bi bi-grid-fill';
                  
                @endphp
         <h2 class="fw-bold mb-0 text-indigo-night d-flex align-items-center">
                            <i class="bi {{ $iconClass }} text-primary me-3 fs-4"></i>
                            {{ $categoryName }}
                        </h2>
        <span class="badge bg-soft-indigo px-3 py-2 rounded-pill fw-700 border border-indigo-subtle">
            {{ $annonces->total() }} résultats
        </span>
    </div>

    <div class="row g-4" id="annonces-wrapper">
        @include('search.partials.explore_list')
    </div>

    {{-- Sentinel pour le scroll infini --}}
    <div id="infinite-scroll-trigger" class="text-center py-5">
        <div class="spinner-border text-indigo-main" role="status" id="loading-spinner" style="display: none;">
            <span class="visually-hidden">Chargement...</span>
        </div>
    </div>
</div>

<script>
    let page = 1;
    let loading = false;
    let hasMore = true;

    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting && !loading && hasMore) {
            loadMore();
        }
    }, { threshold: 0.5 });

    observer.observe(document.querySelector('#infinite-scroll-trigger'));

    function loadMore() {
        loading = true;
        page++;
        document.querySelector('#loading-spinner').style.display = 'inline-block';

        // IMPORTANT : On récupère les filtres actuels de l'URL pour ne pas les perdre au scroll
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('page', page);

        fetch(`${window.location.pathname}?${urlParams.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim().length === 0) {
                hasMore = false;
                document.querySelector('#infinite-scroll-trigger').innerHTML = '<p class="text-muted">Fin des résultats.</p>';
                return;
            }
            document.querySelector('#annonces-wrapper').insertAdjacentHTML('beforeend', data);
            loading = false;
            document.querySelector('#loading-spinner').style.display = 'none';
        })
        .catch(() => { loading = false; });
    }

    document.addEventListener('DOMContentLoaded', function () {

    // === ÉTAT GLOBAL ===
    const hiddenPostal  = document.getElementById('hidden-postal-code');
    const hiddenRadius  = document.getElementById('hidden-radius');
    const displayLoc    = document.getElementById('display-location');
    const mainSearch    = document.getElementById('main-search');
    const radiusRange   = document.getElementById('radius-range');
    const radiusLabel   = document.getElementById('radius-label');
    const radiusBloc    = document.getElementById('radius-bloc');
    const cityInput     = document.getElementById('city-autocomplete');
    const suggestions   = document.getElementById('city-suggestions');

    // === FONCTION PRINCIPALE DE RECHERCHE ===
    function triggerSearch() {
        const params = new URLSearchParams(window.location.search);

        const search = mainSearch?.value.trim();
        const postal = hiddenPostal?.value.trim();
        const radius = hiddenRadius?.value;

        if (search)  params.set('search', search);      else params.delete('search');
        if (postal)  params.set('postal_code', postal); else params.delete('postal_code');
        if (radius && radius > 0) params.set('radius', radius); else params.delete('radius');
        params.delete('page');

        window.location.href = `${window.location.pathname}?${params.toString()}`;
    }

    // === BOUTON RECHERCHER ===
    document.getElementById('btn-search-submit')?.addEventListener('click', triggerSearch);
    mainSearch?.addEventListener('keypress', e => { if (e.key === 'Enter') triggerSearch(); });

    // === FILTRES TYPE ===
    document.querySelectorAll('.filter-link').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const params = new URLSearchParams(window.location.search);
            const val = this.dataset.value;
            if (val) params.set(this.dataset.key, val);
            else params.delete(this.dataset.key);
            params.delete('page');
            window.location.href = `${window.location.pathname}?${params.toString()}`;
        });
    });

    // === SLIDER PÉRIMÈTRE ===
    radiusRange?.addEventListener('input', function () {
        const val = parseInt(this.value);
        radiusLabel.textContent = val === 0 ? 'Exact' : `${val} km`;
        hiddenRadius.value = val;
    });

    // === AUTOCOMPLÉTION VILLES ===
  
let cityTimer;
cityInput?.addEventListener('input', function () {
    clearTimeout(cityTimer);
    const q = this.value.trim();
    
    if (q.length < 2) { 
        suggestions.innerHTML = '';
        suggestions.classList.add('d-none'); 
        return; 
    }

    cityTimer = setTimeout(() => {
        // CORRECTION DE L'URL ICI : on retire le /api/
        fetch(`/cities/search?q=${encodeURIComponent(q)}`)
            .then(r => {
                if (!r.ok) throw new Error('Erreur réseau');
                return r.json();
            })
            .then(data => {
                suggestions.innerHTML = '';
                if (!data.length) { 
                    suggestions.classList.add('d-none'); 
                    return; 
                }
                data.forEach(city => {
                    const a = document.createElement('a');
                    a.href = '#';
                    a.className = 'list-group-item list-group-item-action border-0 py-2 px-3';
                    a.innerHTML = `<i class="bi bi-geo-alt me-2 text-muted"></i>
                                   <strong>${city.postal_code}</strong> — ${city.name}`;
                    
                    a.addEventListener('click', e => {
                        e.preventDefault();
                        // Utilise bien city.postal_code et city.name tels que renvoyés par ton JSON
                        selectCity(city.postal_code, `${city.postal_code} — ${city.name}`);
                    });
                    suggestions.appendChild(a);
                });
                suggestions.classList.remove('d-none');
            })
            .catch(err => console.error('Erreur autocomplete:', err));
    }, 300);
});

    function selectCity(code, label) {
        hiddenPostal.value = code;
        cityInput.value    = label;
        displayLoc.textContent = label;
        suggestions.classList.add('d-none');
        radiusBloc?.classList.remove('d-none'); // Afficher le slider
    }

    // === APPLIQUER LA LOCALISATION ===
    document.getElementById('btn-apply-location')?.addEventListener('click', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('locationModal'));
        modal?.hide();
        triggerSearch();
    });

    // === TOUTE LA FRANCE ===
    document.getElementById('btn-france-entiere')?.addEventListener('click', () => {
        hiddenPostal.value     = '';
        hiddenRadius.value     = '0';
        displayLoc.textContent = 'Toute la France';
        cityInput.value        = '';
        radiusBloc?.classList.add('d-none');
        bootstrap.Modal.getInstance(document.getElementById('locationModal'))?.hide();
        triggerSearch();
    });

    // === AUTOUR DE MOI (Géolocalisation) ===
    document.getElementById('btn-around-me')?.addEventListener('click', function () {
        const btn = this;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Localisation...';
        btn.disabled  = true;

        if (!navigator.geolocation) {
            alert('Géolocalisation non supportée.');
            btn.innerHTML = '<i class="bi bi-cursor-fill me-2"></i>Autour de moi';
            btn.disabled = false;
            return;
        }

        navigator.geolocation.getCurrentPosition(
            pos => {
                const { latitude: lat, longitude: lon } = pos.coords;
                fetch(`https://api-adresse.data.gouv.fr/reverse/?lon=${lon}&lat=${lat}`)
                    .then(r => r.json())
                    .then(res => {
                        const feat = res.features[0]?.properties;
                        if (feat) {
                            selectCity(feat.postcode, `Proche de ${feat.city}`);
                            radiusRange.value  = 20;
                            hiddenRadius.value = 20;
                            radiusLabel.textContent = '20 km';
                            radiusBloc?.classList.remove('d-none');
                        }
                        btn.innerHTML = '<i class="bi bi-cursor-fill me-2"></i>Autour de moi';
                        btn.disabled  = false;
                    });
            },
            () => {
                alert('Géolocalisation refusée.');
                btn.innerHTML = '<i class="bi bi-cursor-fill me-2"></i>Autour de moi';
                btn.disabled  = false;
            }
        );
    });
});
</script>

<style>
    .fw-800 { font-weight: 800; }
    .bg-indigo-main { background-color: #4f46e5; }
    .text-indigo-main { color: #4f46e5; }
    .transition-img { transition: transform 0.3s ease; }
    .annonce-item { animation: fadeIn 0.6s ease both; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .annonce-item:hover .transition-img { transform: scale(1.05); }
   .btn-filter-pill {
    transition: all 0.3s;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
}
.btn-filter-pill:hover, .btn-filter-pill.active {
    background: #eef2ff;
    border-color: #6366f1;
    color: #4f46e5;
}
.search-wrapper .input-group {
    border: 1px solid #e2e8f0;
    transition: border-color 0.3s;
}
.search-wrapper .input-group:focus-within {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}
/* Couleur du curseur pour les navigateurs modernes */
.accent-indigo { 
    accent-color: #4f46e5; 
}

/* Style personnalisé pour le rail (la barre) */
#radius-range::-webkit-slider-runnable-track {
    background: #e0e7ff; /* Bleu très clair (indigo-100) */
    height: 6px;
    border-radius: 10px;
}

#radius-range::-moz-range-track {
    background: #e0e7ff;
    height: 6px;
    border-radius: 10px;
}

/* Style du bouton (le pouce) pour plus de précision */
#radius-range::-webkit-slider-thumb {
    background: #4f46e5;
    border: 2px solid white;
    box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);
    margin-top: -5px; /* Aligne le bouton sur le rail */
}

#radius-range::-moz-range-thumb {
    background: #4f46e5;
    border: 2px solid white;
    box-shadow: 0 2px 6px rgba(79, 70, 229, 0.4);
}
.btn-filter-pill {
    border-radius: 50px;
    border: 2px solid #e0e7ff;
    background: white;
    color: #4f46e5;
    font-size: 0.85rem;
    font-weight: 600;
    padding: 6px 16px;
    transition: all 0.2s ease;
}
.btn-filter-pill:hover,
.btn-filter-pill.active {
    background: #4f46e5;
    border-color: #4f46e5;
    color: white;
    box-shadow: 0 4px 14px rgba(79,70,229,0.25);
}
.btn-reset-filters { border-color: #fca5a5; color: #ef4444; }
.btn-reset-filters:hover { background: #ef4444; border-color: #ef4444; color: white; }
</style>
@endsection