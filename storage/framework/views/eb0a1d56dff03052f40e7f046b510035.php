

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    
    
    <div class="d-flex align-items-center mb-4">
        <?php if(auth()->guard()->check()): ?>
          <a href="<?php echo e(route('users.select', ['id' => auth()->user()->id])); ?>" class="d-flex align-items-center text-decoration-none text-gray-900">
            <div class="me-3">
                <img class="img-profile rounded-circle border" 
                     src="<?php echo e(auth()->user()->avatar ? asset('storage/avatars/'.auth()->user()->avatar) : asset('img/undraw_profile.svg')); ?>" 
                     alt="Photo de profil" 
                     style="width: 80px; height: 80px; object-fit: cover;">
            </div>
        </a>
            <div>
                <h1 class="h4 text-gray-900 mb-0">
                    Bonjour, <span class="text-primary"><?php echo e(auth()->user()->name); ?></span>
                    
                    <?php if(auth()->user()->is_kyc_verified): ?>
                        <span class="badge bg-success" title="Compte vérifié">
                            <i class="bi bi-patch-check-fill"></i> Vérifié
                        </span>
                    <?php endif; ?>
                </h1>
                
                <?php
                    $premium = $user->userPremium;
                    $isPremiumActive = $premium && $premium->is_featured && $premium->featured_until && $premium->featured_until->isFuture();
                ?>

                <?php if(!$isPremiumActive): ?>
                    <form action="<?php echo e(route('premium.checkout')); ?>" method="POST" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="type" value="user">
                        <input type="hidden" name="option" value="featured">
                        <button type="submit" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-star me-1"></i> Activer Premium (30 jours)
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-sm btn-success mt-2" disabled>
                        <i class="fas fa-star me-1"></i> Premium actif jusqu'au <?php echo e($premium->featured_until->format('d/m/Y')); ?>

                    </button>
                <?php endif; ?>
                
                
                <div class="mt-2">
                    <?php $__currentLoopData = auth()->user()->badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Associer un style et une icône à chaque type de badge
                            $badgeClasses = '';
                            $badgeIcon = '';
                            switch ($badge->slug) {
                                case 'nouveau-membre':
                                    $badgeClasses = 'bg-info text-dark';
                                    $badgeIcon = 'bi bi-person-fill';
                                    break;
                                case 'ancien':
                                    $badgeClasses = 'bg-primary';
                                    $badgeIcon = 'bi bi-clock-fill';
                                    break;
                                case 'vendeur-chevronne':
                                    $badgeClasses = 'bg-warning text-dark';
                                    $badgeIcon = 'bi bi-award-fill';
                                    break;
                                case 'bonne-reputation':
                                    $badgeClasses = 'bg-success';
                                    $badgeIcon = 'bi bi-star-fill';
                                    break;
                                default:
                                    $badgeClasses = 'bg-secondary';
                                    $badgeIcon = 'bi bi-dot';
                                    break;
                            }
                        ?>
                        <span class="badge <?php echo e($badgeClasses); ?>" title="<?php echo e($badge->description); ?>">
                            <i class="<?php echo e($badgeIcon); ?>"></i> <?php echo e($badge->name); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <p class="text-muted small mb-0 mt-1">
                    <i class="bi bi-clock me-1"></i> Membre depuis le <?php echo e(auth()->user()->created_at->isoFormat('LL')); ?>

                </p>
            </div>
        <?php endif; ?>
    </div>
    <hr class="mb-4">
</div>
    
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 card-title"><i class="bi bi-cash-coin me-2"></i> Mon Portefeuille</h2>
            <div class="d-flex justify-content-between align-items-center mt-3">
           <span class="fs-4 fw-bold text-success"><?php echo e(number_format(auth()->user()->wallet->balance ?? 0 / 100, 2)); ?> €</span>
                <a href="<?php echo e(route('wallet.index')); ?>" class="btn btn-outline-primary btn-sm">
                    Gérer mon solde
                </a>
            </div>
            <small class="text-muted">Solde disponible</small>
        </div>
    </div>

    
    <h2 class="h5 mb-3">Tableau de bord</h2>
    <div class="list-group shadow-sm mb-4">
        <a href="<?php echo e(route('users.articles', $user->id)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-box-seam me-3 text-primary"></i> Mes annonces
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('user.sold.items')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-tags-fill me-3 text-success"></i> Mes ventes
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('user.purchases')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-bag-check-fill me-3 text-info"></i> Mes achats
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('messages.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-chat-dots me-3 text-warning"></i> Mes messages
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('disputes.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
       <i class="bi bi-balance-fill me-3 text-danger"></i> Litiges
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
         <a href="<?php echo e(route('search.alerts.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
    <div>
        
        <i class="bi bi-bell-fill me-3 text-info"></i> Mes alertes activées
    </div>
    <i class="bi bi-chevron-right text-muted"></i>
</a>

<a href="<?php echo e(route('history.index')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
    <div>
        <i class="bi bi-arrow-left-right me-3 text-secondary"></i> Historique dons & échanges
    </div>
    <div class="d-flex align-items-center">
        <span class="badge bg-light text-dark border rounded-pill me-2 small fw-normal">Réalisés</span>
        <i class="bi bi-chevron-right text-muted"></i>
    </div>
</a>
    </div>
 
    <h2 class="h5 mb-3">
        <i class="bi bi-person-circle me-2"></i> Mon Profil &amp; Paramètres
    </h2>
    <div class="list-group shadow-sm mb-4">
        <a href="<?php echo e(route('users.edit', Auth::user()->id)); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-pencil-square me-3"></i> Modifier mon profil
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('profile', ['id' => Auth::id()])); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-credit-card me-3"></i> Informations bancaires
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('profile.security')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-shield-lock me-3"></i> Sécurité (2FA)
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('kyc.show')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-person-badge-fill me-3"></i> Vérifier mon identité (KYC)
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        
        <?php if(auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-gear-fill me-3"></i> Administration
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>
        <?php endif; ?>
    </div>

    
    <h2 class="h5 mb-3">
        <i class="bi bi-info-circle me-2"></i> Informations et Support
    </h2>
    <div class="list-group shadow-sm mb-4">
        
        <a href="<?php echo e(route('help.center')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-question-circle me-3"></i> Centre d'aide
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('cgv')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-file-earmark-text me-3"></i> Conditions Générales de Vente (CGV)
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
          <a href="<?php echo e(route('cgtd')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-file-earmark-text me-3"></i> Conditions Générales des Echanges et Dons (CGV)
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        
        <a href="<?php echo e(route('cdc')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-chat-heart me-3"></i> Charte de bonne conduite
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
        <a href="<?php echo e(route('pvp')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-shield-check me-3"></i> Politique de vie privée
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
<a href="<?php echo e(route('faq')); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-question-lg me-3"></i>  FAQ
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
    </div>

</div>


<div class="d-grid mb-4">
    <a id="logout-button" class="btn btn-outline-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
        <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
    </a>
</div>


<form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
</form>


<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Confirmation de déconnexion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir vous déconnecter ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmLogoutBtn">Déconnexion</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    /* Styles personnalisés pour améliorer le design */
    body {
        background-color: #f8f9fc;
    }

    .container {
        max-width: 800px;
    }

    .card {
        border: none;
        border-radius: 1rem;
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .list-group-item {
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
        transition: background-color 0.2s, transform 0.2s;
    }

    .list-group-item:hover {
        background-color: #e9ecef;
        transform: translateX(5px);
    }

    .list-group-item i {
        font-size: 1.25rem;
        min-width: 25px;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        vertical-align: middle;
        margin-left: 0.25rem;
    }

    .img-profile {
        border: 3px solid #6c757d;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    
    document.addEventListener('DOMContentLoaded', function () {
        // Log pour confirmer que le script principal est atteint
        console.log('Script de déconnexion : Le DOM est chargé.');

        const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
        const logoutForm = document.getElementById('logout-form');

        // Log pour confirmer si les éléments ont été trouvés
        console.log('Bouton de confirmation trouvé :', !!confirmLogoutBtn);
        console.log('Formulaire masqué trouvé :', !!logoutForm);

        if (confirmLogoutBtn && logoutForm) {
            confirmLogoutBtn.addEventListener('click', function (e) {
                e.preventDefault(); 
                
                // Log pour confirmer que le clic est enregistré
                console.log('CLIC ENREGISTRÉ : Soumission du formulaire.'); 
                
                logoutForm.submit();
            });
        } else {
            // Log en cas d'échec de la sélection
            console.error('Élément(s) de déconnexion manquant(s). Vérifiez les IDs.');
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/users/show.blade.php ENDPATH**/ ?>