<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow-lg">
            <form action="<?php echo e(route('messages.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="recipient_id" value="<?php echo e($article->user_id); ?>">
                <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">
                
                <div class="modal-header bg-primary text-white rounded-top-3">
                    <h5 class="modal-title"><i class="bi bi-chat-dots me-2"></i> Envoyer un message à <?php echo e($article->user->name); ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
               <div class="modal-body p-4">
    <div class="mb-3">
        <label class="form-label fw-bold mb-2">Suggestions rapides</label>
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill quick-msg" 
                data-msg="Bonjour, cet article est-il toujours disponible ?">
                📦 Disponibilité ?
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill quick-msg" 
                data-msg="Bonjour, quel est votre dernier prix pour cet article ?">
                💰 Dernier prix ?
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill quick-msg" 
                data-msg="Bonjour, est-il possible d'avoir des photos supplémentaires ?">
                📸 Plus de photos ?
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill quick-msg" 
                data-msg="Bonjour, pouvez-vous me donner plus de détails sur l'état de l'article ?">
                🛠️ Détails sur l'état ?
            </button>
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill quick-msg" 
                data-msg="Bonjour, le prix de l'article est-il négociable ?">
                🤝 Negociable ?
            </button>

        </div>

        <label for="messageContent" class="form-label fw-bold">Votre message</label>
        <textarea class="form-control" id="messageContent" name="content" rows="6" required
                  placeholder="Écrivez votre message ici..."></textarea>
    </div>
</div>
                <div class="modal-footer justify-content-between p-3">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="bi bi-send me-2"></i> Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quickButtons = document.querySelectorAll('.quick-msg');
    const textarea = document.getElementById('messageContent');

    quickButtons.forEach(button => {
        button.addEventListener('click', function() {
            // On récupère le message du bouton
            const msg = this.getAttribute('data-msg');
            
            // On l'injecte dans le textarea
            textarea.value = msg;
            
            // On met le focus sur le textarea pour l'utilisateur
            textarea.focus();
        });
    });
});
</script><?php /**PATH C:\xampp\projet-l11\resources\views/articles/partials/message_modal_new.blade.php ENDPATH**/ ?>