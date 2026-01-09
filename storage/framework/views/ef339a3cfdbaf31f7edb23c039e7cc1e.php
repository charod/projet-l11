

<?php $__env->startSection('title', 'Mes transactions réalisées'); ?>
<?php $__env->startSection('page-title', 'Mes transactions réalisées'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-3 px-md-4 py-5">
    <h1 class="display-6 fw-bold mb-5 text-center text-primary d-flex align-items-center justify-content-center gap-3">
        <i class="bi bi-clock-history"></i> Mes transactions réalisées
    </h1>

    
    <ul class="nav nav-tabs justify-content-center mb-4 border-bottom-0" role="tablist">
        <li class="nav-item">
            <a class="nav-link <?php echo e($tab === 'all' ? 'active fw-bold border-bottom border-primary border-3' : 'text-muted'); ?>" 
               href="<?php echo e(route('history.index', ['tab' => 'all', 'subfilter' => $subfilter])); ?>">
                <i class="bi bi-grid-fill me-2"></i>Tout
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo e($tab === 'dons' ? 'active fw-bold border-bottom border-primary border-3' : 'text-muted'); ?>" 
               href="<?php echo e(route('history.index', ['tab' => 'dons', 'subfilter' => $subfilter])); ?>">
                <i class="bi bi-gift-fill me-2"></i>Dons
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo e($tab === 'echanges' ? 'active fw-bold border-bottom border-primary border-3' : 'text-muted'); ?>" 
               href="<?php echo e(route('history.index', ['tab' => 'echanges', 'subfilter' => $subfilter])); ?>">
                <i class="bi bi-arrow-left-right me-2"></i>Échanges
            </a>
        </li>
    </ul>

    
    <div class="text-center mb-5">
        <div class="btn-group shadow-sm bg-white p-1 rounded-pill" role="group">
            <a href="<?php echo e(route('history.index', ['tab' => $tab, 'subfilter' => 'all'])); ?>" 
               class="btn rounded-pill px-4 <?php echo e($subfilter === 'all' ? 'btn-primary' : 'btn-light text-muted'); ?>">Tout</a>
            <a href="<?php echo e(route('history.index', ['tab' => $tab, 'subfilter' => 'given'])); ?>" 
               class="btn rounded-pill px-4 <?php echo e($subfilter === 'given' ? 'btn-success' : 'btn-light text-muted'); ?>">Donné / Envoyé</a>
            <a href="<?php echo e(route('history.index', ['tab' => $tab, 'subfilter' => 'received'])); ?>" 
               class="btn rounded-pill px-4 <?php echo e($subfilter === 'received' ? 'btn-info' : 'btn-light text-muted'); ?>">Reçu</a>
        </div>
    </div>

    <?php if($history->isEmpty()): ?>
        <div class="text-center py-5">
            <div class="bg-light rounded-4 p-5 shadow-sm mx-auto" style="max-width: 500px;">
                <i class="bi bi-inbox display-1 text-muted opacity-50 mb-4"></i>
                <h4 class="text-muted fw-medium mb-3">Aucun historique trouvé</h4>
                <p class="text-muted mb-4">Dès qu'une transaction sera finalisée, elle apparaîtra ici.</p>
                <a href="<?php echo e(route('donations.index')); ?>" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
                    <i class="bi bi-search me-2"></i> Parcourir les annonces
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-3">
            <?php $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift transition-all">
                        
                        <div class="position-relative" style="height: 140px;">
                            <?php if($item->photos && $item->photos->isNotEmpty()): ?>
                                <img src="<?php echo e($item->photos->first()->url); ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo e($item->name); ?>">
                            <?php else: ?>
                                <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                    <i class="bi <?php echo e($item->type == 'don' ? 'bi-gift' : 'bi-arrow-left-right'); ?> fs-2 opacity-25"></i>
                                </div>
                            <?php endif; ?>
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge <?php echo e($item->type == 'don' ? 'bg-success' : 'bg-primary'); ?> rounded-pill shadow-sm small">
                                    <?php echo e($item->type == 'don' ? 'DON' : 'ÉCHANGE'); ?>

                                </span>
                            </div>
                        </div>

                        <div class="card-body p-3 d-flex flex-column">
                            
                            <h6 class="fw-bold mb-2 text-dark text-truncate" title="<?php echo e($item->name); ?>">
                                <?php echo e($item->name); ?>

                            </h6>

                    <?php if($item->type === 'echange'): ?>
    <?php
        $offre = $item->acceptedOffre;
        $isCreator = $item->user_id == Auth::id();
        $receivedName = $item->article_recu_name ?? 'Article reçu';
        $partnerName = $item->partner_name ?? 'Anonyme';
        $givenName = $isCreator ? "Cet article" : ($offre->echangePropose?->name ?? $offre->description_propose_hors_bdd ?? 'Mon article');
    ?>

<div class="received-item-box bg-light rounded-3 p-2 mb-2 border-start border-primary border-3">
        <div class="mb-1">
            <small class="text-muted d-block" style="font-size: 0.6rem;">VOUS AVEZ REÇU :</small>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-arrow-down-left text-success small"></i>
                <span class="fw-medium small text-truncate" title="<?php echo e($receivedName); ?>"><?php echo e($receivedName); ?></span>
            </div>
        </div>


        <?php if($isCreator && $offre): ?>
            <?php if($item->is_hors_bdd && !empty($offre->photos_propose_hors_bdd)): ?>
                <div class="mt-2">
                    <img src="<?php echo e(Storage::url($offre->photos_propose_hors_bdd[0])); ?>" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                </div>
            <?php elseif(!$item->is_hors_bdd && $offre->echangePropose?->photos?->isNotEmpty()): ?>
                <div class="mt-2">
                    <img src="<?php echo e($offre->echangePropose->photos->first()->url); ?>" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                </div>
            <?php endif; ?>
        <?php endif; ?>

    
    <div class="mt-3 pt-2 border-top">
        <small class="text-muted d-block" style="font-size: 0.6rem;">CONTRE (VOUS AVEZ DONNÉ) :</small>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-arrow-up-right text-danger small"></i>
            <span class="fw-medium small text-truncate"><?php echo e($givenName); ?></span>
        </div>

        
        <?php if(!$isCreator && $offre->photos_propose_hors_bdd && count($offre->photos_propose_hors_bdd) > 0): ?>
            <div class="mt-2">
                <img src="<?php echo e(Storage::url($offre->photos_propose_hors_bdd[0])); ?>"
                     class="rounded shadow-sm"
                     style="width: 60px; height: 60px; object-fit: cover;">
            </div>
        <?php endif; ?>
    </div>
</div>
                                <small class="text-muted mb-2 d-block">Avec <strong><?php echo e($partnerName ?? 'Anonyme'); ?></strong></small>

                            <?php else: ?> 
                                <?php
                                    $isDonor = $item->user_id == Auth::id();
                                    $partner = $isDonor ? $item->acceptedReservationRequest?->user?->name : $item->user?->name;
                                ?>
                                <p class="text-muted mb-2 flex-grow-1" style="font-size: 0.75rem;">
                                    <?php echo e($isDonor ? 'Donné à' : 'Reçu de'); ?> <strong><?php echo e($partner ?? 'Anonyme'); ?></strong>
                                </p>
                            <?php endif; ?>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                    <span class="text-truncate"><i class="bi bi-geo-alt me-1"></i><?php echo e($item->city?->name); ?></span>
                                    <span class="text-nowrap ms-1"><?php echo e(\Carbon\Carbon::parse($item->completed_at ?? $item->created_at)->format('d/m/y')); ?></span>
                                </div>
                                <a href="<?php echo e($item->type == 'don' ? route('donations.show', $item->id) : route('donations.show', $item->id)); ?>" 
                                   class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-bold">Détails</a>
                            </div>
                        </div>

                        <div class="card-footer bg-light border-0 text-center py-1">
                            <small class="text-success fw-bold" style="font-size: 0.65rem;">
                                <i class="bi bi-check-circle-fill"></i> FINALISÉ
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="d-flex justify-content-center mt-5">
            <?php echo e($history->links('vendor.pagination.bootstrap-5')); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }
    .nav-tabs .nav-link {
        border-radius: 0.5rem 0.5rem 0 0;
        font-weight: 600;
        transition: all 0.2s;
    }
    .nav-tabs .nav-link.active {
        background-color: #fff;
        border-bottom: 3px solid #0d6efd !important;
        color: #0d6efd !important;
    }
    .card { transition: all 0.3s ease; }
    .received-item-box {
        border-left: 4px solid #0d6efd;
    }
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/history/index.blade.php ENDPATH**/ ?>