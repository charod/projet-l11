

<?php $__env->startSection('content'); ?>
                <?php
    use App\Enums\EchangeStatus;
?>
<div class="py-4">
  <div class="px-3">
        <h1 class="mb-4 text-center text-primary">Découvrez nos échanges</h1>
    </div>
<?php if(session('success')): ?>
        <div class="container"> 
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

  <?php 
    $hasQuery = request()->has('query') && filled(request('query')); 
    $currentCategoryId = request('category_id');
?>

<form action="<?php echo e(route('echanges.search')); ?>" method="GET" class="mb-5 search-form-container">
    <div class="row justify-content-center">
        
        <div class="col-12 col-lg-8 position-relative" style="z-index: 1050;">
            <div class="input-group input-group-lg border-0 shadow-lg rounded-pill overflow-hidden bg-white">
                <input type="text" name="query" id="searchQuery" class="form-control border-0 px-4 search-input" 
                       placeholder="Que recherchez-vous en échange ?" value="<?php echo e(request('query')); ?>">
                
                
                <button class="btn btn-link text-decoration-none border-start px-3 py-0" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-sliders2 text-primary"></i>
                    <span class="ms-2 d-none d-md-inline text-dark fw-medium">Filtres</span>
                </button>

                <button type="submit" class="btn btn-primary search-btn flex-shrink-0 d-flex align-items-center justify-content-center px-4">
                    <i class="bi bi-search me-0 me-md-2"></i> <span class="d-none d-md-inline">Rechercher</span>
                </button>
            </div>
        </div>

        
        <div class="collapse <?php echo e($hasQuery || request('category_id') ? 'show' : ''); ?> mt-3" id="filterCollapse">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-center py-2">
                
                
                <div class="dropdown">
                    <button class="btn btn-filter-pill dropdown-toggle <?php echo e($currentCategoryId ? 'active-pill' : ''); ?>" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-tag me-1"></i> 
                        <?php echo e($categories->firstWhere('id', $currentCategoryId)->name ?? 'Toutes catégories'); ?>

                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['category_id' => ''])); ?>">Toutes</a></li>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a class="dropdown-item rounded-3 <?php echo e($currentCategoryId == $category->id ? 'active' : ''); ?>" 
                                   href="<?php echo e(request()->fullUrlWithQuery(['category_id' => $category->id])); ?>">
                                   <?php echo e($category->name); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                
                <button type="button" class="btn btn-filter-pill <?php echo e(request('radius') ? 'active-pill' : ''); ?>" data-bs-toggle="modal" data-bs-target="#nearbyModal">
                    <i class="bi bi-geo-alt me-1"></i> 
                    <?php echo e(request('radius') ? 'Rayon: '.request('radius').'km' : 'Autour de moi'); ?>

                </button>

                
                <div class="dropdown">
                    <button class="btn btn-filter-pill dropdown-toggle <?php echo e(request('status') ? 'active-pill' : ''); ?>" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-info-circle me-1"></i> Statut
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['status' => ''])); ?>">Tous les statuts</a></li>
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['status' => 'available'])); ?>">Disponible</a></li>
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['status' => 'reserved'])); ?>">Réservé</a></li>
                    </ul>
                </div>

                
                <div class="dropdown">
                    <button class="btn btn-filter-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-sort-down me-1"></i> Trier
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2">
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'newest'])); ?>">Plus récents</a></li>
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['sort' => 'distance'])); ?>">Les plus proches</a></li>
                    </ul>
                </div>

                
                <?php if($currentCategoryId || request('radius') || request('status')): ?>
                    <a href="<?php echo e(route('echanges.index')); ?>" class="btn btn-sm btn-link text-danger text-decoration-none fw-bold">
                        Effacer tout
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>

    <div class="modal fade" id="nearbyModal" tabindex="-1" aria-labelledby="nearbyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content search-form">
                <form id="nearbyForm" action="<?php echo e(route('echanges.nearby')); ?>" method="GET">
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
<?php if($isSearch): ?>
        
        <h3 class="mb-4 fw-bold">Résultats de la recherche</h3>
    <div class="row row-cols-2 row-cols-lg-4 g-4">
        <?php $__empty_1 = true; $__currentLoopData = $echanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $echange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    
        <div class="col">
            <div class="card h-100 shadow-sm clickable-card" data-href="<?php echo e(route('echanges.show', $echange->id)); ?>">
             
                <div class="position-relative">
                  <img src="<?php echo e($echange->photos->first()->url ?? asset('images/default_image.jpg')); ?>" class="card-img-top object-fit-cover" style="height: 200px;" alt="<?php echo e($echange->name); ?>">
                    

                    <div class="position-absolute top-0 end-0 p-2" onclick="event.stopPropagation()">
                    <?php if(auth()->guard()->check()): ?>
    <div class="position-absolute top-0 end-0 p-2" style="z-index: 3;" onclick="event.stopPropagation()">
        <form action="<?php echo e(route('echanges.favorite', $echange)); ?>" method="POST" class="favorite-form-echange">
            <?php echo csrf_field(); ?>
            <?php $isFavorite = auth()->user()->favoriteEchanges->contains($echange); ?>
            <button type="submit" class="btn btn-white btn-sm rounded-circle shadow-sm border-0 d-flex align-items-center justify-content-center" style="width:32px; height:32px; transition: transform 0.2s ease;">
                <i class="bi <?php echo e($isFavorite ? 'bi-heart-fill text-danger' : 'bi-heart text-muted'); ?>"></i>
            </button>
        </form>
    </div>
    <?php endif; ?>
                    </div>

                    <?php if($echange->photos->count() > 1): ?>
                        <span class="position-absolute bottom-0 end-0 bg-white px-2 py-1 m-1 rounded-circle border">
                            <?php echo e($echange->photos->count()); ?> <i class="bi bi-images"></i>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-truncate"><?php echo e($echange->name); ?></h5>
                    <p class="card-text text-muted small mb-2 flex-grow-1"><?php echo e(Str::limit($echange->description, 60)); ?></p>


<div class="ms-auto mb-2">
    <?php switch($echange->status):
        
        case (EchangeStatus::SOLD): ?>
            <span class="badge bg-danger" style="font-size: 0.8rem;">
                <i class="bi bi-cart-check"></i> Article vendu
            </span>
            <?php break; ?>

        
        <?php case (EchangeStatus::RESERVED): ?>
            <span class="badge bg-info text-dark" style="font-size: 0.8rem;">
                <i class="bi bi-bookmark-fill"></i> Réservé
            </span>
            <?php break; ?>

        
        <?php case (EchangeStatus::EXCHANGED): ?>
        <?php case (EchangeStatus::COMPLETED): ?>
            <span class="badge bg-success" style="font-size: 0.8rem;">
                <i class="bi bi-check-circle-fill"></i> <?php echo e($echange->status->label()); ?>

            </span>
            <?php break; ?>

        
        <?php case (EchangeStatus::PENDING): ?>
            <span class="badge bg-warning text-dark" style="font-size: 0.8rem;">
                <i class="bi bi-clock-history"></i> En attente
            </span>
            <?php break; ?>

        
        <?php case (EchangeStatus::RETIRED): ?>
            <span class="badge bg-secondary" style="font-size: 0.8rem;">
                <i class="bi bi-x-circle"></i> Retiré
            </span>
            <?php break; ?>

        
        <?php default: ?>
            <?php if($echange->status === EchangeStatus::AVAILABLE): ?>
                <span class="badge bg-primary" style="font-size: 0.8rem;">
                    <i class="bi bi-check-lg"></i> Disponible
                </span>
            <?php endif; ?>
    <?php endswitch; ?>
</div>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                       
                        <small class="text-muted">
                            <?php if($echange->city): ?>
                                <i class="bi bi-geo-alt"></i> <?php echo e($echange->city->name); ?>

                                <?php if(isset($echange->distance)): ?>
                                    (<?php echo e(number_format($echange->distance, 1)); ?> km)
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
                            <i class="bi bi-clock"></i> <?php echo e($echange->created_at->diffForHumans()); ?>

                        </small>
                        <?php if(auth()->guard()->check()): ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['update', 'delete'], $echange)): ?>
                        <div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle-no-caret" type="button" id="dropdownMenuButton-<?php echo e($echange->id); ?>" data-bs-toggle="dropdown" aria-expanded="false" onclick="event.stopPropagation()">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton-<?php echo e($echange->id); ?>">
                                    <li><a class="dropdown-item" href="<?php echo e(route('echanges.show', $echange->id)); ?>">Voir le détail</a></li>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $echange)): ?>
                                    <li><a class="dropdown-item" href="<?php echo e(route('echanges.edit', $echange->id)); ?>">Modifier</a></li>
                                    <?php endif; ?>
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $echange)): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); confirmDelete(event, <?php echo e($echange->id); ?>)">Supprimer</a>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <form id="delete-form-<?php echo e($echange->id); ?>" action="<?php echo e(route('echanges.destroy', $echange->id)); ?>" method="POST" style="display: none;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                            </form>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info text-center p-4 rounded-3 shadow-sm">
                <h4 class="alert-heading">Aucun échange trouvé !</h4>
                <p>Nous n'avons trouvé aucun échange correspondant à vos critères de recherche.</p>
                <hr>
                <p class="mb-0">Essayez de modifier vos filtres ou votre mot-clé.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
<?php else: ?>


    <?php if(!$isSearch && $recentlyViewed->isNotEmpty()): ?>
    <div class="category-section mb-5 p-4 rounded-4" > 
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-800 text-indigo-night mb-0">
                <i class="bi bi-clock-history text-primary-indigo me-2"></i>Vos échanges consultés
            </h4>
        
        </div>

    <div class="horizontal-scroll" id="scrollContainer">
    <?php $__currentLoopData = $recentlyViewed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $echange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $firstPhoto = $echange->photos->first();
            $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : asset('images/default.jpg');
            
            // Palette de couleurs pour les avatars
          $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
    $userName = $echange->user->name ?? 'Utilisateur';
    $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
    
    // 2. Logique d'image : on utilise l'avatar du vendeur (pas auth()->user() sinon tu verras ta propre photo partout !)
    $userAvatar = ($echange->user && $echange->user->avatar) 
        ? asset('storage/avatars/' . $echange->user->avatar) 
        : null;
        ?>
        
 <div class="scroll-item">
            <div class="product-item-container clickable-card" data-href="<?php echo e(route('echanges.show', $echange->id)); ?>">
                
                
                <div class="d-flex align-items-center mb-2 px-1">
                  <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden" 
         style="width: 22px; height: 22px; background-color: <?php echo e($userColor); ?>; border: 1px solid rgba(0,0,0,0.05);">
        
        <?php if($userAvatar): ?>
            
            <img src="<?php echo e($userAvatar); ?>" 
                 alt="<?php echo e($userName); ?>" 
                 style="width: 100%; height: 100%; object-fit: cover;">
        <?php else: ?>
            
            <span class="text-white fw-bold" style="font-size: 9px;">
                <?php echo e(strtoupper(substr($userName, 0, 1))); ?>

            </span>
        <?php endif; ?>

    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span class="fw-700 text-dark small text-truncate" style="max-width: 80px;"><?php echo e($echange->user->name ?? 'Utilisateur'); ?></span>
                        <span class="text-warning small d-flex align-items-center" style="font-size: 10px;">
                            <i class="bi bi-star-fill"></i>
                            <b class="ms-1 text-dark"><?php echo e($echange->user ? number_format($echange->user->moyenneAvis(), 1) : '0.0'); ?></b>
                        </span>
                    </div>
                </div>

                 
                <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm-hover" style="height: 190px; background: #f8f9fa;">
                    <?php if(auth()->guard()->check()): ?>
                   <div class="position-absolute top-0 end-0 p-2" style="z-index: 3;" onclick="event.stopPropagation()">
    <form action="<?php echo e(route('echanges.favorite', $echange)); ?>" method="POST" class="favorite-form-echange">
        <?php echo csrf_field(); ?>
        <?php $isFavorite = auth()->user()->favoriteEchanges->contains($echange); ?>
        <button type="submit" class="btn-fav-premium <?php echo e($isFavorite ? 'active' : ''); ?>">
            <i class="bi <?php echo e($isFavorite ? 'bi-heart-fill' : 'bi-heart'); ?>"></i>
        </button>
    </form>
</div>
                    <?php endif; ?>

                    <img src="<?php echo e($imageSrc); ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo e($echange->name); ?>">
                    
                    <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.7rem; z-index: 2;">
                        <i class="bi bi-arrow-left-right me-1"></i>Échange
                    </span>
                </div>

                
                <div class="px-1">
                    <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 0.95rem;"><?php echo e($echange->name); ?></h6>

                    <div class="text-muted mb-1" style="font-size: 12px;">
                        <i class="bi bi-hand-index-thumb me-1"></i> Remise en main propre
                    </div>

                    <div class="text-muted d-flex justify-content-between align-items-center" style="font-size: 11px;">
                        <span class="text-truncate" style="max-width: 60%;">
                            <?php echo e($echange->city->name ?? 'France'); ?>

                        </span>
                        <span><?php echo e($echange->created_at->diffForHumans()); ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

     <?php $__currentLoopData = $categoriesWithEchanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
     <?php
      $catName = $category->name; 
            $iconClass = $categoryIcons[$catName] ?? 'bi bi-grid-fill';
            ?>
    <div class="mb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="fw-bold mb-0 text-indigo-night d-flex align-items-center">
                        
                        <i class="<?php echo e($iconClass); ?> text-primary me-2 fs-4"></i>
                        <?php echo e($catName); ?>

                    </h4>
          <a href="<?php echo e(route('explorer.echanges.category', ['categoryName' => $category->name])); ?>" 
    class="badge bg-white text-primary border fw-700 shadow-sm text-decoration-none px-3 py-2 rounded-pill d-flex align-items-center gap-1 hover-lift">
        Voir plus
        <i class="bi bi-arrow-right fs-6"></i>
</a>
        </div>

           <div class="horizontal-scroll" id="scrollContainer">
          <?php $__currentLoopData = $category->echanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $echange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            // 1. Image de l'échange
            $firstPhoto = $echange->photos->first();
            $imageSrc = $firstPhoto ? ($firstPhoto->url ?? asset('storage/' . $firstPhoto->path)) : asset('images/default.jpg');
            
            // 2. Infos Utilisateur & Avatar (LA CORRECTION EST ICI)
            $userName = $echange->user->name ?? 'Utilisateur';
            $userAvatar = ($echange->user && $echange->user->avatar) 
                ? asset('storage/avatars/' . $echange->user->avatar) 
                : null;

            // 3. Palette de couleurs pour les initiales
            $avatarColors = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#6366f1'];
            $userColor = $avatarColors[crc32($userName) % count($avatarColors)];
     
       
        ?>
          <div class="scroll-item">
            <div class="product-item-container clickable-card" data-href="<?php echo e(route('echanges.show', $echange->id)); ?>">
                
                
                <div class="d-flex align-items-center mb-2 px-1">
                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center shadow-sm overflow-hidden" 
                         style="width: 22px; height: 22px; background-color: <?php echo e($userAvatar ? '#f8f9fa' : $userColor); ?>; border: 1px solid rgba(0,0,0,0.05);">
                        
                        <?php if($userAvatar): ?>
                            <img src="<?php echo e($userAvatar); ?>" 
                                 alt="<?php echo e($userName); ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <span class="text-white fw-bold" style="font-size: 9px;">
                                <?php echo e(strtoupper(substr($userName, 0, 1))); ?>

                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex align-items-center gap-1">
                        <span class="fw-700 text-dark small text-truncate" style="max-width: 80px;"><?php echo e($userName); ?></span>
                        <span class="text-warning small d-flex align-items-center" style="font-size: 10px;">
                            <i class="bi bi-star-fill"></i>
                            <b class="ms-1 text-dark"><?php echo e($echange->user ? number_format($echange->user->moyenneAvis(), 1) : '0.0'); ?></b>
                        </span>
                    </div>
                </div>

                
                <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm-hover" style="height: 190px; background: #f8f9fa;">
                    <?php if(auth()->guard()->check()): ?>
                <div class="position-absolute top-0 end-0 p-2" style="z-index: 3;" onclick="event.stopPropagation()">
    <form action="<?php echo e(route('echanges.favorite', $echange)); ?>" method="POST" class="favorite-form-echange">
        <?php echo csrf_field(); ?>
        <?php $isFavorite = auth()->user()->favoriteEchanges->contains($echange); ?>
        <button type="submit" class="btn-fav-premium <?php echo e($isFavorite ? 'active' : ''); ?>">
            <i class="bi <?php echo e($isFavorite ? 'bi-heart-fill' : 'bi-heart'); ?>"></i>
        </button>
    </form>
</div>
                    <?php endif; ?>

                    <img src="<?php echo e($imageSrc); ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo e($echange->name); ?>">
                    
                    <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.7rem; z-index: 2;">
                        <i class="bi bi-arrow-left-right me-1"></i>Échange
                    </span>
                </div>

                
                <div class="px-1">
                    <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 0.95rem;"><?php echo e($echange->name); ?></h6>
                    <div class="text-muted mb-1" style="font-size: 12px;">
                        <i class="bi bi-hand-index-thumb me-1"></i> Main propre
                    </div>
                    <div class="text-muted d-flex justify-content-between align-items-center" style="font-size: 11px;">
                        <span class="text-truncate" style="max-width: 60%;">
                            <?php echo e($echange->city->name ?? 'France'); ?>

                        </span>
                        <span><?php echo e($echange->created_at->diffForHumans()); ?></span>
                    </div>
                </div>
            </div>
        </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</div>
    <div class="mt-5 d-flex justify-content-center">
        <?php echo e($echanges->appends(request()->query())->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script>
const slider = document.getElementById('scrollContainer');

let isDown = false;
let startX;
let scrollLeft;

slider.addEventListener('mousedown', (e) => {
    isDown = true;
    slider.classList.add('dragging');
    startX = e.pageX - slider.offsetLeft;
    scrollLeft = slider.scrollLeft;
});

slider.addEventListener('mouseleave', () => {
    isDown = false;
    slider.classList.remove('dragging');
});

slider.addEventListener('mouseup', () => {
    isDown = false;
    slider.classList.remove('dragging');
});

slider.addEventListener('mousemove', (e) => {
    if (!isDown) return;
    e.preventDefault();

    const x = e.pageX - slider.offsetLeft;
    const walk = (x - startX) * 1.5; // vitesse du drag
    slider.scrollLeft = scrollLeft - walk;
});
</script>
<script>
let startTouchX = 0;
let scrollStart = 0;

slider.addEventListener('touchstart', (e) => {
    startTouchX = e.touches[0].pageX;
    scrollStart = slider.scrollLeft;
});

slider.addEventListener('touchmove', (e) => {
    const x = e.touches[0].pageX;
    const walk = (x - startTouchX) * 1.5;
    slider.scrollLeft = scrollStart - walk;
});
</script>
<script>
 document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', function(event) {
            if (
                !event.target.closest('button') &&
                !event.target.closest('a') &&
                !event.target.closest('.dropdown-toggle-no-caret')
            ) {
                window.location.href = this.dataset.href;
            }
        });
    });
    

    // --- Suppression avec confirmation SweetAlert ---
    window.confirmDelete = function(event, echangeId) {
        event.preventDefault(); // Empêche la redirection immédiate du lien <a>
        Swal.fire({
            title: 'Confirmer la suppression',
            text: "Cette action est irréversible et supprimera l'échange définitivement !",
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
                        document.getElementById(`delete-form-${echangeId}`).submit();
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

   document.querySelectorAll('.favorite-form-echange').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const button = form.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;

        const actionUrl = form.action;
        
        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'POST'
            }
        })
        .then(r => r.json())
        .then(data => {
            // Synchronisation de tous les boutons d'échange ayant la même URL
            const allRelatedForms = document.querySelectorAll(`.favorite-form-echange[action="${actionUrl}"]`);
            
            allRelatedForms.forEach(relatedForm => {
                const icon = relatedForm.querySelector('i');
                const btn = relatedForm.querySelector('button');

                if (data.is_favorite) {
                    icon.classList.remove('bi-heart', 'text-muted');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                } else {
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart', 'text-muted');
                }
                
                // Animation de confirmation
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => btn.style.transform = 'scale(1)', 200);
            });
        })
        .catch(error => console.error('Erreur:', error))
        .finally(() => {
            document.querySelectorAll(`.favorite-form-echange[action="${actionUrl}"] button`)
                .forEach(b => b.disabled = false);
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
 .horizontal-scroll {
    display: flex;
    gap: 12px; /* Un peu moins d'espace pour gagner de la place */
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    padding-bottom: 15px;
    -webkit-overflow-scrolling: touch; /* Défilement fluide iOS */
    scrollbar-width: none; /* Cache scrollbar Firefox */
}

.horizontal-scroll::-webkit-scrollbar {
    display: none; /* Cache scrollbar Chrome/Safari */
}

/* LA CLÉ : 2 images complètes + un bout de la 3ème (approx 42% par carte) */
.scroll-item {
    flex: 0 0 42%; 
    min-width: 42%;
    scroll-snap-align: start;
}

/* Format Image 4:5 Portrait */
.photo-wrapper-portrait {
    width: 100%;
    padding-top: 125%; /* Ratio 4:5 (5/4 = 1.25) */
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #f8f9fa;
}

.photo-wrapper-portrait img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Ajustement pour tablettes */
@media (min-width: 768px) {
    .scroll-item {
        flex: 0 0 22%; /* 4 images complètes + bout de la 5ème */
    }
}
    :root {
          --primary-color: #e65c4f;       /* Indigo vibrant (Action principale) */
        --primary-color-rgb: 79, 70, 229;
        --secondary-color: #10b981;     /* Émeraude (Pour le Don / Succès) */
        --accent-color: #f59e0b;        /* Ambre (Pour le Troc / Urgent) */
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
.btn-plus-rotate {
    width: 38px;
    height: 38px;
    background-color: #4f46e5; /* Ton Indigo Main */
    color: white !important;
    border-radius: 50%;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* L'icône + à l'intérieur */
.btn-plus-rotate i {
    font-size: 1.5rem;
    line-height: 0;
    transition: transform 0.4s ease-in-out;
}

/* Effet au survol du bouton */
.btn-plus-rotate:hover {
    background-color: #4338ca; /* Indigo un poil plus foncé */
    transform: scale(1.1); /* Légère expansion du bouton */
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

/* La rotation du + au survol */
.btn-plus-rotate:hover i {
    transform: rotate(90deg); /* Tourne d'un quart de tour */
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

   .btn-fav-premium {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    border: none;
    /* Effet de verre pour la visibilité sur fond clair */
    background: rgba(255, 255, 255, 0.8) !important;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    
    /* Ombre portée douce pour détacher du fond */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    cursor: pointer;
}

/* État non-liké (Cœur vide) */
.btn-fav-premium i {
    color: #2d3748; /* Un gris très foncé/anthracite presque noir */
    font-size: 1.1rem;
    transition: transform 0.2s ease;
}

/* État liké (Cœur rempli) */
.btn-fav-premium.active i {
    color: #ef4444 !important; /* Rouge vif */
}

/* Hover effect */
.btn-fav-premium:hover {
    transform: scale(1.1);
    background: rgba(255, 255, 255, 1) !important;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
}

.btn-fav-premium:active {
    transform: scale(0.9);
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
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/echanges/index.blade.php ENDPATH**/ ?>