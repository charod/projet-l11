<div class="modal fade" id="requestReservationModal" tabindex="-1" aria-labelledby="requestReservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-2xl rounded-4">
            <div class="modal-header text-white text-center py-5 position-relative" 
                style="background: linear-gradient(135deg, #28a745, #20c997);">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Fermer"></button>
                <i class="bi bi-gift-fill fs-1 mb-3"></i>
                <h4 class="fw-bold mb-0" id="requestReservationModalLabel">Réserver ce don</h4>
            </div>
            
            <form id="reserveForm" action="<?php echo e(route('donations.request_reservation', $item->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body text-center py-5 bg-light">
                    <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                        class="img-fluid rounded-4 shadow-lg mb-4"
                        style="width: 180px; height: 180px; object-fit: cover; border: 8px solid white;" alt="Photo du don">
                    <h5 class="fw-bold text-dark"><?php echo e($item->name); ?></h5>
                    <p class="lead text-muted mb-4">Offert par <strong class="text-success"><?php echo e($item->user->name); ?></strong></p>
                    <div class="alert alert-success d-inline-block px-5 py-3 rounded-pill shadow-sm">
                        Gratuit • Retrait en main propre
                    </div>
                    <p class="mt-3 text-muted small">
                        En cliquant sur "Oui, je réserve", vous envoyez une demande au propriétaire. Il a 24h pour accepter.
                    </p>
                </div>
                <div class="modal-footer bg-white pt-4 pb-5 border-0">
                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-lg py-4 rounded-pill">
                        Oui, je réserve ce don !
                    </button>
                    <button type="button" class="btn btn-link text-muted w-100" data-bs-dismiss="modal">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div><?php /**PATH C:\xampp\projet-l11\resources\views/modals/request_reservation_modal.blade.php ENDPATH**/ ?>