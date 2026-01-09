

<?php $__env->startSection('styles'); ?>
<style>
    /* Styles généraux pour leboncoin-like */
    body {
        background-color: #f2f4f5; /* Fond clair */
    }

    .container {
        max-width: 1200px; /* Augmenter la largeur maximale pour 7 colonnes */
    }

    /* En-tête du profil */
    .profile-header {
        background-color: #ffffff;
        padding: 2rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .profile-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
    }

    .profile-header .lead {
        font-size: 1rem;
        color: #666;
    }

    .leboncoin-tabs .nav-link {
        color: #666;
        font-weight: 600;
        border: none;
        border-bottom: 3px solid transparent; /* Bordure transparente pour le non-actif */
        padding: 1rem 0.5rem;
        transition: all 0.3s ease;
    }

    .leboncoin-tabs .nav-link.active {
        color: #007bff; /* Couleur primaire pour l'actif */
        border-bottom-color: #007bff; /* Bordure bleue pour l'actif */
        background-color: transparent;
    }

    .leboncoin-tabs .nav-link:hover:not(.active) {
        color: #0056b3;
        border-bottom-color: #a7d9ff; /* Légère couleur au survol */
    }

    /* Boutons d'action */
    .profile-actions .btn {
        font-size: 0.9rem;
        padding: 0.6rem 1rem;
        border-radius: 8px;
    }

    /* Cartes d'articles (annonces) */
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden; /* Assure que les coins arrondis fonctionnent avec l'image */
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        display: flex; /* Utiliser flexbox pour la carte */
        flex-direction: column; /* Organiser le contenu en colonne */
        height: 100%; /* S'assurer que les cartes ont la même hauteur */
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .leboncoin-card-link {
        text-decoration: none;
        color: inherit;
        display: flex; /* Utiliser flexbox pour le lien */
        flex-direction: column; /* Pour que le contenu à l'intérieur du lien soit en colonne */
        flex-grow: 1; /* Permet au lien de prendre tout l'espace disponible */
    }
.article-card {
    height: 260px;
    transition: transform 0.2s ease-in-out;
    overflow: hidden;
}
.article-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.article-card:hover .article-img {
    transform: scale(1.05);
}
.article-card .dropdown .btn {
    background-color: rgba(255,255,255,0.9);
    border: none;
}

.article-card .dropdown .btn:hover {
    background-color: rgba(255,255,255,1);
}
    .article-img {
        height: 150px; /* Augmenter la taille de l'image pour un affichage vertical */
        width: 100%;
        object-fit: cover;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px; /* Coins arrondis en haut pour carte verticale */
        border-bottom-left-radius: 0; /* Supprimer l'arrondi en bas à gauche */
    }

    .card-body {
        padding: 1rem;
        flex-grow: 1; /* Permet au corps de prendre de l'espace */
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Pour pousser la ville/date en bas */
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .card-text {
        font-size: 0.85rem;
        color: #666;
        line-height: 1.4;
        margin-bottom: 0.5rem; /* Ajuster la marge */
    }

    .card-options {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
    }
    .card-options .btn {
        background-color: rgba(255, 255, 255, 0.9);
        border: none;
        color: #555;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .card-options .btn:hover {
        background-color: rgba(255, 255, 255, 1);
        color: #333;
    }

    /* Avis */
    .star-rating {
        font-size: 1.6rem; /* Taille des étoiles */
    }

    .star-rating .fa-star, .star-rating .fa-star-half-alt {
        color: #ffc107; /* Couleur jaune Bootstrap */
    }

    /* Modale de suppression */
    .modal-header.bg-danger {
        background-color: #dc3545 !important;
    }
    .btn-close-white {
        filter: brightness(0) invert(1); /* Rend l'icône de fermeture blanche */
    }

    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .profile-header {
            padding: 1.5rem 1rem;
        }
        .profile-header h1 {
            font-size: 1.5rem;
        }
        .leboncoin-tabs .nav-link {
            font-size: 0.9rem;
            padding: 0.8rem 0.5rem;
        }
        /* Enlever l'ancienne image-size car on passe en vertical */
        /* .article-img { height: 100px; } */ 
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="profile-header text-center mb-4">
        
        <h1>
            <span class="text-primary"><?php echo e($user->name); ?></span>
            <?php if($user->is_kyc_verified): ?>
                <span class="badge bg-success ms-2" title="Compte vérifié">
                    <i class="bi bi-patch-check-fill"></i> Vérifié
                </span>
            <?php endif; ?>
        </h1>
        <p class="lead"><?php echo e($user->email); ?></p>

    <div class="mb-3">
        <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill bg-light border">
            
            <span class="me-3">
                <i class="bi bi-circle-fill <?php echo e($user->is_online ? 'text-success' : 'text-secondary'); ?>" style="font-size: 0.7rem;"></i>
                <small class="fw-bold">
                    <?php echo e($user->is_online ? 'En ligne' : 'Vu ' . ($user->last_seen ? $user->last_seen->diffForHumans() : 'il y a longtemps')); ?>

                </small>
            </span>

            
            <?php if($user->average_response_time): ?>
                <span class="text-muted border-start ps-3">
                    <i class="bi bi-lightning-charge-fill text-warning"></i>
                    <small><?php echo e($user->average_response_time); ?></small>
                </span>
            <?php endif; ?>
        </div>
    </div>
        
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
            <?php $__currentLoopData = $user->badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $badgeClasses = '';
                    $badgeIcon = '';
                    switch ($badge->slug) {
                        case 'nouveau-membre': $badgeClasses = 'bg-info text-dark'; $badgeIcon = 'bi bi-person-fill'; break;
                        case 'ancien': $badgeClasses = 'bg-primary'; $badgeIcon = 'bi bi-clock-fill'; break;
                        case 'vendeur-chevronne': $badgeClasses = 'bg-warning text-dark'; $badgeIcon = 'bi bi-award-fill'; break;
                        case 'bonne-reputation': $badgeClasses = 'bg-success'; $badgeIcon = 'bi bi-star-fill'; break;
                        default: $badgeClasses = 'bg-secondary'; $badgeIcon = 'bi bi-dot';
                    }
                ?>
                <span class="badge <?php echo e($badgeClasses); ?>" title="<?php echo e($badge->description); ?>">
                    <i class="<?php echo e($badgeIcon); ?> me-1"></i> <?php echo e($badge->name); ?>

                </span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <ul class="nav nav-tabs nav-justified okazcoin-tabs mb-4" id="profileTab" role="tablist">
        <li class="nav-item" role="presentation">
            
            <a class="nav-link active" id="articles-tab" data-bs-toggle="tab" href="#articles-content" role="tab" aria-controls="articles-content" aria-selected="true">
                <i class="fas fa-box-open me-1"></i> Annonces (<?php echo e($advertisements->count()); ?>)
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="reviews-tab" data-bs-toggle="tab" href="#reviews-content" role="tab" aria-controls="reviews-content" aria-selected="false">
                <i class="fas fa-comments me-1"></i> Avis (<?php echo e($user->avisRecus->count()); ?>)
            </a>
        </li>
    </ul>

    <div class="tab-content">
        
        <div class="tab-pane fade show active" id="articles-content" role="tabpanel" aria-labelledby="articles-tab">

            <?php if(auth()->guard()->check()): ?>
            <?php if(Auth::id() === $user->id): ?>
                
                <div class="d-flex flex-wrap gap-2 mb-4 profile-actions">
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="profileDropdownButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i> Mon Profil
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="profileDropdownButton">
                            <li><a class="dropdown-item" href="<?php echo e(route('users.edit', $user->id)); ?>"><i class="bi bi-pencil-square me-2"></i> Modifier mon profil</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('profile', ['id' => Auth::id()])); ?>"><i class="bi bi-credit-card me-2"></i> Informations bancaires</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('profile.security')); ?>"><i class="bi bi-shield-lock me-2"></i> Sécurité (2FA)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <?php if($user->kycVerification): ?>
                                    <?php if($user->kycVerification->status === 'verified'): ?>
                                        <span class="dropdown-item-text text-success"><i class="bi bi-patch-check-fill me-2"></i> Vérification d'identité</span>
                                    <?php elseif($user->kycVerification->status === 'pending' || $user->kycVerification->status === 'in_review'): ?>
                                        <a class="dropdown-item text-warning" href="<?php echo e(route('kyc.show')); ?>"><i class="bi bi-clock me-2"></i> Vérification en attente</a>
                                    <?php elseif($user->kycVerification->status === 'rejected'): ?>
                                        <a class="dropdown-item text-danger" href="<?php echo e(route('kyc.show')); ?>"><i class="bi bi-exclamation-triangle-fill me-2"></i> Vérification rejetée</a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a class="dropdown-item text-primary" href="<?php echo e(route('kyc.show')); ?>"><i class="bi bi-person-badge-fill me-2"></i> Vérifier mon identité</a>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>

                    <?php if($openDisputesCount > 0): ?>
                        <a href="<?php echo e(route('disputes.index')); ?>" class="btn btn-warning position-relative">
                            <i class="bi bi-gavel me-2"></i> Mes litiges
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo e($openDisputesCount); ?>

                                <span class="visually-hidden">litiges en cours</span>
                            </span>
                        </a>
                    <?php endif; ?>

                    <?php
                        $premium = $user->userPremium;
                        $isPremiumActive = $premium && $premium->is_featured && $premium->featured_until && $premium->featured_until->isFuture();
                    ?>
                    <?php if(!$isPremiumActive): ?>
                        <form action="<?php echo e(route('premium.checkout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="type" value="user">
                            <input type="hidden" name="option" value="featured">
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-star me-1"></i> Activer Premium
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-sm btn-success" disabled>
                            <i class="fas fa-star me-1"></i> Premium actif
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php endif; ?>

            
            <?php if($advertisements->isEmpty()): ?>
                <div class="alert alert-info text-center py-5" role="alert">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <p class="mb-0">Cet utilisateur n'a publié aucune annonce (Articles, Échanges ou Donations).</p>
                </div>
            <?php else: ?>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-3">
                    <?php $__currentLoopData = $advertisements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Détermination dynamique du type d'annonce, de la route et du badge
                            $adClass = get_class($ad);
                            $type = 'Article';
                            $route = 'articles.show'; 
                            $routePrefix = 'articles';
                            $badgeColor = 'primary';
                            $canBeModified = Auth::check() && Auth::id() === $ad->user_id;

                            if (str_contains($adClass, 'Echange')) {
                                $type = 'Échange';
                                $route = 'echanges.show'; 
                                $routePrefix = 'echanges';
                                $badgeColor = 'warning';
                            } elseif (str_contains($adClass, 'Donation')) {
                                $type = 'Don';
                                $route = 'donations.show'; 
                                $routePrefix = 'donations';
                                $badgeColor = 'success';
                            }
                            
                            $photoUrl = ($ad->photos->isNotEmpty() && $ad->photos->first()->url) 
                                ? $ad->photos->first()->url 
                                : ($ad->main_photo ?? asset('images/default-placeholder.png'));
                                
                            $adName = $ad->name ?? $ad->title ?? 'Annonce sans titre'; 
                            $adId = $ad->id;
                        ?>

                        <div class="col">
                            <div class="card article-card position-relative border-0 shadow-sm rounded-3 overflow-hidden h-100">

                                
                                <a href="<?php echo e(route($route, $adId)); ?>" class="d-block position-relative">
                                    <img src="<?php echo e($photoUrl); ?>" alt="<?php echo e($adName); ?>" class="article-img w-100 h-100 object-fit-cover" style="height: 150px;">
                                </a>
                                
                                
                                <span class="badge bg-<?php echo e($badgeColor); ?> position-absolute top-0 start-0 m-2 z-3"><?php echo e($type); ?></span>

                                
                                <?php if($canBeModified): ?>
                                    <div class="position-absolute top-0 end-0 m-2 z-3">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm rounded-circle shadow-sm" 
                                                    id="adOptionsButton_<?php echo e($adId); ?>" 
                                                    data-bs-toggle="dropdown" aria-expanded="false" 
                                                    title="Options de l'annonce">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adOptionsButton_<?php echo e($adId); ?>">
                                                
                                                <li>
                                                    
                                                    <a class="dropdown-item d-flex align-items-center" href="<?php echo e(route($routePrefix . '.edit', $adId)); ?>">
                                                        <i class="bi bi-pencil me-2"></i> Modifier
                                                    </a>
                                                </li>
                                                
                                                <li>
                                                    <button type="button" class="dropdown-item text-danger d-flex align-items-center delete-ad-btn" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#deleteArticleModal" 
                                                            data-ad-id="<?php echo e($adId); ?>" 
                                                            data-ad-type="<?php echo e($type); ?>"
                                                            data-ad-route-prefix="<?php echo e($routePrefix); ?>"
                                                            data-ad-name="<?php echo e($adName); ?>">
                                                        <i class="bi bi-trash me-2"></i> Supprimer
                                                    </button>
                                                </li>
                                                
                                                <?php if($type === 'Article'): ?>
                                                    <?php $article = $ad; ?> 
                                                    <li><hr class="dropdown-divider"></li>
                                                    <?php if(!$article->is_urgent || ($article->urgent_until && $article->urgent_until->isPast())): ?>
                                                        <li>
                                                            <form action="<?php echo e(route('premium.checkout')); ?>" method="POST" class="d-inline">
                                                                <?php echo csrf_field(); ?>
                                                                <input type="hidden" name="type" value="article">
                                                                <input type="hidden" name="option" value="urgent">
                                                                <input type="hidden" name="article_id" value="<?php echo e($adId); ?>">
                                                                <button type="submit" class="dropdown-item text-warning d-flex align-items-center">
                                                                    <i class="fas fa-exclamation-triangle me-2"></i> Rendre urgent
                                                                </button>
                                                            </form>
                                                        </li>
                                                    <?php else: ?>
                                                        <li><span class="dropdown-item-text text-success d-flex align-items-center"><i class="fas fa-exclamation-triangle me-2"></i> Urgent actif</span></li>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                
                                <div class="card-body bg-white py-2 px-3">
                                    <h6 class="card-title text-truncate mb-1"><?php echo e($adName); ?></h6>
                                    <small class="text-muted d-block mb-1">
                                        <?php if($type === 'Article'): ?>
                                            <span class="fw-bold text-primary"><?php echo e(number_format($ad->price, 2)); ?> €</span>
                                        <?php else: ?>
                                            <span class="fw-bold text-success"><?php echo e($type === 'Don' ? 'Gratuit' : 'Troc / Échange'); ?></span>
                                        <?php endif; ?>
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="bi bi-geo-alt"></i>
                                        <?php if(isset($ad->city) && $ad->city): ?>
                                            <?php echo e($ad->city->name); ?>

                                            <?php if(isset($ad->distance)): ?>
                                                (<?php echo e(number_format($ad->distance, 1)); ?> km)
                                            <?php endif; ?>
                                        <?php else: ?>
                                            Ville inconnue
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="tab-pane fade" id="reviews-content" role="tabpanel" aria-labelledby="reviews-tab">
            <?php if($user->avisRecus->isEmpty()): ?>
                <div class="alert alert-info text-center py-5" role="alert">
                    <i class="fas fa-info-circle fa-2x mb-3"></i>
                    <p class="mb-0">Cet utilisateur n'a pas encore reçu d'avis.</p>
                </div>
            <?php else: ?>
                
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <h3 class="card-title text-primary mb-3">Moyenne des avis</h3>
                        <div class="display-4 fw-bold text-primary mb-2">
                            <?php echo e(number_format($user->moyenneAvis(), 1)); ?>/5
                        </div>
                        <div class="star-rating mb-3" title="<?php echo e(number_format($user->moyenneAvis(), 1)); ?> sur 5">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= floor($user->moyenneAvis())): ?>
                                    <i class="fas fa-star"></i>
                                <?php elseif($i - 0.5 <= $user->moyenneAvis()): ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <p class="text-muted mb-0">
                            Basé sur <?php echo e($user->avisRecus->count()); ?> avis
                        </p>
                    </div>
                </div>

                <?php if($user->avisRecus->count() > 1): ?>
                    <div class="text-center mb-4">
                        <a href="<?php echo e(route('profile.avis.all', $user->id)); ?>" class="btn btn-outline-primary w-100 py-2">
                            <i class="fas fa-list me-2"></i> Voir tous les avis (<?php echo e($user->avisRecus->count()); ?>)
                        </a>
                    </div>
                <?php endif; ?>
                
                <h4 class="mb-3">Derniers avis reçus</h4>
                <div class="row row-cols-1 g-3">
                <?php $__currentLoopData = $user->avisRecus->sortByDesc('created_at')->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <div class="col">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="star-rating me-2 small">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $review->note): ?>
                                                <i class="fas fa-star"></i>
                                            <?php else: ?>
                                                <i class="far fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                    <strong><?php echo e($review->note); ?>/5</strong>
                                </div>
                                <?php if($review->comment): ?>
                                    <p class="mb-2 text-muted fst-italic">"<?php echo e($review->comment); ?>"</p>
                                <?php endif; ?>
                                <p class="text-muted mb-0 mt-2">
                                    <small>
                                        Par
                                        <?php if($review->author): ?>
                                            <a href="<?php echo e(route('users.show', $review->author->id)); ?>" class="text-decoration-none text-info">
                                                <?php echo e($review->author->name); ?>

                                            </a>
                                        <?php else: ?>
                                            <span>Utilisateur inconnu</span>
                                        <?php endif; ?>
                                        le <?php echo e($review->created_at->isoFormat('LL')); ?>

                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmation de Suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="lead mb-3">Êtes-vous sûr de vouloir **SUPPRIMER DÉFINITIVEMENT** l'annonce de type <strong id="adTypePlaceholder" class="text-danger"></strong> :</p>
                <h4 class="text-danger fw-bold" id="articleNamePlaceholder"></h4>
                <p class="text-muted mt-3"><i class="bi bi-info-circle-fill me-1"></i> Cette action est irréversible et supprimera également les données associées à cette annonce.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="confirmDeleteForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var deleteArticleModal = document.getElementById('deleteArticleModal');
        if (deleteArticleModal) {
            deleteArticleModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var articleId = button.getAttribute('data-article-id');
                var articleName = button.getAttribute('data-article-name');
                var articleNamePlaceholder = deleteArticleModal.querySelector('#articleNamePlaceholder');
                if (articleNamePlaceholder) {
                    articleNamePlaceholder.textContent = articleName;
                }
                var confirmDeleteForm = deleteArticleModal.querySelector('#confirmDeleteForm');
                if (confirmDeleteForm) {
                    confirmDeleteForm.action = `/articles/${articleId}`;
                }
            });
        }
    });
    document.addEventListener('DOMContentLoaded', function() {
        var deleteAdModal = document.getElementById('deleteArticleModal');
        var articleNamePlaceholder = document.getElementById('articleNamePlaceholder');
        var adTypePlaceholder = document.getElementById('adTypePlaceholder');
        var confirmDeleteForm = document.getElementById('confirmDeleteForm');

        deleteAdModal.addEventListener('show.bs.modal', function (event) {
            // Bouton qui a déclenché le modal
            var button = event.relatedTarget;
            
            // Récupérer les données passées via data-*
            var adId = button.getAttribute('data-ad-id');
            var adName = button.getAttribute('data-ad-name');
            var adType = button.getAttribute('data-ad-type');
            var adRoutePrefix = button.getAttribute('data-ad-route-prefix'); // ex: articles, echanges, donations

            // Mettre à jour les placeholders dans la modale
            articleNamePlaceholder.textContent = adName;
            adTypePlaceholder.textContent = adType;

            // Mettre à jour l'action du formulaire de suppression
            // On construit l'URL pour pointer vers la route de suppression correcte (ex: /articles/123)
            // L'utilisation de `url('/')` est sécurisée.
            confirmDeleteForm.action = '<?php echo e(url('/')); ?>/' + adRoutePrefix + '/' + adId;
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/users/select.blade.php ENDPATH**/ ?>