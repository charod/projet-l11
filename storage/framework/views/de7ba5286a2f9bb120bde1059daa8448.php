

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card">
        <div class="card-header">Mon Profil</div>
        <div class="card-body">
           <p>
    Nom d'utilisateur: <?php echo e($user->name); ?> 
    <?php if($user->is_kyc_verified): ?>
        <span class="badge bg-success" title="Compte vérifié">
            <i class="bi bi-patch-check-fill"></i> Vérifié
        </span>
    <?php endif; ?>
</p>
            <p><strong>Email :</strong> <?php echo e($user->email); ?></p>

            <?php if($user->stripe_account_id): ?>
                <p><strong>Compte Stripe connecté :</strong> <?php echo e($user->stripe_account_id); ?></p>
                <a href="<?php echo e(route('stripe.connect')); ?>" class="btn btn-outline-secondary">
                    Mettre à jour mes informations Stripe
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('stripe.connect')); ?>" class="btn btn-primary">
                    Connecter mon compte Stripe
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/users/profile.blade.php ENDPATH**/ ?>