 

<?php $__env->startSection('content'); ?>
<div class="container my-4">
    <h1 class="mb-4">Mes alertes de recherche activées</h1>

    <?php if($searchAlerts->isEmpty()): ?>
        <div class="alert alert-info" role="alert">
            Vous n'avez aucune alerte de recherche active pour le moment.
            <a href="<?php echo e(route('articles.index')); ?>" class="alert-link">Commencez une recherche</a> ou <button type="button" class="btn btn-link p-0 align-baseline" data-bs-toggle="modal" data-bs-target="#createSearchAlertModal">créez une nouvelle alerte</button>!
        </div>
    <?php else: ?>
        <div class="list-group">
            <?php $__currentLoopData = $searchAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Recherche :</strong> "<?php echo e($alert->search_query); ?>"
                        <br>
                        <small class="text-muted">Créée le <?php echo e($alert->created_at->format('d/m/Y H:i')); ?></small>
                        <?php if($alert->notified): ?>
                            <br><small class="text-success"><i class="fas fa-check-circle"></i> Notifié pour un article le <?php echo e($alert->notified_at->format('d/m/Y H:i')); ?></small>
                        <?php endif; ?>
                    </div>
                    <div>
                        
                        <button type="button" class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#confirmDeleteModal"
                                data-alert-id="<?php echo e($alert->id); ?>"
                                data-alert-query="<?php echo e($alert->search_query); ?>"> 
                            <i class="fas fa-trash-alt"></i> Désactiver
                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-4">
            <?php echo e($searchAlerts->links()); ?>

        </div>
    <?php endif; ?>

</div>
<?php echo $__env->make('articles/partials/create_search_alert_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var confirmDeleteModal = document.getElementById('confirmDeleteModal');
        confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
            // Bouton qui a déclenché le modal
            var button = event.relatedTarget;
            // Extraire les infos de l'alerte des attributs data-*
            var alertId = button.getAttribute('data-alert-id');
            var alertQuery = button.getAttribute('data-alert-query');

            // Mettre à jour l'action du formulaire du modal
            var form = confirmDeleteModal.querySelector('#deleteSearchAlertForm');
            form.action = '/search/alerts/' + alertId; // Assurez-vous que l'URL correspond à votre route DELETE

            // Mettre à jour le texte du modal
            var modalBody = confirmDeleteModal.querySelector('.modal-body p');
            modalBody.innerHTML = 'Êtes-vous sûr de vouloir désactiver l\'alerte pour la recherche : "<strong>' + alertQuery + '</strong>" ?';
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/search_alerts/index.blade.php ENDPATH**/ ?>