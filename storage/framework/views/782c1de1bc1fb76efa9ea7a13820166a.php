

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1 class="mb-4 text-primary fw-bold"><i class="bi bi-gavel me-2"></i> Mes litiges</h1>
    <p class="lead text-muted">Voici la liste de tous les litiges dans lesquels vous êtes impliqué(e), en tant qu'acheteur ou vendeur.</p>

    <?php if($disputes->isEmpty()): ?>
        <div class="alert alert-info text-center py-5 rounded-3 shadow-sm">
            <h4 class="alert-heading"><i class="fas fa-info-circle me-2"></i> Tout est calme !</h4>
            <p>Vous n'avez aucun litige en cours ou résolu. Si vous rencontrez un problème avec une commande, vous pouvez ouvrir un litige depuis la page des détails de la commande.</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 g-4">
            <?php $__currentLoopData = $disputes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dispute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-dark">
                                    <i class="bi bi-file-earmark-text me-2"></i> Litige #<?php echo e($dispute->id); ?>

                                </h5>
                                
                                
                                <?php if($dispute->status === 'open'): ?>
                                    <span class="badge bg-danger fs-6 py-2 px-3 rounded-pill">En cours</span>
                                <?php elseif($dispute->status === 'resolved'): ?>
                                    <span class="badge bg-success fs-6 py-2 px-3 rounded-pill">Résolu</span>
                                <?php endif; ?>
                            </div>

                            
                            <p class="card-text mb-1">
                                <strong class="text-muted">Commande :</strong> 
                                <?php if($dispute->order && $dispute->order->article): ?>
                                    <a href="<?php echo e(route('user.orders.show', $dispute->order->id)); ?>" class="text-decoration-none text-primary">
                                        <?php echo e($dispute->order->article->name); ?>

                                    </a>
                                <?php else: ?>
                                    <span class="text-danger">Commande introuvable</span>
                                <?php endif; ?>
                            </p>
                            <p class="card-text mb-1">
                                <strong class="text-muted">Partie adverse :</strong>
                                <?php
                                    $otherUser = ($dispute->user_id === Auth::id()) ? $dispute->seller : $dispute->user;
                                ?>
                                <?php if($otherUser): ?>
                                    <span class="text-dark"><?php echo e($otherUser->name); ?></span>
                                <?php else: ?>
                                    <span class="text-danger">Utilisateur supprimé</span>
                                <?php endif; ?>
                            </p>
                            <p class="card-text mb-3"><strong class="text-muted">Date de création :</strong> <?php echo e($dispute->created_at->isoFormat('LL')); ?></p>

                            <hr>
                            
                            
                            <div class="text-end">
                                <a href="<?php echo e(route('disputes.show', $dispute->id)); ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i> Voir les détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($disputes->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/disputes/index.blade.php ENDPATH**/ ?>