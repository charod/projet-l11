

<?php $__env->startSection('title', 'Litige #' . $dispute->id); ?>
<?php $__env->startSection('page-title', 'Litige #' . $dispute->id); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="mb-4">
        <a href="javascript:history.back()" class="btn btn-link text-decoration-none p-0 d-inline-flex align-items-center gap-2 transition-all hover-red" style="color: #6c757d;">
            <i class="bi bi-arrow-left-circle-fill fs-4"></i>
            <span class="fw-bold">Retour aux litiges</span>
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            
            
            
            
  
<?php if(in_array($dispute->status, ['waiting_for_return_shipping', 'shipped', 'return_in_transit']) && auth()->id() == $dispute->seller_id): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden border-start border-4" style="border-color: #e74545 !important;">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle p-2" style="background-color: rgba(231, 69, 69, 0.1);">
                    <i class="bi bi-box-seam fs-4" style="color: #e74545;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0" style="color: #e74545;">Gestion du retour</h5>
                    <small class="text-muted text-uppercase small">Suivi : <strong><?php echo e($dispute->tracking_number ?? 'En attente'); ?></strong></small>
                </div>
            </div>
            
            <p class="text-muted">
                Une fois le colis reçu, vérifiez l'état de l'article avant de confirmer.
            </p>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn text-white px-4 py-2 fw-bold shadow-sm" style="background-color: #e74545;" data-bs-toggle="modal" data-bs-target="#confirmReceiptModal">
                    <i class="bi bi-check2-all me-2"></i>Confirmer la réception
                </button>

                <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#reportDisputeModal">
                    <i class="bi bi-exclamation-triangle me-2"></i>Signaler un problème
                </button>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="confirmReceiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="modal-title fw-bold">Confirmer le retour</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted">En confirmant la réception, vous attestez que l'article est conforme et en bon état. <strong>Cela déclenchera le remboursement immédiat de l'acheteur.</strong></p>
                    
                    <form action="<?php echo e(route('disputes.return.received', $dispute)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn text-white fw-bold py-3 rounded-3" style="background-color: #e74545;">
                                Valider et Rembourser
                            </button>
                            <button type="button" class="btn btn-light fw-bold py-2 text-muted" data-bs-dismiss="modal">Vérifier encore</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

            
            <?php if(in_array($dispute->status, ['waiting_for_return_label', 'waiting_for_return_shipping']) && auth()->id() == $dispute->user_id): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden border-start border-4" style="border-color: #e74545 !important;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-box-seam me-2"></i>Procédure de retour</h5>
                        
                        <?php if($dispute->return_shipping_payer == 'seller'): ?>
                            <?php if($dispute->return_label_path): ?>
                                <p class="text-muted">Le vendeur a fourni l'étiquette de retour prépayée :</p>
                                <a href="<?php echo e(asset('storage/' . $dispute->return_label_path)); ?>" class="btn btn-outline-dark rounded-pill px-4 mb-3" target="_blank">
                                    <i class="bi bi-download me-2"></i>Télécharger le bordereau
                                </a>
                            <?php else: ?>
                                <div class="alert bg-light border-0 text-muted">
                                    <span class="spinner-border spinner-border-sm me-2" style="color: #e74545;"></span>
                                    En attente de l'étiquette de retour du vendeur...
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="alert border-0" style="background-color: rgba(231, 69, 69, 0.05); color: #e74545;">
                                <i class="bi bi-info-circle-fill me-2"></i>Les frais de retour sont à <strong>votre charge</strong>.
                            </div>
                        <?php endif; ?>

                        <?php if($dispute->return_shipping_payer == 'buyer' || ($dispute->return_shipping_payer == 'seller' && $dispute->return_label_path)): ?>
                            <form action="<?php echo e(route('disputes.return.confirm_shipping', $dispute)); ?>" method="POST" class="mt-4 p-3 rounded-4 bg-light">
                                <?php echo csrf_field(); ?>
                                <label class="fw-bold small mb-2 text-uppercase text-muted">Numéro de suivi du colis :</label>
                                <div class="input-group">
                                    <input type="text" name="tracking_number" class="form-control border-0 shadow-none" placeholder="Ex: Colissimo, DHL..." required>
                                    <button type="submit" class="btn text-white px-4 fw-bold" style="background-color: #e74545;">Confirmer l'envoi</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            
            
            

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
                
                <div class="card-header bg-white border-bottom p-4">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-3 rounded-4" style="background-color: rgba(231, 69, 69, 0.1);">
                                    <i class="bi bi-gavel fs-3" style="color: #e74545;"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0">Litige #<?php echo e($dispute->id); ?></h3>
                                    <span class="text-muted small">Commande #<?php echo e($dispute->order->id); ?> • <?php echo e($dispute->created_at->format('d/m/Y')); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 text-md-end mt-3 mt-md-0">
                            <div class="badge px-4 py-2 rounded-pill text-uppercase mb-2" style="background-color: #e74545; color: white; font-size: 0.75rem;">
                                <?php echo e(str_replace('_', ' ', $dispute->status)); ?>

                            </div>
                            <?php if($dispute->status === 'open'): ?>
                                <button type="button" class="btn btn-link btn-sm d-block ms-md-auto text-decoration-none fw-bold" style="color: #e74545;" data-bs-toggle="modal" data-bs-target="#reportDisputeModal">
                                    <i class="bi bi-shield-lock me-1"></i> Signaler un problème
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <div class="card-body p-4 p-lg-5">
                    <div class="messages-container pe-2" style="max-height: 500px; overflow-y: auto;">
                        <?php $__empty_1 = true; $__currentLoopData = $dispute->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $isMe = $message->user_id === Auth::id(); ?>
                            <div class="d-flex <?php echo e($isMe ? 'justify-content-end' : 'justify-content-start'); ?> mb-4">
                                <div class="message-wrapper" style="max-width: 80%;">
                                    <div class="message-bubble <?php echo e($isMe ? 'text-white' : 'bg-light border'); ?> p-3 shadow-sm" 
                                         style="<?php echo e($isMe ? 'background-color: #e74545; border-radius: 20px 20px 0px 20px;' : 'border-radius: 20px 20px 20px 0px;'); ?>">
                                        <div class="fw-bold small mb-1 opacity-75"><?php echo e($isMe ? 'Vous' : $message->user->name); ?></div>
                                        <div class="message-content"><?php echo e($message->content); ?></div>
                                    </div>
                                    <div class="small text-muted mt-1 <?php echo e($isMe ? 'text-end' : ''); ?>" style="font-size: 0.7rem;">
                                        <?php echo e($message->created_at->diffForHumans()); ?>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-chat-dots fs-1 opacity-25" style="color: #e74545;"></i>
                                <p class="text-muted mt-3">Aucun échange pour le moment.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <?php if($dispute->status !== 'closed'): ?>
                    <div class="mt-5">
                        <form action="<?php echo e(route('disputes.reply', $dispute->id)); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="p-3 border rounded-4 focus-within-red transition-all">
                                <textarea name="content" class="form-control border-0 shadow-none bg-transparent" rows="3" placeholder="Écrivez votre message..." required style="resize: none;"></textarea>
                                
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                    <label class="btn btn-light btn-sm rounded-pill px-3 mb-0 border">
                                        <i class="bi bi-paperclip"></i>
                                        <input type="file" name="attachments[]" multiple hidden>
                                    </label>
                                    <button type="submit" class="btn text-white rounded-pill px-5 fw-bold shadow-sm" style="background-color: #e74545;">
                                        Envoyer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="reportDisputeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold" style="color: #e74545;">Demander l'arbitrage</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('disputes.report', $dispute->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">MOTIF DU SIGNALEMENT</label>
                        <select class="form-select border-2 shadow-none" name="reason" required>
                            <option value="no_agreement">Désaccord persistant</option>
                            <option value="no_response">Absence de réponse</option>
                            <option value="item_damaged">L'article est arrivé abîmé</option>
    <option value="item_mismatch">L'article reçu n'est pas le mien</option>
    <option value="no_agreement">Désaccord sur l'état</option>
                            <option value="other">Autre raison</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-muted">EXPLICATIONS</label>
                        <textarea class="form-control border-2 shadow-none" name="description" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn w-100 text-white fw-bold py-3 rounded-3 shadow-danger-custom" style="background-color: #e74545;">
                        Transmettre à l'équipe modération
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    body { background-color: #fcfcfc; }
    
    .transition-all { transition: all 0.2s ease-in-out; }
    
    .hover-red:hover { color: #e74545 !important; }

    .focus-within-red:focus-within {
        border-color: #e74545 !important;
        background-color: #fff !important;
        box-shadow: 0 0 0 4px rgba(231, 69, 69, 0.1) !important;
    }

    .shadow-danger-custom {
        box-shadow: 0 8px 20px -6px rgba(231, 69, 69, 0.5);
    }

    .messages-container::-webkit-scrollbar { width: 4px; }
    .messages-container::-webkit-scrollbar-thumb { background: #e74545; border-radius: 10px; opacity: 0.2; }

    .message-bubble {
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .btn:active { transform: scale(0.98); }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto scroll down
    const container = document.querySelector('.messages-container');
    if (container) container.scrollTop = container.scrollHeight;

    // File input feedback
    const fileInput = document.querySelector('input[type="file"][name="attachments[]"]');
    const fileCount = document.getElementById('file-count');
    if(fileInput) {
        fileInput.addEventListener('change', function() {
            const count = this.files.length;
            fileCount.textContent = count > 0 ? `${count} fichier(s) sélectionné(s)` : '';
        });
    }

    // Modal Char Counter
    const description = document.querySelector('textarea[name="description"]');
    const charCounter = document.getElementById('char-counter');
    if(description) {
        description.addEventListener('input', function() {
            charCounter.textContent = `${this.value.length} / 1000`;
        });
    }

    // Submit Loading
    const reportForm = document.querySelector('#reportDisputeModal form');
    if(reportForm) {
        reportForm.addEventListener('submit', function() {
            const btn = document.getElementById('btn-report-submit');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi...';
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/disputes/show.blade.php ENDPATH**/ ?>