

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4>Paiement confirmé</h4>
        </div>
        <div class="card-body">
            <?php if(isset($transaction) && $transaction): ?>
                <div class="alert alert-success">
                    <h5><i class="bi bi-check-circle"></i> Paiement réussi !</h5>
                    <p>Article : <strong><?php echo e($transaction->article->name ?? 'Non spécifié'); ?></strong></p>
                    <p>Montant total payé : <?php echo e(number_format($transaction->amount / 100, 2, ',', ' ')); ?> €</p>
<?php if($transaction->shipping_method == 'standard'): ?>
    <p>Montant payé pour la livraison : 5 €</p>
<?php else: ?>
    <p>Frais de livraison : 10 €</p>
<?php endif; ?>
                    <p>Adresse de livraison : 
                        <?php echo e($transaction->shipping_address); ?>, 
                        <?php echo e($transaction->shipping_postal_code); ?> 
                        <?php echo e($transaction->shipping_city); ?>, 
                        <?php echo e($transaction->shipping_country); ?>

                    </p>
                </div>

                <div class="alert alert-info">
                    <h5>Code de validation</h5>
                    <div class="display-4 text-center my-4">
                        <?php echo e($transaction->validation_code ?? 'N/A'); ?>

                    </div>
                    <p class="text-muted">Donnez ce code au vendeur pour valider la transaction.</p>
                </div>

                <div class="d-flex">
                 <?php if(isset($conversation)): ?>
    <a href="<?php echo e(route('messages.show_conversation', ['conversation' => $conversation->id])); ?>" 
       class="btn btn-info me-2">
        <i class="bi bi-chat-dots me-2"></i> Voir la conversation
    </a>
<?php endif; ?>
                    
                    <a href="<?php echo e(route('articles.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-grid me-2"></i> Retour aux articles
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-danger">
                    <h5><i class="bi bi-exclamation-triangle"></i> Erreur de confirmation</h5>
                    <p>Les détails de la transaction ne sont pas disponibles.</p>
                    <a href="<?php echo e(route('articles.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-grid me-2"></i> Retour aux articles
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/payment/confirm.blade.php ENDPATH**/ ?>