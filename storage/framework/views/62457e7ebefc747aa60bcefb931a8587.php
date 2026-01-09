 

<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="text-center">
        <h1 class="display-1 fw-bold">403</h1>
        <p class="fs-3"> <span class="text-danger">Oups!</span> Erreur serveur.</p>
        <p class="lead">
            Quelque chose s'est mal passé de notre côté. Veuillez réessayer plus tard.
        </p>
        <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">Retourner à l'accueil</a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/errors/403.blade.php ENDPATH**/ ?>