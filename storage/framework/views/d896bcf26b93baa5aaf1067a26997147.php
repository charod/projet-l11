

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Confirmer la disponibilité de l'article</h4>
        </div>
        <div class="card-body">
            <p>Confirmez que l'article <strong><?php echo e($article->name); ?></strong> est disponible et prêt à être expédié.</p>

            <form id="confirmAvailabilityForm" method="POST" action="<?php echo e(route('articles.confirm_availability.post', ['article' => $article->id])); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i> Confirmer disponibilité
                </button>
                <a href="<?php echo e(route('articles.index')); ?>" class="btn btn-secondary ms-2">Annuler</a>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script>
document.getElementById('confirmAvailabilityForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const button = this.querySelector('button[type="submit"]');
    button.disabled = true;
    button.innerHTML = '<i class="bi bi-hourglass me-2"></i> Traitement...';

    fetch(this.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.label_url 
                ? data.label_url 
                : `/shippings/${data.shipping_id}/label`;
        } else {
            alert(data.message);
            button.disabled = false;
            button.innerHTML = '<i class="bi bi-check-circle me-2"></i> Confirmer disponibilité';
        }
    })
    .catch(error => {
        console.error(error);
        alert('Erreur réseau');
        button.disabled = false;
        button.innerHTML = '<i class="bi bi-check-circle me-2"></i> Confirmer disponibilité';
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/articles/confirm_availability.blade.php ENDPATH**/ ?>