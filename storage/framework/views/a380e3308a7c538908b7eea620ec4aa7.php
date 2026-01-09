
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('avis.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">

                
                <input type="hidden" name="user_id" value="<?php echo e($isSeller ? $order->user_id : $article->user_id); ?>">

                
                <?php if(isset($transactionId) && $transactionId): ?>
                    <input type="hidden" name="transaction_id" value="<?php echo e($transactionId); ?>">
                <?php endif; ?>

                <div class="modal-header">
                    <h5 class="modal-title">
                        Noter votre transaction avec 
                        <strong>
                            <?php echo e($isSeller ? $order->user->name : $article->user->name); ?>

                        </strong>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <p class="mb-4">Comment évaluez-vous votre expérience ?</p>

                    <div class="mb-4">
                        <div id="note-stars" class="d-inline-flex gap-2 fs-3">
                            <?php for($i = 5; $i >= 1; $i--): ?>
                                <i class="bi bi-star-fill text-muted review-star" data-rating="<?php echo e($i); ?>" style="cursor:pointer;"></i>
                            <?php endfor; ?>
                            <input type="hidden" name="note" id="review-note" required>
                        </div>
                    </div>

                    <textarea name="comment" class="form-control" rows="3" placeholder="Votre commentaire (facultatif)"></textarea>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" disabled id="submitReviewBtn">
                        Envoyer l'avis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('#note-stars .review-star');
        const input = document.getElementById('review-note');
        const btn = document.getElementById('submitReviewBtn');

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const rating = this.dataset.rating;
                input.value = rating;
                btn.disabled = false;

                stars.forEach(s => {
                    s.classList.toggle('text-warning', s.dataset.rating <= rating);
                    s.classList.toggle('text-muted', s.dataset.rating > rating);
                });
            });
        });
    });
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/review_modal.blade.php ENDPATH**/ ?>