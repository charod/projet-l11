

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="mb-4 text-center text-primary">Découvrez nos articles</h1>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
   <form action="<?php echo e(route('articles.index')); ?>" method="GET" class="mb-5 p-3 p-md-4 bg-light rounded-3 shadow-sm search-form">
        <div class="row g-2 g-md-3 align-items-center">
            <div class="col-12 col-lg-5">
                <label for="searchQuery" class="form-label visually-hidden">Rechercher un article</label>
                <div class="input-group input-group-lg border-0 shadow-sm rounded-pill overflow-hidden">
                    <input type="text" name="query" id="searchQuery" class="form-control border-0 px-3 search-input" placeholder="Que recherchez-vous ?" value="<?php echo e(request('query')); ?>">
                    <?php if(request('query')): ?>
                        <button type="button" class="btn btn-sm btn-clear-search" title="Effacer la recherche">
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary search-btn flex-shrink-0 d-flex align-items-center justify-content-center">
                        <i class="bi bi-search me-0 me-md-2"></i> <span class="d-none d-md-inline">Rechercher</span>
                    </button>
                </div>
            </div>
            <div class="col-12 col-lg-7">
                <div class="row g-2 g-md-3">
                    <div class="col-6 col-md-4">
                        <label for="categorySelect" class="form-label visually-hidden">Catégorie</label>
                        <select name="category_id" id="categorySelect" class="form-select form-select-lg rounded-pill px-3 py-2 border-0 shadow-sm category-select">
                            <option value="">Toutes catégories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-4">
                        <button type="button" class="btn btn-outline-secondary btn-lg w-100 rounded-pill py-2 shadow-sm proximity-btn" data-bs-toggle="modal" data-bs-target="#nearbyModal">
                            <i class="bi bi-geo-alt-fill me-0 me-md-2"></i> <span class="d-none d-md-inline">Localisation</span>
                        </button>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="dropdown w-100">
                            <button class="btn btn-outline-secondary btn-lg dropdown-toggle-no-caret w-100 rounded-pill py-2 shadow-sm filter-dropdown-btn" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-sliders me-0 me-md-2"></i> <span class="d-none d-md-inline">Filtres</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end p-3 shadow border-0 animate__animated animate__fadeInUp animate__faster" aria-labelledby="filterDropdown">
                                <li class="dropdown-header text-primary fw-bold mb-2">Filtrer par prix minimum</li>
                                <div class="row row-cols-3 g-2 mb-3">
                                    <?php $__currentLoopData = [0, 10, 20, 50, 100, 200, 500]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priceMin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col">
                                            <li>
                                                <a class="dropdown-item btn btn-sm btn-outline-secondary text-center rounded-pill px-2 py-1 <?php echo e(request('price_min') == $priceMin ? 'active-filter' : ''); ?>"
                                                   href="<?php echo e(request()->fullUrlWithQuery(['price_min' => $priceMin])); ?>">
                                                    <?php if($priceMin == 0): ?>
                                                        Tous
                                                    <?php else: ?>
                                                        <?php echo e($priceMin); ?> €+
                                                    <?php endif; ?>
                                                </a>
                                            </li>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <li><hr class="dropdown-divider"></li>
                                <li class="dropdown-header text-primary fw-bold mb-2">Filtrer par prix maximum</li>
                                <div class="row row-cols-3 g-2 mb-3">
                                    <?php $__currentLoopData = [50, 100, 200, 500, 1000, 2000]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $priceMax): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col">
                                            <li>
                                                <a class="dropdown-item btn btn-sm btn-outline-secondary text-center rounded-pill px-2 py-1 <?php echo e(request('price_max') == $priceMax ? 'active-filter' : ''); ?>"
                                                   href="<?php echo e(request()->fullUrlWithQuery(['price_max' => $priceMax])); ?>">
                                                    <?php echo e($priceMax); ?> €-
                                                </a>
                                            </li>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <li><hr class="dropdown-divider"></li>
                                <li class="dropdown-header text-primary fw-bold mb-2">Note minimum</li>
                                <div class="row row-cols-3 g-2 mb-3">
                                    <?php $__currentLoopData = range(1, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rating): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col">
                                            <li>
                                                <a class="dropdown-item btn btn-sm btn-outline-secondary text-center rounded-pill px-2 py-1 <?php echo e(request('min_rating') == $rating ? 'active-filter' : ''); ?>"
                                                   href="<?php echo e(request()->fullUrlWithQuery(['min_rating' => $rating])); ?>">
                                                    <?php echo e($rating); ?> <i class="bi bi-star-fill"></i>
                                                </a>
                                            </li>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <li><hr class="dropdown-divider"></li>
                                <li class="dropdown-header text-primary fw-bold mb-2">Trier par</li>
                                <div class="list-group list-group-flush">
                                    <li>
                                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo e(request('sort_by') == '' ? 'active' : ''); ?>"
                                           href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => ''])); ?>">
                                            Par défaut
                                            <?php if(request('sort_by') == ''): ?> <i class="bi bi-check-lg"></i> <?php endif; ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo e(request('sort_by') == 'price_asc' ? 'active' : ''); ?>"
                                           href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => 'price_asc'])); ?>">
                                            Prix croissant
                                            <?php if(request('sort_by') == 'price_asc'): ?> <i class="bi bi-check-lg"></i> <?php endif; ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo e(request('sort_by') == 'price_desc' ? 'active' : ''); ?>"
                                           href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => 'price_desc'])); ?>">
                                            Prix décroissant
                                            <?php if(request('sort_by') == 'price_desc'): ?> <i class="bi bi-check-lg"></i> <?php endif; ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo e(request('sort_by') == 'rating_desc' ? 'active' : ''); ?>"
                                           href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => 'rating_desc'])); ?>">
                                            Meilleures notes
                                            <?php if(request('sort_by') == 'rating_desc'): ?> <i class="bi bi-check-lg"></i> <?php endif; ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo e(request('sort_by') == 'date_desc' ? 'active' : ''); ?>"
                                           href="<?php echo e(request()->fullUrlWithQuery(['sort_by' => 'date_desc'])); ?>">
                                            Plus récentes
                                            <?php if(request('sort_by') == 'date_desc'): ?> <i class="bi bi-check-lg"></i> <?php endif; ?>
                                        </a>
                                    </li>
                                </ul>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    
    
    <?php if($urgentArticles->count() > 0 || $premiumArticles->count() > 0): ?>
     <div class="p-4 rounded-3" style="background-color: #e03618;"> 
        <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="10000">
            <div class="carousel-inner">
                <?php
                  
                    $featuredArticles = $urgentArticles->concat($premiumArticles);
                    $chunks = $featuredArticles->chunk(4); // Changé à 4 articles par slide pour PC
                ?>

                <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="carousel-item <?php echo e($key === 0 ? 'active' : ''); ?>">
                        <div class="row row-cols-2 row-cols-lg-4 g-4"> 
                            <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col">
                                    <div class="card h-100 shadow-sm clickable-card" data-href="<?php echo e(route('articles.show', $article->id)); ?>">
                                        <div class="position-relative">
                                            <img src="<?php echo e($article->main_photo); ?>" class="card-img-top object-fit-cover" alt="<?php echo e($article->name); ?>">

                                            <?php if($article->is_urgent): ?>
                                                <span class="badge rounded-pill bg-danger text-light position-absolute top-0 start-0 m-2">🚨 Urgent</span>
                                            <?php elseif($article->is_premium): ?>
                                                <span class="badge rounded-pill bg-warning text-dark position-absolute top-0 start-0 m-2">⭐ Premium</span>
                                            <?php endif; ?>
                                            <div class="position-absolute top-0 end-0 p-2" onclick="event.stopPropagation()">
                                                <?php if(auth()->guard()->check()): ?>
                                                    <form id="favorite-form-<?php echo e($article->id); ?>" action="<?php echo e(route('articles.favorite', $article)); ?>" method="POST" class="d-inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php if(auth()->user()->favoriteArticles->contains($article)): ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm btn-favorite">
                                                                <i class="bi bi-heart-fill text-danger fs-5"></i>
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm btn-favorite">
                                                                <i class="bi bi-heart text-muted fs-5"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title text-truncate"><?php echo e($article->name); ?></h5>
                                            <p class="card-text text-muted mb-2"><?php echo e(Str::limit($article->description, 50)); ?></p>
                                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                                <strong class="text-primary"><?php echo e(number_format($article->price, 2)); ?> €</strong>
                                                <small class="text-muted">
                                                    <i class="bi bi-geo-alt"></i> <?php echo e($article->city->name ?? 'Ville inconnue'); ?>

                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
</div>
        <hr class="my-5 border-3 border-dark-subtle opacity-100">
    <?php endif; ?>

    


    
    <div class="modal fade" id="nearbyModal" tabindex="-1" aria-labelledby="nearbyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content search-form">
                <form id="nearbyForm" action="<?php echo e(route('articles.nearby')); ?>" method="GET">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-semibold text-primary" id="nearbyModalLabel">Recherche par Localisation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nearbyCategorySelect" class="form-label">Catégorie</label>
                            <select name="category_id" id="nearbyCategorySelect" class="form-select select2-category">
                                <option value="">Toutes les catégories</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="radiusSlider" class="form-label d-flex justify-content-between">
                                <span>Rayon de recherche</span>
                                <span><strong><span id="radiusValue">10</span> km</strong></span>
                            </label>
                            <input type="range" class="form-range distance-slider" name="radius" id="radiusSlider" min="1" max="100" value="10" step="1">
                            <div class="d-flex justify-content-between text-muted small">
                                <span>1 km</span>
                                <span>100 km</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Options de localisation</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="useCurrentLocation">
                                <label class="form-check-label" for="useCurrentLocation">Utiliser ma position actuelle</label>
                            </div>
                        </div>
                        <input type="hidden" name="lat" id="lat">
                        <input type="hidden" name="lng" id="lng">
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary proximity-btn" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary search-btn">Rechercher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <div class="row row-cols-2 row-cols-lg-4 g-4"> 
        <?php $__empty_1 = true; $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col">
                <div class="card h-100 shadow-sm clickable-card" data-href="<?php echo e(route('articles.show', $article->id)); ?>">
                    <div class="position-relative">
                        <img src="<?php echo e($article->main_photo); ?>" class="card-img-top object-fit-cover" style="height: 200px;" alt="<?php echo e($article->name); ?>">
                        <div class="position-absolute top-0 end-0 p-2" onclick="event.stopPropagation()">
                            <?php if(auth()->guard()->check()): ?>
                                <form id="favorite-form-<?php echo e($article->id); ?>" action="<?php echo e(route('articles.favorite', $article)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php if(auth()->user()->favoriteArticles->contains($article)): ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm btn-favorite">
                                            <i class="bi bi-heart-fill text-danger fs-5"></i>
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-sm btn-light rounded-circle p-1 shadow-sm btn-favorite">
                                            <i class="bi bi-heart text-muted fs-5"></i>
                                        </button>
                                    <?php endif; ?>
                                </form>
                            <?php endif; ?>
                        </div>
                        <?php if($article->photos->count() > 1): ?>
                            <span class="position-absolute bottom-0 end-0 bg-white px-2 py-1 m-1 rounded-circle border">
                                <?php echo e($article->photos->count()); ?> <i class="bi bi-images"></i>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate"><?php echo e($article->name); ?></h5>
                        <p class="card-text text-muted small mb-2 flex-grow-1"><?php echo e(Str::limit($article->description, 60)); ?></p>
                   <?php
    $statusValue = strtolower($article->status->value ?? $article->status);
?>


<?php if($statusValue === 'reserved'): ?>
    <span class="badge bg-info ms-auto mb-2 text-dark" style="font-size: 0.8rem;">
        <i class="bi bi-bookmark-check-fill"></i> Article réservé
    </span>


<?php elseif($article->is_sold || in_array($statusValue, ['shipped', 'delivered', 'completed'])): ?>
    
    <?php if($statusValue === 'delivered' || $statusValue === 'completed'): ?>
        <span class="badge bg-success ms-auto mb-2" style="font-size: 0.8rem;">
            <i class="bi bi-check-circle-fill"></i> Article vendu & livré
        </span>
    <?php elseif($statusValue === 'shipped'): ?>
        <span class="badge bg-danger ms-auto mb-2" style="font-size: 0.8rem;">
            <i class="bi bi-truck"></i> Article expédié
        </span>
    <?php else: ?>
        <span class="badge bg-warning ms-auto mb-2" style="font-size: 0.8rem;">
            <i class="bi bi-hourglass-split"></i> Vente en cours
        </span>
    <?php endif; ?>

<?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <strong class="text-primary"><?php echo e(number_format($article->price, 2)); ?> €</strong>
                            <small class="text-muted">
                                <?php if($article->city): ?>
                                    <i class="bi bi-geo-alt"></i> <?php echo e($article->city->name); ?>

                                    <?php if(isset($article->distance)): ?>
                                        (<?php echo e(number_format($article->distance, 1)); ?> km)
                                    <?php endif; ?>
                                <?php else: ?>
                                    <i class="bi bi-geo-alt"></i> Ville inconnue
                                <?php endif; ?>
                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> <?php echo e($article->created_at->diffForHumans()); ?>

                            </small>
                            <?php if(auth()->guard()->check()): ?>
                                <div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle-no-caret" type="button" id="dropdownMenuButton-<?php echo e($article->id); ?>" data-bs-toggle="dropdown" aria-expanded="false" onclick="event.stopPropagation()">
                                            <i class="bi bi-three-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton-<?php echo e($article->id); ?>">
                                            <li><a class="dropdown-item" href="<?php echo e(route('articles.show', $article->id)); ?>">Voir le détail</a></li>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $article)): ?>
                                                <li><a class="dropdown-item" href="<?php echo e(route('articles.edit', $article->id)); ?>">Modifier</a></li>
                                            <?php endif; ?>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $article)): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); confirmDelete(event, <?php echo e($article->id); ?>)">Supprimer</a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                    <form id="delete-form-<?php echo e($article->id); ?>" action="<?php echo e(route('articles.destroy', $article->id)); ?>" method="POST" style="display: none;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-info text-center p-4 rounded-3 shadow-sm">
                    <h4 class="alert-heading">Aucun article trouvé !</h4>
                    <p>Nous n'avons trouvé aucun article correspondant à vos critères de recherche.</p>
                    <hr>
                    <p class="mb-0">Essayez de modifier vos filtres ou votre mot-clé.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-5 d-flex justify-content-center">
        <?php echo e($articles->appends(request()->query())->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // --- Redirection de carte au clic (hors boutons spécifiques) ---
    document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', function(event) {
            // Vérifie si le clic n'est pas sur un bouton ou un lien à l'intérieur de la carte
            if (!event.target.closest('button') && !event.target.closest('a') && !event.target.closest('.dropdown-toggle-no-caret')) {
                window.location.href = this.dataset.href;
            }
        });
    });

    // --- Suppression avec confirmation SweetAlert ---
    window.confirmDelete = function(event, articleId) {
        event.preventDefault(); // Empêche la redirection immédiate du lien <a>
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

    // --- Géolocalisation automatique sur checkbox ---
    const useLocationCheckbox = document.getElementById("useCurrentLocation");
    const latInput = document.getElementById("lat");
    const lngInput = document.getElementById("lng");

    if (useLocationCheckbox) {
        useLocationCheckbox.addEventListener("change", function () {
            if (this.checked) {
                Swal.fire({
                    title: 'Récupération de la position...',
                    html: 'Veuillez autoriser l\'accès à votre position géographique.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        function (position) {
                            latInput.value = position.coords.latitude;
                            lngInput.value = position.coords.longitude;
                            Swal.fire('Position trouvée !', 'Vos coordonnées ont été pré-remplies pour la recherche de proximité.', 'success');
                        },
                        function (error) {
                            Swal.fire("Erreur de géolocalisation", "Impossible de récupérer votre position. Veuillez l'activer dans les paramètres de votre navigateur.<br><small>(" + error.message + ")</small>", "error");
                            useLocationCheckbox.checked = false;
                        }
                    );
                } else {
                    Swal.fire("Erreur", "La géolocalisation n'est pas supportée par votre navigateur.", "error");
                    useLocationCheckbox.checked = false;
                }
            } else {
                latInput.value = "";
                lngInput.value = "";
            }
        });
    }

    // Mise à jour dynamique de la valeur du rayon pendant le glissement
    const radiusSlider = document.getElementById('radiusSlider');
    const radiusValue = document.getElementById('radiusValue');

    if (radiusSlider && radiusValue) {
        radiusSlider.addEventListener('input', function () {
            radiusValue.textContent = this.value;
        });
    }

    // --- Initialisation Select2 ---
    if (typeof $ !== 'undefined') {
        // Pour la catégorie principale
        $('#categorySelect').select2({
            placeholder: "Toutes catégories",
            allowClear: true,
            theme: "bootstrap-5",
            width: '100%',
            minimumResultsForSearch: Infinity
        });

        // Pour la catégorie dans la modal de proximité
        $('#nearbyCategorySelect').select2({
            placeholder: "Toutes les catégories",
            allowClear: true,
            theme: "bootstrap-5",
            width: '100%',
            dropdownParent: $('#nearbyModal'),
            minimumResultsForSearch: Infinity
        });

        // Gestion du bouton effacer dans la barre de recherche principale
        const searchQueryInput = document.getElementById('searchQuery');
        const btnClearSearch = document.querySelector('.btn-clear-search');

        if (searchQueryInput && btnClearSearch) {
            searchQueryInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    btnClearSearch.style.opacity = '1';
                } else {
                    btnClearSearch.style.opacity = '0';
                }
            });

            btnClearSearch.addEventListener('click', function() {
                searchQueryInput.value = '';
                searchQueryInput.focus();
                this.style.opacity = '0';
                this.closest('form').submit();
            });
            // Initial check if there's already a query
            if (searchQueryInput.value.length > 0) {
                btnClearSearch.style.opacity = '1';
            }
        }

        // Animation des champs de recherche (focus/blur)
        $('.search-form .form-control, .search-form .form-select').on('focus', function() {
            $(this).closest('.search-form').css('box-shadow', '0 8px 24px rgba(0,0,0,0.12)');
        }).on('blur', function() {
            $(this).closest('.search-form').css('box-shadow', '0 4px 12px rgba(0,0,0,0.08)');
        });

        // Animation du bouton de recherche lors de la soumission
        $('.search-form').on('submit', function() {
            const searchButton = $(this).find('.search-btn');
            searchButton.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> <span class="d-none d-md-inline">Recherche...</span>').prop('disabled', true);
        });

        // Empêche la fermeture du dropdown des filtres avancés au clic sur les éléments
        $('#filterDropdown + .dropdown-menu').on('click', function (e) {
            e.stopPropagation();
        });
    }

    // --- Favoris AJAX ---
    document.querySelectorAll('form[id^="favorite-form-"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const url = this.action;
            const methodInput = this.querySelector('input[name="_method"]');
            const isDelete = methodInput && methodInput.value === 'DELETE';

            fetch(url, {
                method: isDelete ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const icon = form.querySelector('i');
                    if (isDelete) {
                        icon.classList.remove('bi-heart-fill', 'text-danger');
                        icon.classList.add('bi-heart', 'text-muted');
                        if (methodInput) methodInput.remove(); // supprime l'input hidden si déjà présent
                    } else {
                        icon.classList.remove('bi-heart', 'text-muted');
                        icon.classList.add('bi-heart-fill', 'text-danger');
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = '_method';
                        input.value = 'DELETE';
                        form.appendChild(input);
                    }

                    const btn = form.querySelector('button');
                    btn.classList.add('animate__animated', 'animate__pulse');
                    setTimeout(() => {
                        btn.classList.remove('animate__animated', 'animate__pulse');
                    }, 1000);
                } else {
                    Swal.fire('Erreur', data.message || 'Une erreur est survenue lors de la mise à jour des favoris.', 'error');
                }
            })
            .catch(error => {
                console.error('Erreur AJAX Favori:', error);
                Swal.fire('Erreur', 'Une erreur de connexion est survenue.', 'error');
            });
        });
    });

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
        --primary-color: #d74e33; /* Couleur principale Leboncoin-like */
        --primary-color-rgb: 215, 78, 51;
        --secondary-color: #6c757d;
        --light-bg: #f8f9fa;
        --card-shadow: rgba(0, 0, 0, 0.08);
        --hover-shadow: rgba(0, 0, 0, 0.15);
        --lb-blue: #002D5A; /* Bleu foncé Leboncoin */
        --lb-gray: #4A5568; /* Gris texte Leboncoin */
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
    .card {
        border: none;
        border-radius: 0.75rem; /* Coins arrondis pour les cartes */
        overflow: hidden; /* Assure que l'image respecte les coins arrondis */
        box-shadow: 0 4px 12px var(--card-shadow);
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        cursor: pointer; /* Indique que la carte est cliquable */
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px var(--hover-shadow);
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
        border-top-left-radius: 0.75rem; /* Assure les coins arrondis de l'image */
        border-top-right-radius: 0.75rem;
    }

    .card-body {
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-weight: 600;
        color: var(--lb-blue);
        margin-bottom: 0.5rem;
    }

    .card-text {
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .card-footer {
        background-color: white; /* Fond blanc pour le footer */
        border-top: 1px solid #e9ecef;
        padding: 0.75rem 1.25rem;
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .badge {
        font-weight: 600;
        padding: 0.4em 0.7em;
        border-radius: 0.35rem;
    }

    /* Bouton favori */
    .btn-favorite {
        background-color: white !important;
        color: #dc3545; /* Couleur du cœur rempli */
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
        z-index: 10; /* S'assure que le bouton est au-dessus de l'image */
    }
    .btn-favorite:hover {
        transform: scale(1.1);
        color: #c82333;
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
  .urgent-and-premium-carousel {
        background-color: #fb6c76 !important; /* Couleur rouge foncée comme demandé */
        max-width: 1000px; /* Largeur maximale de la section */
        margin: 0 auto; /* Centre la section */
    }

    .urgent-and-premium-carousel .card-img-top {
        height: 200px; /* Hauteur des images des articles dans le carrousel */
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
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/articles/index.blade.php ENDPATH**/ ?>