
<div class="modal fade" id="createSearchAlertModal" tabindex="-1" aria-labelledby="createSearchAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSearchAlertModalLabel">Créer une alerte de recherche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('search.subscribe')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php if(auth()->guard()->check()): ?>
                        <p>Entrez le mot-clé ou la phrase pour laquelle vous souhaitez recevoir une notification lorsqu'un nouvel article correspondant sera disponible.</p>
                        <div class="mb-3">
                            <label for="searchQueryInput" class="form-label">Votre recherche :</label>
                            <input type="text" class="form-control" id="searchQueryInput" name="search_query" placeholder="Ex: iPhone 13, Guitare Fender, etc." required minlength="3" maxlength="255">
                            <div class="form-text">Soyez aussi précis que possible pour de meilleurs résultats.</div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-1"></i> Vous devez être <a href="<?php echo e(route('login')); ?>">connecté</a> pour créer des alertes de recherche.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <?php if(auth()->guard()->check()): ?>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-bell me-1"></i> M'alerter
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmer la désactivation de l'alerte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <p></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteSearchAlertForm" action="" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Désactiver</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\projet-l11\resources\views/articles/partials/create_search_alert_modal.blade.php ENDPATH**/ ?>