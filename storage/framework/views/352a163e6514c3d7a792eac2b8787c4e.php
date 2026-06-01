
<?php $__env->startSection('content'); ?>
<div class="pt-2 pb-2">
    <?php echo $__env->make('articles.partials.search-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if(!request()->filled('query')): ?>
    <?php if($ads && $ads->count() > 0): ?>
        
        <div class="mb-2 position-relative" id="adContainer">
            <div class="pub-banner-container shadow-sm overflow-hidden"> 
                <button type="button" class="btn-close-ad" onclick="document.getElementById('adContainer').style.display='none'">
                    <i class="bi bi-x"></i>
                </button>

                <div class="swiper pubSwiper">
                    <div class="swiper-wrapper">
                        <?php $__currentLoopData = $ads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide">
                                <a href="<?php echo e($ad->link); ?>" target="_blank" class="pub-anchor">
                                    <?php if($ad->image_path): ?>
                                        <img src="<?php echo e(asset('storage/' . $ad->image_path)); ?>" class="pub-full-img w-100" style="object-fit: cover;" alt="<?php echo e($ad->title); ?>">
                                    <?php endif; ?>
                                    <div class="pub-overlay" style="background: linear-gradient(to right, <?php echo e($ad->bg_color); ?>ee, transparent);">
                                        <div class="ps-3 d-flex align-items-center h-100">
                                            <span class="badge bg-white text-dark me-2 small"><?php echo e($ad->type); ?></span>
                                            <p class="mb-0 text-white fw-bold text-truncate"><?php echo e($ad->title); ?></p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        
        <div class="mb-2">
            <div class="pub-banner-container shadow-sm border border-2 border-dashed text-center d-flex align-items-center justify-content-center bg-light">
                <a href="<?php echo e(route('ads.create')); ?>" class="text-muted text-decoration-none small">
                    <i class="bi bi-megaphone me-1"></i> Votre publicité ici ? <strong>En savoir plus</strong>
                </a>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php if($urgentArticles->count() > 0 || $premiumArticles->count() > 0): ?>
<?php
    $featuredArticles = $urgentArticles->concat($premiumArticles);
    $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
?>

<div class="mt-2 py-4 rounded-4 shadow-lg overflow-hidden animate__animated animate__fadeIn" 
     style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); position: relative;">
    
    <div class="px-4 px-md-5 d-flex align-items-center mb-4">
        <i class="bi bi-fire text-white fs-2 me-3 animate__animated animate__pulse animate__infinite"></i>
        <h2 class="text-white mb-0 fw-bold">À la une</h2>
    </div>
    
    
    <div class="scrolling-wrapper">
        <div class="scrolling-content">
            
            <?php $__currentLoopData = $featuredArticles->concat($featuredArticles); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $userName = $article->user->name ?? 'Vendeur';
                    $userAvatar = ($article->user && $article->user->avatar) ? asset('storage/avatars/' . $article->user->avatar) : null;
                    $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
                ?>
                
                <div class="scrolling-item">
                    
                    <div class="d-flex align-items-center mb-2 px-1">
                        <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden bg-white" 
                             style="width: 22px; height: 22px; border: 1px solid rgba(255,255,255,0.2);">
                            <?php if($userAvatar): ?>
                                <img src="<?php echo e($userAvatar); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <span class="fw-bold" style="font-size: 9px; color: <?php echo e($userColor); ?>;">
                                    <?php echo e(strtoupper(substr($userName, 0, 1))); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <span class="fw-700 text-white small text-truncate" style="max-width: 80px;"><?php echo e($userName); ?></span>
                    </div>

                    
                    <div class="position-relative rounded-4 overflow-hidden mb-2 bg-white shadow-sm card-img-container">
                        <a href="<?php echo e(route('articles.show', $article->id)); ?>">
                            <img src="<?php echo e($article->main_photo); ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo e($article->name); ?>">
                        </a>
                        <?php if($article->is_urgent): ?>
                            <span class="badge rounded-pill bg-danger position-absolute top-0 start-0 m-2 shadow-sm" style="font-size: 0.6rem;">🚨 Urgent</span>
                        <?php endif; ?>

                        <div class="position-absolute top-0 end-0 p-2">
                             <?php if(auth()->guard()->check()): ?>
                                <form action="<?php echo e(route('articles.favorite', $article)); ?>" method="POST" class="favorite-form-article">
                                    <?php echo csrf_field(); ?>
                                    <?php if(auth()->user()->favoriteArticles->contains($article)): ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                                            <i class="bi bi-heart-fill text-danger" style="font-size: 0.8rem;"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:28px; height:28px;">
                                            <i class="bi bi-heart text-muted" style="font-size: 0.8rem;"></i>
                                        </button>
                                    <?php endif; ?>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="px-1 text-white">
                        <h6 class="fw-600 mb-0 text-truncate" style="font-size: 0.85rem;"><?php echo e($article->name); ?></h6>
                        <div class="fw-800 mb-1" style="font-size: 1rem;">
                            <?php echo e(number_format($article->price, 0, ',', ' ')); ?> €
                        </div>
                        <div class="d-flex justify-content-between opacity-75" style="font-size: 10px;">
                            <span><?php echo e($article->city->name ?? 'France'); ?></span>
                            <span><?php echo e($article->created_at->diffForHumans()); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>
<style>
    /* Conteneur principal qui cache le débordement */
    .scrolling-wrapper {
        width: 100%;
        overflow: hidden;
        white-space: nowrap;
        position: relative;
    }

    /* Le ruban qui contient les articles */
    .scrolling-content {
        display: inline-flex;
        animation: scroll-left 40s linear infinite; /* Ajuste la vitesse ici (40s) */
    }

    /* Chaque carte d'article */
    .scrolling-item {
        width: 220px; /* Largeur fixe pour chaque carte */
        margin: 0 15px;
        flex-shrink: 0;
        white-space: normal; /* Permet au texte de revenir à la ligne si besoin */
    }

    .card-img-container {
        height: 160px;
        transition: transform 0.3s ease;
    }

    /* Animation de défilement */
    @keyframes scroll-left {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); } /* On défile jusqu'à la moitié (vu qu'on a doublé la liste) */
    }

    /* On met l'animation en pause au survol */
    .scrolling-wrapper:hover .scrolling-content {
        animation-play-state: paused;
    }

    .fw-700 { font-weight: 700; }
    .fw-800 { font-weight: 800; }
    .fw-600 { font-weight: 600; }
</style>
    
    <?php if($isSearch): ?>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-lg-4">
            <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col">
                    <?php echo $__env->make('articles.partials.article-card', ['article' => $article], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-50"></i>
                    <h4 class="text-muted mt-3">Aucun article trouvé</h4>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-5 d-flex justify-content-center">
            <?php echo e($articles->appends(request()->query())->links()); ?>

        </div>

    <?php else: ?>
       
     
   <?php if($recentlyViewed->count() > 0): ?>
    <div class="category-section recent-section mb-5 p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-clock-history text-primary me-2"></i>
                Basé sur vos dernières visites
            </h4>

            <span class="recent-badge">
                Personnel
            </span>
        </div>

        <div class="swiper categorySwiper">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $recentlyViewed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <?php echo $__env->make('articles.partials.article-card', ['article' => $article], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="swiper-pagination mt-3"></div>
        </div>
    </div>
<?php endif; ?>
    <?php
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
   
         ?> 
    
<?php if($categoriesWithArticles->isEmpty()): ?>
    
    <?php $__currentLoopData = range(1, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryPlaceholder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="category-section mb-5">
            <div class="d-flex justify-content-between align-items-end mb-3 px-1">
                <div class="skeleton" style="width: 200px; height: 1.5rem; border-radius: 4px;"></div>
                <div class="skeleton rounded-circle" style="width: 38px; height: 38px;"></div>
            </div>

            <div class="d-flex gap-3 overflow-hidden">
                <?php $__currentLoopData = range(1, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cardPlaceholder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="min-width: 250px; flex: 0 0 auto;">
                        <?php echo $__env->make('articles.partials.article-card-skeleton', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
  
<?php $__currentLoopData = $categoriesWithArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $catName = $category->name;
        $iconClass = $categoryIcons[$category->name] ?? 'bi bi-grid-fill';
    ?>

    <div class="category-section mb-5">

        
        <div class="category-header-modern mb-3">
            <div class="category-header-left">
                <div class="category-icon-bubble">
                    <i class="<?php echo e($iconClass); ?>"></i>
                </div>

                <div>
                    <h5 class="category-title-modern mb-0"><?php echo e($catName); ?></h5>
                    <small class="category-subtitle-modern">
                        <?php echo e($category->articles->count()); ?> annonce<?php echo e($category->articles->count() > 1 ? 's' : ''); ?>

                    </small>
                </div>
            </div>

            <a href="<?php echo e(route('explorer.articles.category', ['categoryName' => $catName])); ?>"
               class="category-see-more-btn">
                <span>Voir plus</span>
            
            </a>
        </div>

        
        <div class="swiper categorySwiper">
            <div class="swiper-wrapper">
                <?php $__currentLoopData = $category->articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide">
                        <?php echo $__env->make('articles.partials.article-card', ['article' => $article], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <?php if(!$loop->last): ?>
            <hr class="category-divider">
        <?php endif; ?>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
    <?php endif; ?>
</div>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const swipers = document.querySelectorAll('.categorySwiper');
        swipers.forEach(el => {
            new Swiper(el, {
                slidesPerView: 2.2,
                spaceBetween: 12,
                // L'objet navigation a été supprimé ici
                breakpoints: {
                    768: { slidesPerView: 3.5, spaceBetween: 15 },
                    1024: { slidesPerView: 4, spaceBetween: 20 },
                    1200: { slidesPerView: 5, spaceBetween: 20 }
                }
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. GESTION DES FILTRES
    const filterSection = document.getElementById('filterSection');
    const urlParams = new URLSearchParams(window.location.search);
    const hasQuery = urlParams.has('query') && urlParams.get('query').trim() !== "";

    if (filterSection) {
        filterSection.style.display = hasQuery ? 'block' : 'none';
    }

    // 2. REDIRECTION DE CARTE
    document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', function(event) {
            if (!event.target.closest('button') && !event.target.closest('a') && !event.target.closest('.dropdown-toggle-no-caret')) {
                window.location.href = this.dataset.href;
            }
        });
    });

    // 3. RÉFÉRENCES DES ÉLÉMENTS
    const nearbyForm = document.getElementById("nearbyForm");
    const btnLoc = document.getElementById("btn-use-location");
    const latInput = document.getElementById("nearby-lat");
    const lngInput = document.getElementById("nearby-lng");
    const radiusSlider = document.getElementById('radiusSlider');
    const radiusDisplay = document.getElementById('radiusValueDisplay');
    const radiusBloc = document.getElementById('radius-bloc');
    const cityInput = document.getElementById('city-autocomplete');
    const suggestionsBox = document.getElementById('city-suggestions');

    // 4. FONCTION POUR AFFICHER LA BARRE DE KM
    function showRadiusBloc() {
        if (radiusBloc) {
            radiusBloc.style.display = 'block';
        }
    }

    // 5. FONCTION POUR METTRE À JOUR LA VILLE DANS LE CHAMP
    function updateCityField(cityName, lat, lng) {
        if (cityInput) {
            cityInput.value = cityName;
            cityInput.classList.add('is-valid');
        }
        if (latInput && lngInput) {
            latInput.value = lat;
            lngInput.value = lng;
        }
    }

    // 6. GESTION DU RAYON (SLIDER) DYNAMIQUE
    if (radiusSlider && radiusDisplay) {
        radiusDisplay.textContent = radiusSlider.value;
        radiusSlider.addEventListener('input', function() {
            radiusDisplay.textContent = this.value;
        });
    }

    // 7. GESTION DE LA GÉOLOCALISATION (AUTOUR DE MOI)
    if (btnLoc) {
        btnLoc.addEventListener("click", function() {
            Swal.fire({
                title: 'Récupération de la position...',
                html: 'Veuillez autoriser l\'accès dans votre navigateur.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        if (latInput && lngInput) {
                            latInput.value = lat;
                            lngInput.value = lng;
                        }
                        
                        // AFFICHER LA BARRE DE KM
                        showRadiusBloc();
                        
                        // Récupérer la ville via l'API inverse de géocodage
                        fetch(`https://api-adresse.data.gouv.fr/reverse/?lon=${lng}&lat=${lat}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.features && data.features.length > 0) {
                                    const city = data.features[0].properties.city || 
                                                 data.features[0].properties.context.split(',')[0] || 
                                                 "Ville trouvée";
                                    updateCityField(city, lat, lng);
                                } else {
                                    updateCityField("Position captée", lat, lng);
                                }
                            })
                            .catch(() => {
                                updateCityField("Position captée", lat, lng);
                            });
                        
                        btnLoc.classList.replace('btn-outline-primary', 'btn-success');
                        btnLoc.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Position captée';
                        
                        Swal.fire('Succès !', 'Votre position a été récupérée.', 'success');
                    },
                    function(error) {
                        let msg = "Erreur de géolocalisation";
                        if (error.code === 1) msg = "Accès refusé. Veuillez autoriser la position dans les paramètres du navigateur.";
                        Swal.fire("Erreur", msg, "error");
                    },
                    { enableHighAccuracy: true }
                );
            } else {
                Swal.fire("Erreur", "La géolocalisation n'est pas supportée par ce navigateur.", "error");
            }
        });
    }

    // 8. GESTION DE L'AUTOCOMPLÉTION VILLE
    if (cityInput) {
        cityInput.addEventListener('input', function() {
            const query = this.value;
            if (query.length < 3) {
                suggestionsBox.classList.add('d-none');
                return;
            }

            fetch(`https://api-adresse.data.gouv.fr/search/?q=${query}&type=municipality&limit=5`)
                .then(response => response.json())
                .then(data => {
                    suggestionsBox.innerHTML = '';
                    if (data.features.length > 0) {
                        suggestionsBox.classList.remove('d-none');
                        data.features.forEach(feature => {
                            const city = feature.properties.label;
                            const [lng, lat] = feature.geometry.coordinates;
                            
                            const item = document.createElement('button');
                            item.type = 'button';
                            item.className = 'list-group-item list-group-item-action border-0';
                            item.innerHTML = `<i class="bi bi-geo-alt me-2 text-muted"></i>${city}`;
                            
                            item.onclick = () => {
                                // Afficher la barre de KM quand une ville est sélectionnée
                                showRadiusBloc();
                                updateCityField(city, lat, lng);
                                suggestionsBox.classList.add('d-none');
                            };
                            suggestionsBox.appendChild(item);
                        });
                    } else {
                        suggestionsBox.classList.add('d-none');
                    }
                })
                .catch(() => {
                    suggestionsBox.classList.add('d-none');
                });
        });
    }

    // 9. FERMER LES SUGGESTIONS SI ON CLIQUE AILLEURS
    document.addEventListener('click', (e) => {
        if (cityInput && !cityInput.contains(e.target)) {
            if (suggestionsBox) suggestionsBox.classList.add('d-none');
        }
    });

    // 10. SÉCURITÉ : VÉRIFIER AVANT ENVOI
if (nearbyForm) {
    nearbyForm.addEventListener('submit', function(e) {
        // On récupère l'URL vers laquelle le formulaire veut aller
        const currentAction = nearbyForm.getAttribute('action');
        
        // Si on va vers "nearby" (recherche locale), on vérifie le GPS
        if (currentAction.includes('nearby')) {
            if (!latInput.value || !lngInput.value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Position manquante',
                    text: 'Veuillez localiser une ville ou cliquer sur "Autour de moi".',
                    confirmButtonColor: '#4f46e5'
                });
            }
        }
        // Si l'action est "articles.index" (Toute la France), on laisse passer sans vérifier le GPS !
    });
}

    // 11. INITIALISATION SELECT2
    if (typeof $ !== 'undefined' && $('#nearbyCategorySelect').length) {
        $('#nearbyCategorySelect').select2({
            theme: "bootstrap-5",
            width: '100%',
            dropdownParent: $('#nearbyModal'),
            minimumResultsForSearch: Infinity
        });
    }

    // 12. GESTION DU BOUTON EFFACER DANS LA BARRE DE RECHERCHE
    const searchQueryInput = document.getElementById('searchQuery');
    const btnClearSearch = document.querySelector('.btn-clear-search');

    if (searchQueryInput && btnClearSearch) {
        searchQueryInput.addEventListener('input', function() {
            btnClearSearch.style.opacity = this.value.length > 0 ? '1' : '0';
        });

        btnClearSearch.addEventListener('click', function() {
            searchQueryInput.value = '';
            searchQueryInput.focus();
            this.style.opacity = '0';
            this.closest('form').submit();
        });
        
        if (searchQueryInput.value.length > 0) {
            btnClearSearch.style.opacity = '1';
        }
    }

    // 13. ANIMATION DES CHAMPS DE RECHERCHE
    if (typeof $ !== 'undefined') {
        $('.search-form .form-control, .search-form .form-select').on('focus', function() {
            $(this).closest('.search-form').css('box-shadow', '0 8px 24px rgba(0,0,0,0.12)');
        }).on('blur', function() {
            $(this).closest('.search-form').css('box-shadow', '0 4px 12px rgba(0,0,0,0.08)');
        });

        $('.search-form').on('submit', function() {
            const searchButton = $(this).find('.search-btn');
            searchButton.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> <span class="d-none d-md-inline">Recherche...</span>').prop('disabled', true);
        });
    }

    // 14. EMPÊCHE LA FERMETURE DU DROPDOWN DES FILTRES
    const filterDropdown = document.getElementById('filterDropdown');
    if (filterDropdown) {
        const dropdownMenu = filterDropdown.nextElementSibling;
        if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
            dropdownMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }

    // 15. INITIALISATION DU SWIPER
    if (typeof Swiper !== 'undefined' && document.querySelector('.pubSwiper')) {
        new Swiper('.pubSwiper', {
            loop: true,
            speed: 800,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            observer: true,
            observeParents: true,
        });
    }
});

// 16. CONFIRMATION DE SUPPRESSION
window.confirmDelete = function(event, articleId) {
    event.preventDefault();
    Swal.fire({
        title: 'Confirmer la suppression',
        text: "Cette action est irréversible et supprimera l'article définitivement !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler',
        reverseButtons: true,
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-secondary'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Suppression en cours',
                html: 'Veuillez patienter...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                    document.getElementById(`delete-form-${articleId}`).submit();
                }
            });
        }
    });
};

// 17. GESTION DES FAVORIS
document.addEventListener('submit', function(e) {
    const form = e.target.closest('.favorite-form-article');
    
    if (form) {
        e.preventDefault();
        
        const button = form.querySelector('button');
        if (button && button.disabled) return;
        if (button) button.disabled = true;

        const actionUrl = form.action;
        const methodInput = form.querySelector('input[name="_method"]');
        const isDelete = methodInput && methodInput.value === 'DELETE';
        const csrfToken = document.querySelector('meta[name="csrf-token"]');

        if (!csrfToken) return;

        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken.content,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': isDelete ? 'DELETE' : 'POST'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const allRelatedForms = document.querySelectorAll(`.favorite-form-article[action="${actionUrl}"]`);
                
                allRelatedForms.forEach(relatedForm => {
                    const icon = relatedForm.querySelector('i');
                    const mInput = relatedForm.querySelector('input[name="_method"]');

                    if (data.action === 'added') {
                        if (icon) {
                            icon.classList.remove('bi-heart', 'text-muted');
                            icon.classList.add('bi-heart-fill', 'text-danger');
                        }
                        if (!mInput) {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = '_method';
                            input.value = 'DELETE';
                            relatedForm.appendChild(input);
                        }
                    } else {
                        if (icon) {
                            icon.classList.remove('bi-heart-fill', 'text-danger');
                            icon.classList.add('bi-heart', 'text-muted');
                        }
                        if (mInput) mInput.remove();
                    }
                });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
        })
        .finally(() => {
            document.querySelectorAll(`.favorite-form-article[action="${actionUrl}"] button`)
                .forEach(b => {
                    if (b) b.disabled = false;
                });
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<style>
:root {
        /* --- NOUVELLE IDENTITÉ VISUELLE (Unique & Pro) --- */
        --primary-color: #5fae4e;       /* Indigo vibrant (Action principale) */
        --primary-color-rgb: 79, 70, 229;
        --secondary-color: #10b981;     /* Émeraude (Pour le Don / Succès) */
        --accent-color: #f59e0b;        /* Ambre (Pour le Troc / Urgent) */
        
        /* --- TYPOGRAPHIE & SURFACES --- */
        --lb-blue:  #e65c4f;             /* Bleu nuit très profond (Titres) */
        --lb-gray: #4b5563;             /* Gris ardoise (Texte de lecture) */
        --light-bg: #f8fafc;            /* Fond "Cloud" très propre */
        
        /* --- OMBRES --- */
        --card-shadow: rgba(79, 70, 229, 0.08); /* Ombre légèrement teintée indigo */
        --hover-shadow: rgba(79, 70, 229, 0.15);
    }
a:active {
        transform: scale(0.95);
        opacity: 0.8;
    }
    .category-header-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
}
.recent-section {
    background: #fdf2f2;
    border: 1px solid #fee2e2;
}

.recent-badge {
    background: #ffffff;
    color: #64748b;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 14px rgba(15,23,42,.06);
    padding: 5px 12px;
    border-radius: 999px;
    font-size: .75rem;
    font-weight: 700;
}

[data-theme="dark"] .recent-section {
    background: var(--card-bg) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .recent-badge {
    background: var(--bg-secondary) !important;
    color: var(--text-secondary) !important;
    border-color: var(--border-color) !important;
}
.category-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.category-icon-bubble {
    width: 42px;
    height: 42px;
    border-radius: 14px;
    background: #eef2ff;
    color: #4f46e5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.08);
}

.category-title-modern {
    font-size: 1.05rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    letter-spacing: -0.02em;
}

.category-subtitle-modern {
    color: #64748b;
    font-size: 0.78rem;
    font-weight: 600;
}

.category-see-more-btn {
    margin-left: auto;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    background: #fff;
    color: #4f46e5;
    border: 1px solid #dbe4ff;
    border-radius: 999px;
    padding: 9px 14px;
    font-size: 0.82rem;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    transition: all 0.2s ease;
    flex-shrink: 0;
}

.category-see-more-btn:hover {
    background: #4f46e5;
    color: #fff;
    border-color: #4f46e5;
    transform: translateY(-1px);
    box-shadow: 0 8px 18px rgba(79, 70, 229, 0.22);
}

.category-see-more-btn i {
    font-size: 0.9rem;
}

.category-divider {
    border: 0;
    height: 1px;
    margin-top: 28px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
}

@media (max-width: 576px) {
    .category-header-modern {
        align-items: flex-start;
    }

    .category-title-modern {
        font-size: 0.98rem;
    }

    .category-see-more-btn {
        padding: 8px 12px;
        font-size: 0.76rem;
    }

    .category-icon-bubble {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        font-size: 1rem;
    }
}
    .text-primary-indigo {
        color: #4f46e5 !important;
    }
    .hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.1);
}
    .bg-primary-indigo {
        background-color: #4f46e5 !important;
    }

    .transition-all {
        transition: all 0.2s ease-in-out;
    }
    /* Petit ajustement pour que tes badges soient cohérents avec cette palette */
    .badge.bg-don {
        background-color: var(--secondary-color) !important;
        color: white;
    }

    .badge.bg-troc {
        background-color: var(--accent-color) !important;
        color: white;
    }
.plus-action-btn {
        width: 38px;
        height: 38px;
        background-color: #4f46e5; /* Ton Indigo */
        color: white !important;
        border-radius: 12px; /* Carré arrondi style iOS */
        font-size: 1.8rem; /* Gros "+" */
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        border: none;
        position: relative;
    }

    /* Effet rotatif au survol (Desktop) */
    .plus-action-btn:hover {
        transform: rotate(90deg);
        background-color: #4338ca;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Effet de pression sur Mobile / Appui */
    .plus-action-btn:active {
        transform: scale(0.85) rotate(90deg);
        transition: all 0.1s ease;
    }

    /* Centrage parfait de l'icône Bootstrap */
    .plus-action-btn i {
        line-height: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    /* Le carrousel Urgent peut maintenant utiliser un dégradé plus élégant */
    .urgent-and-premium-carousel {
        background: linear-gradient(135deg, #4f46e5, #1e1b4b) !important;
        color: white;
    }
/* Style de la ligne de séparation */
.category-divider {
    border: 0;
    height: 1px;
    background-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0));
    margin-top: 3.5rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}
    body {
        background-color: #f0f2f5;
        font-family: 'Inter', sans-serif;
        color: var(--lb-gray);
    }

    h1 {
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 2.5rem;
    }
@keyframes fadeInCard {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* On applique l'animation uniquement aux vraies cartes */
.swiper-slide {
    animation: fadeInCard 0.5s ease-out forwards;
}

/* Optionnel : On peut même décaler légèrement l'apparition de chaque carte 
   pour un effet "cascade" (si tu as peu d'articles) */
.swiper-slide:nth-child(1) { animation-delay: 0.1s; }
.swiper-slide:nth-child(2) { animation-delay: 0.15s; }
.swiper-slide:nth-child(3) { animation-delay: 0.2s; }
    /* --- Formulaire de recherche et filtres (Style Leboncoin) --- */
    .search-form {
        background: white;
        border-radius: 0.75rem; /* Coins plus arrondis */
        box-shadow: 0 4px 12px var(--card-shadow);
        transition: all 0.3s ease;
    }

    .search-form:hover {
        box-shadow: 0 6px 16px var(--hover-shadow);
    }

    /* Input group principal */
    .input-group-lg {
        height: 3.5rem; /* Hauteur fixe pour l'ensemble du groupe */
        border-radius: 2rem !important; /* Très arrondi */
        background-color: #f0f2f5; /* Fond léger pour l'input group */
        border: 1px solid #e2e8f0;
    }

    .search-input {
        flex-grow: 1; /* Prend l'espace disponible */
        background-color: transparent !important;
        padding-left: 1.5rem !important;
        font-size: 1rem;
        height: 100%; /* Important pour que l'input remplisse l'input-group */
    }

    .search-input:focus {
        box-shadow: none !important; /* Pas d'ombre focus sur l'input lui-même */
    }

    .btn-clear-search {
        position: absolute;
        right: 80px; /* Espace pour le bouton de recherche */
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #adb5bd;
        opacity: 0;
        transition: opacity 0.3s ease;
        padding: 0 0.5rem;
        font-size: 1.2rem;
        z-index: 10;
    }
    .search-input:not(:placeholder-shown) + .btn-clear-search {
        opacity: 1;
    }
    .btn-clear-search:hover {
        color: var(--primary-color);
    }

    .search-btn {
        background: var(--primary-color) !important;
        border: none !important;
        border-radius: 0 2rem 2rem 0 !important; /* Arrondi seulement à droite */
        font-weight: 600;
        padding: 0 1.5rem;
        min-width: 120px; /* Largeur minimale pour le texte */
        transition: all 0.2s ease;
        height: 100%; /* Remplir l'input group */
    }
    .search-btn:hover {
        opacity: 0.9;
        transform: none; /* Pas de transform sur hover pour le bouton principal */
        box-shadow: none;
    }
    .search-btn i {
        /* Styles existants pour les icônes des boutons de recherche */
    }

    /* --- Styles des Cartes d'Articles --- */
   

.badge-overlay {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 5;
    display: flex;
    flex-direction: column;
    gap: 5px;
}
  
.badge-premium {
    background-color: #f0932b !important; /* Orange premium */
    color: white !important;
    text-transform: uppercase;
    font-size: 0.7rem;
}
   
    .text-primary {
        color: var(--primary-color) !important;
    }

    .badge {
        font-weight: 600;
        padding: 0.4em 0.7em;
        border-radius: 0.35rem;
    }

   

    /* Styles pour les Select2 */
    .select2-container--bootstrap-5 .select2-selection--single {
        border-radius: 2rem !important; /* Arrondi comme les autres inputs */
        min-height: 3.5rem; /* Hauteur cohérente */
        display: flex;
        align-items: center;
        background-color: #f0f2f5;
        border: 1px solid #e2e8f0;
        padding: 0 1.5rem; /* Ajustement du padding */
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        padding: 0; /* Supprime le padding par défaut */
        line-height: inherit; /* Hérite la hauteur de ligne pour centrer le texte */
        color: var(--lb-gray);
        font-size: 1rem;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        width: 20px; /* Taille de la flèche */
        height: 100%;
        position: absolute;
        top: 0;
        right: 1rem; /* Positionne la flèche */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow b {
        border-top-color: #6c757d !important; /* Couleur de la flèche */
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection--single {
        box-shadow: none !important;
        border-color: var(--primary-color) !important;
    }

    /* Styles pour les filtres dropdown */
    .filter-dropdown-btn {
        background-color: #f0f2f5 !important;
        border-color: #e2e8f0 !important;
        color: var(--lb-gray) !important;
        font-weight: 500;
        height: 3.5rem;
    }
    .filter-dropdown-btn:hover {
        background-color: #e9ecef !important;
        border-color: #d3d9df !important;
    }

    .dropdown-menu {
        border-radius: 0.75rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        border: none;
    }

    .dropdown-item {
        border-radius: 0.5rem;
        margin-bottom: 0.25rem;
        transition: all 0.2s ease;
    }
    .dropdown-item:active {
        background-color: var(--primary-color) !important;
        color: white !important;
    }
    .dropdown-item.active-filter {
        background-color: var(--primary-color) !important;
        color: white !important;
        font-weight: 500;
        box-shadow: 0 2px 5px rgba(var(--primary-color-rgb), 0.3);
    }
    .list-group-item.active {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }

    .proximity-btn {
        background-color: #f0f2f5 !important;
        border-color: #e2e8f0 !important;
        color: var(--lb-gray) !important;
        font-weight: 500;
        height: 3.5rem;
    }
    .proximity-btn:hover {
        background-color: #e9ecef !important;
        border-color: #d3d9df !important;
    }

    .distance-slider {
        accent-color: var(--primary-color);
    }

    /* Bouton des 3 petits points */
    .dropdown-toggle-no-caret::after {
        display: none; /* Cache la flèche par défaut du dropdown */
    }


    /* Le reste de vos styles pour les badges, etc. */
    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #212529 !important;
        font-weight: bold;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
        color: #fff !important;
        font-weight: bold;
    }
.pub-banner-container {
    height: 90px;
    position: relative;
    border: 1px solid #ddd;
    border-radius: 12px;
    overflow: hidden;
}

/* La petite croix : cachée par défaut */
.btn-close-ad {
    position: absolute;
    top: 5px;
    right: 5px;
    z-index: 10;
    background: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    cursor: pointer;
    opacity: 0; /* <--- CACHÉ */
    transition: opacity 0.3s ease, background 0.2s;
}

/* APPARITION AU SURVOL DU CONTENEUR */
.pub-banner-container:hover .btn-close-ad {
    opacity: 1;
}

.btn-close-ad:hover {
    background: rgba(0, 0, 0, 0.8);
}

/* Reste de ton code CSS inchangé */
.pub-anchor {
    display: block;
    width: 100%;
    height: 90px;
    position: relative;
    text-decoration: none;
}
.pub-full-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
    top: 0; left: 0;
    z-index: 1;
}
.pub-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 2;
    display: flex;
    align-items: center;
}
.pubSwiper {
    width: 100%;
    height: 100%;
}

.swiper-slide {
    display: flex;
    justify-content: center;
    align-items: center;
}
/* --- SKELETON LOADERS --- */

/* La classe de base pour tout élément skeleton */
.skeleton {
    background-color: #e2e8f0; /* Gris clair de base */
    position: relative;
    overflow: hidden;
    border-radius: 4px; /* Un peu d'arrondi par défaut */
}

/* L'effet de balayage lumineux (le "shimmer") */
.skeleton::after {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    transform: translateX(-100%);
    background-image: linear-gradient(
        90deg,
        rgba(255, 255, 255, 0) 0,
        rgba(255, 255, 255, 0.2) 20%,
        rgba(255, 255, 255, 0.5) 60%,
        rgba(255, 255, 255, 0)
    );
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    100% {
        transform: translateX(100%);
    }
}

/* --- ADAPTATION AUX ÉLÉMENTS DE LA CARD --- */

/* Pour l'image (garde l'aspect-ratio) */
.skeleton-img {
    width: 100%;
    height: 190px; /* Même hauteur que ton aspect-ratio-box */
    border-radius: 1rem 1rem 0 0; /* Arrondis du haut de la card */
}

/* Pour le titre (plus large) */
.skeleton-title {
    width: 80%;
    height: 1.2rem;
    margin-bottom: 0.5rem;
}

/* Pour la description (plus fine, 2 lignes) */
.skeleton-text {
    width: 100%;
    height: 0.8rem;
    margin-bottom: 0.25rem;
}
.skeleton-text.short {
    width: 60%;
}

/* Pour le footer (prix et ville) */
.skeleton-price {
    width: 60px;
    height: 2rem;
    border-radius: 2rem; /* Style pill */
}
.skeleton-city {
    width: 80px;
    height: 0.8rem;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/articles/index.blade.php ENDPATH**/ ?>