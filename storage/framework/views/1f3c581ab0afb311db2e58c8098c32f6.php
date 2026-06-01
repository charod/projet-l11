

<?php $__env->startSection('content'); ?>
<div class="py-0">
    <!-- Titre principal -->
<div class="text-center mb-5 mt-4">


    <p class="lead text-muted fs-6 mx-auto" style="max-width: 550px; line-height: 1.6;">
        Donner, c'est offrir une seconde vie. <span class="fw-700 text-primary-indigo">Trouvez des objets gratuits</span> 
        proposés par la communauté près de chez vous.
    </p>


    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Formulaire de recherche + filtres -->
<?php 
    $hasQuery = request()->filled('query'); 
    $currentCategoryId = request('category_id');
    $hasFilters = $hasQuery || $currentCategoryId || request()->filled('radius') || request()->filled('condition');
?>
<form action="<?php echo e(route('donations.index')); ?>" method="GET" class="mb-5 px-2">
    <div class="row justify-content-center">
        
        <div class="col-12 col-lg-9 position-relative">
            <div class="search-wrapper-indigo shadow-lg rounded-pill bg-white d-flex align-items-center p-2 border">
                
                <i class="bi bi-search ms-3 text-primary-indigo fs-5"></i>
                
                
                <input type="text" name="query" id="searchQuery" 
                       class="form-control border-0 shadow-none px-3 search-input-indigo" 
                       placeholder="Que cherchez-vous à donner ou recevoir ?" 
                       value="<?php echo e(request('query')); ?>">
                
                
                <div class="vr mx-2 d-none d-md-block opacity-10" style="height: 30px;"></div>
     
  
<button class="btn btn-link text-indigo-night text-decoration-none fw-700 px-3 d-flex align-items-center gap-2" 
        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapseDon">
    <i class="bi bi-sliders2"></i>
    <span class="d-none d-sm-inline">Filtres</span> 
</button>

                
                <button type="submit" class="btn btn-primary-indigo rounded-pill px-4 py-2 fw-700 shadow-sm ms-md-2">
                    <span class="d-none d-md-inline">Rechercher</span>
                    <i class="bi bi-search d-md-none"></i>
                </button>
            </div>
        </div>

        
      <div class="collapse <?php echo e($hasFilters ? 'show' : ''); ?> mt-4" id="filterCollapseDon">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-center py-2">
                
                
                <div class="dropdown">
                    <button class="btn btn-filter-pill-indigo dropdown-toggle <?php echo e($currentCategoryId ? 'active' : ''); ?>" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-grid-3x3-gap-fill me-2"></i> 
                        <?php echo e($categories->firstWhere('id', $currentCategoryId)->name ?? 'Catégories'); ?>

                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2 mt-2">
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['category_id' => ''])); ?>">Toutes les catégories</a></li>
                        <hr class="dropdown-divider opacity-10">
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

                
                <button type="button" class="btn btn-filter-pill-indigo <?php echo e(request('radius') ? 'active' : ''); ?>" data-bs-toggle="modal" data-bs-target="#nearbyModal">
                    <i class="bi bi-geo-alt-fill me-2"></i> 
                    <?php echo e(request('radius') ? 'Dans les '.request('radius').'km' : 'Près de moi'); ?>

                </button>

                
                <div class="dropdown">
                    <button class="btn btn-filter-pill-indigo dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-stars me-2"></i> État
                    </button>
                    <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2 mt-2">
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['condition' => 'new'])); ?>">Comme neuf</a></li>
                        <li><a class="dropdown-item rounded-3" href="<?php echo e(request()->fullUrlWithQuery(['condition' => 'good'])); ?>">Bon état</a></li>
                    </ul>
                </div>

                
                <?php if($hasQuery || $currentCategoryId || request('radius')): ?>
                    <a href="<?php echo e(route('donations.index')); ?>" class="btn btn-sm text-danger fw-700 text-decoration-none ms-2">
                        <i class="bi bi-x-circle-fill me-1"></i> Réinitialiser
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>

  <div class="container-fluid px-4">



    <?php if($isFilteredByCategory): ?>
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h2 class="fw-800 text-indigo-night mb-0">Résultats de recherche</h2>
            <a href="<?php echo e(route('donations.index')); ?>" class="btn btn-light rounded-pill fw-700 shadow-sm border px-4">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
        </div>

        <?php if($donations->isEmpty()): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border mb-5">
                <div class="text-indigo-night opacity-20 mb-3">
                    <i class="bi bi-search" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-700 text-indigo-night">Aucun don trouvé</h4>
                <p class="text-muted small">Essayez d'élargir vos filtres ou de changer de ville.</p>
            </div>
        <?php else: ?>
     
            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-7 g-3 mb-5">
                <?php $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col">
                        <?php echo $__env->make('partials.donation-card', ['donation' => $donation], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($donations->links()); ?>

            </div>
        <?php endif; ?>

    <?php else: ?>

        <?php if($recentlyViewed->isNotEmpty()): ?>
            <div class="section-history mb-5 p-4 rounded-4 position-relative overflow-hidden" 
                 style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(6, 182, 212, 0.02) 100%);">
                
                
                <div class="position-absolute top-0 end-0 p-3 opacity-10">
                    <i class="bi bi-clock-history display-1 text-primary-indigo"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 position-relative">
                    <h4 class="fw-800 text-indigo-night mb-0">
                        <i class="bi bi-lightning-charge-fill text-info-cyan me-2"></i>Vos dernières consultations
                    </h4>
                </div>

                <div class="donation-carousel-container position-relative">
                    <div class="swiper categorySwiper px-1">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $recentlyViewed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide h-auto">
                                    <?php echo $__env->make('partials.donation-card', ['donation' => $donation], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
              </div>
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
    
        <?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $catName = $category->name;
             $iconClass = $categoryIcons[$category->name] ?? 'bi bi-grid-fill';
        ?>
            <div class="category-section mb-5">
                
               <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
               <h6 class="fw-bold mb-0 text-indigo-night d-flex align-items-center">
    
    <i class="<?php echo e($iconClass); ?> text-primary me-2 fs-5"></i>
    <?php echo e($catName); ?>

</h6>
    
    <a href="<?php echo e(route('explorer.donations.category', ['categoryName' => $category->name])); ?>" 
       class="btn-plus-rotate shadow-sm d-flex align-items-center justify-content-center text-decoration-none">
        <i class="bi bi-plus"></i>
    </a>
</div>

                
                <div class="donation-carousel-container position-relative">
                    <div class="swiper categorySwiper px-1">
                        <div class="swiper-wrapper">
                            <?php $__currentLoopData = $category->donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="swiper-slide h-auto">
                                    <?php echo $__env->make('partials.donation-card', ['donation' => $donation], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                   </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            
            <div class="text-center py-5">
                <div class="mb-3 opacity-20">
                    <i class="bi bi-box2-heart" style="font-size: 3rem; color: var(--indigo-night);"></i>
                </div>
                <h5 class="text-muted fw-600">Aucun don disponible pour le moment</h5>
                <p class="small text-muted">Revenez un peu plus tard ou soyez le premier à donner !</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    .donation-carousel-container .swiper-button-next,
    .donation-carousel-container .swiper-button-prev {
        background: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .donation-carousel-container .swiper-button-next::after,
    .donation-carousel-container .swiper-button-prev::after {
        font-size: 1rem;
        font-weight: bold;
    }

    /* Animation au survol */
    .clickable-card {
        transition: transform 0.2s ease;
    }
    .clickable-card:hover {
        transform: translateY(-5px);
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    const swiper = new Swiper('.donationSwiper', {
        slidesPerView: 2.2, // On en montre un bout du 3ème pour inciter au scroll
        spaceBetween: 12,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            // Mobile (3 complets)
            480: {
                slidesPerView: 3,
                spaceBetween: 12
            },
            // Tablette
            768: {
                slidesPerView: 4,
                spaceBetween: 15
            },
            // PC (7 items)
            1200: {
                slidesPerView: 7,
                spaceBetween: 15
            }
        }
    });
document.addEventListener('DOMContentLoaded', function() {
    // On initialise tous les carrousels de catégories
    const swipers = document.querySelectorAll('.categorySwiper');
    
    swipers.forEach(el => {
        new Swiper(el, {
            slidesPerView: 2.2,
            spaceBetween: 10,
            navigation: {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            },
            breakpoints: {
                480: { slidesPerView: 3, spaceBetween: 12 },
                768: { slidesPerView: 5, spaceBetween: 15 },
                1200: { slidesPerView: 7, spaceBetween: 15 }
            }
        });
    });
});
    document.querySelectorAll('.favorite-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const button = form.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;

        // On récupère l'ID du don depuis l'action du formulaire pour synchroniser les autres cartes
        const actionUrl = form.action;
        
        fetch(actionUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'POST' // On utilise le contrôleur simplifié avec toggle
            }
        })
        .then(r => r.json())
        .then(data => {
            // SYNCHRONISATION : On cherche TOUS les formulaires sur la page qui ont la même action
            const allRelatedForms = document.querySelectorAll(`.favorite-form[action="${actionUrl}"]`);
            
            allRelatedForms.forEach(relatedForm => {
                const icon = relatedForm.querySelector('i');
                const btn = relatedForm.querySelector('button');

                if (data.is_favorite) {
                    // État Favori : Rouge partout
                    icon.classList.remove('bi-heart', 'text-muted');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                } else {
                    // État Normal : Gris partout
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart', 'text-muted');
                }
                
                // Petit effet de battement sur tous les boutons synchronisés
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => btn.style.transform = 'scale(1)', 200);
            });
        })
        .catch(error => console.error('Erreur:', error))
        .finally(() => {
            // On réactive les boutons de tous les formulaires liés
            document.querySelectorAll(`.favorite-form[action="${actionUrl}"] button`)
                .forEach(b => b.disabled = false);
        });
    });
});

</script>
        <!-- Pagination -->
       
<div class="mt-5 d-flex justify-content-center">
    <?php if(method_exists($donations, 'links')): ?>
        <?php echo e($donations->withQueryString()->links()); ?>

    <?php endif; ?>
</div>
   
</div>


<?php echo $__env->make('partials.nearby_modal', ['route' => 'donations.index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<style>
    /* Si tu n'as pas encore cette couleur dans ton CSS principal */
    .text-info-cyan {
        color: #06b6d4 !important; /* Un cyan électrique qui ressort sur l'indigo */
    }
    
    .fw-800 {
        font-weight: 800 !important;
    }
    
    .text-indigo-night {
        color: #1e1b4b !important; /* Ton bleu nuit de référence */
    }

    .bg-primary-indigo {
        background-color: #4f46e5 !important;
    }
    .search-wrapper-indigo {
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0 !important;
    }
    .search-wrapper-indigo:focus-within {
        border-color: #4f46e5 !important;
        box-shadow: 0 15px 35px rgba(79, 70, 229, 0.12) !important;
    }

    /* Style des Inputs */
    .search-input-indigo::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    /* Style des Pills de Filtres */
    .btn-filter-pill-indigo {
        background: white;
        border: 1.5px solid #e2e8f0;
        color: #1e1b4b;
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 700;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }
    .btn-filter-pill-indigo:hover {
        border-color: #4f46e5;
        background: rgba(79, 70, 229, 0.02);
    }
    .btn-filter-pill-indigo.active {
        background: #4f46e5;
        color: white;
        border-color: #4f46e5;
    }
    .hover-move-right {
        transition: all 0.2s ease;
        letter-spacing: 0.5px;
    }
    .hover-move-right:hover {
        color: #06b6d4 !important; /* Change en cyan au survol */
    }
    .hover-move-right:hover i {
        transform: translateX(4px);
    }
    
    /* Harmonisation des hauteurs des cartes dans le swiper */
    .swiper-slide {
        height: auto !important;
    }
    
    .category-section h4 {
        letter-spacing: -0.5px;
    }
    .text-info-cyan { color: #06b6d4 !important; }
    .bg-indigo-night { background-color: #1e1b4b !important; }
    .bg-soft-cyan { background-color: rgba(6, 182, 212, 0.1) !important; }
    .text-muted-light { color: #a1a1aa !important; }
    .fw-800 { font-weight: 800 !important; }

    /* Effets de carte */
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(30, 27, 75, 0.15) !important;
    }
 .btn-plus-rotate {
        width: 42px;
        height: 42px;
        background-color: #4f46e5;
        color: white !important;
        border-radius: 50%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-plus-rotate i { font-size: 1.8rem; transition: transform 0.4s ease-in-out; }
    .btn-plus-rotate:hover {
        background-color: #4338ca;
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    .btn-plus-rotate:hover i { transform: rotate(90deg); }

    .card-zoom {
        transition: transform 0.5s ease;
    }
    .clickable-card:hover .card-zoom {
        transform: scale(1.1);
    }

    /* Verre givré pour le bouton favoris quand non-favori */
    .btn-white-glass {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    .btn-white {
        background: white;
    }
</style>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/donations/index.blade.php ENDPATH**/ ?>