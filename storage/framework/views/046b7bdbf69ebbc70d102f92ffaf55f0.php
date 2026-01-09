

<?php $__env->startSection('title', 'Litige #' . $dispute->id); ?>
<?php $__env->startSection('page-title', 'Litige #' . $dispute->id); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <!-- Bouton Retour -->
    <div class="mb-4">
        <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill px-5 py-3 fw-medium shadow-sm d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left fs-5"></i>
            Retour
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-xl rounded-4 overflow-hidden bg-white">
                <!-- En-tête du litige – Plus doux et élégant -->
                <div class="card-header bg-light border-0 py-5 px-5 px-lg-6">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center gap-4 mb-3">
                                <div class="bg-danger bg-opacity-10 rounded-4 p-4 shadow-sm">
                                    <i class="bi bi-gavel text-danger fs-2"></i>
                                </div>
                                <div>
                                    <h1 class="h2 fw-bold mb-1 text-dark">
                                        Litige #<?php echo e($dispute->id); ?>

                                    </h1>
                                    <p class="text-muted mb-0 fs-5">
                                        Commande #<?php echo e($dispute->order->id); ?> • 
                                        Ouvert le <?php echo e($dispute->created_at->isoFormat('D MMMM YYYY à HH:mm')); ?>

                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                            <div class="d-inline-block text-center">
                                <div class="badge bg-danger text-white rounded-pill px-5 py-3 fs-5 fw-bold shadow-sm mb-3">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $dispute->status))); ?>

                                </div>

                                <?php if($dispute->status === 'open'): ?>
                                    <div>
                                        <button type="button" 
                                                class="btn btn-outline-danger rounded-pill px-5 py-3 fw-bold shadow d-inline-flex align-items-center gap-2"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#reportDisputeModal">
                                            <i class="bi bi-flag-fill fs-5"></i>
                                            Demander une intervention
                                        </button>
                                        <small class="d-block text-muted mt-2">
                                            En cas de problème grave ou bloqué
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Infos rapides -->
                <div class="p-5 border-bottom bg-gray-50">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-4">
                                <div class="bg-danger bg-opacity-10 rounded-4 p-3 shadow-sm">
                                    <i class="bi bi-flag-fill text-danger fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted fw-medium">Motif du litige</small>
                                    <div class="fw-bold fs-5"><?php echo e(ucfirst(str_replace('_', ' ', $dispute->reasons))); ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-4">
                                <div class="bg-primary bg-opacity-10 rounded-4 p-3 shadow-sm">
                                    <i class="bi bi-person-fill text-primary fs-4"></i>
                                </div>
                                <div>
                                    <small class="text-muted fw-medium">Ouvert par</small>
                                    <div class="fw-bold fs-5"><?php echo e($dispute->user->name); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Conversation -->
                <div class="p-5">
                    <h4 class="fw-bold mb-5 d-flex align-items-center gap-3 text-primary">
                        <i class="bi bi-chat-dots-fill fs-3"></i>
                        Conversation
                    </h4>

                    <div class="messages-container bg-white rounded-4 shadow-sm p-4 border" style="max-height: 600px; overflow-y: auto;">
                        <?php if($dispute->messages->isEmpty()): ?>
                            <div class="text-center py-6 text-muted">
                                <i class="bi bi-chat-left fs-1 mb-4 opacity-50"></i>
                                <p class="mb-2 fs-5">Aucun message pour le moment</p>
                                <small>Commencez la discussion ci-dessous</small>
                            </div>
                        <?php else: ?>
                            <?php $__currentLoopData = $dispute->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex <?php echo e($message->user_id === Auth::id() ? 'justify-content-end' : 'justify-content-start'); ?> mb-4">
                                    <div class="message-bubble <?php echo e($message->user_id === Auth::id() ? 'bg-primary text-white' : 'bg-light border'); ?> rounded-4 p-4 shadow-sm" style="max-width: 75%;">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <strong class="fs-6"><?php echo e($message->user_id === Auth::id() ? 'Vous' : $message->user->name); ?></strong>
                                            <small class="opacity-75"><?php echo e($message->created_at->diffForHumans()); ?></small>
                                        </div>
                                        <div class="message-content mb-3 fs-5 lh-lg"><?php echo e(nl2br(e($message->content))); ?></div>

                                        <?php if($message->attachments->count() > 0): ?>
                                            <div class="attachments pt-3 border-top border-opacity-25">
                                                <small class="d-block mb-3 fw-bold opacity-75">
                                                    <i class="bi bi-paperclip me-2"></i>
                                                    Pièces jointes (<?php echo e($message->attachments->count()); ?>)
                                                </small>
                                                <div class="d-grid gap-3" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));">
                                                    <?php $__currentLoopData = $message->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <a href="<?php echo e($attachment->url); ?>" target="_blank" 
                                                           class="btn <?php echo e(str_starts_with($attachment->mime_type, 'image/') ? 'btn-outline-info' : 'btn-outline-secondary'); ?> rounded-3 d-flex align-items-center gap-3 p-3 shadow-sm hover-lift">
                                                            <?php if(str_starts_with($attachment->mime_type, 'image/')): ?>
                                                                <i class="bi bi-image fs-4"></i>
                                                            <?php else: ?>
                                                                <i class="bi bi-file-earmark-text fs-4"></i>
                                                            <?php endif; ?>
                                                            <div class="text-start">
                                                                <div class="fw-bold small text-truncate" style="max-width: 150px;"><?php echo e($attachment->filename); ?></div>
                                                                <small class="text-muted"><?php echo e(number_format($attachment->size / 1024, 1)); ?> Ko</small>
                                                            </div>
                                                        </a>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>

                    <!-- Formulaire de réponse -->
                    <div class="mt-5 p-5 bg-light rounded-4 shadow-sm">
                        <form action="<?php echo e(route('disputes.reply', $dispute->id)); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="mb-4">
                                <textarea name="content" class="form-control rounded-4 shadow-sm border-0" 
                                          rows="5" placeholder="Écrivez votre message ici..." required 
                                          style="resize: none; font-size: 1.1rem;"></textarea>
                            </div>
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="file" name="attachments[]" multiple class="form-control form-control-lg rounded-4 shadow-sm" 
                                           accept="image/*,.pdf,.doc,.docx,.zip">
                                    <small class="text-muted fw-medium">
                                        <i class="bi bi-paperclip me-1"></i>
                                        Joindre des preuves
                                    </small>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-6 py-4 fw-bold shadow d-inline-flex align-items-center gap-3">
                                    <i class="bi bi-send-fill fs-4"></i>
                                    Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="reportDisputeModal" tabindex="-1" aria-labelledby="reportDisputeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-5 shadow-2xl border-0 overflow-hidden">
            <div class="modal-header border-0 flex-column align-items-center pt-5 pb-3 text-center" style="background: linear-gradient(180deg, #fff5f5 0%, #ffffff 100%);">
                <div class="icon-box bg-light-danger mb-3 shadow-sm">
                    <i class="bi bi-exclamation-octagon-fill text-danger fs-1"></i>
                </div>
                <h4 class="modal-title fw-bolder text-dark" id="reportDisputeModalLabel">Intervention Admin</h4>
                <p class="text-muted px-4">Un modérateur examinera l'historique complet de cette discussion.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-4" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 pt-2">
                <form action="<?php echo e(route('disputes.report', $dispute->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="user_id" value="<?php echo e(Auth::id()); ?>">
                    <input type="hidden" name="dispute_id" value="<?php echo e($dispute->id); ?>">

                    <div class="mb-4">
                        <label for="reason" class="form-label small fw-bold text-uppercase tracking-wider text-muted">Motif du signalement</label>
                        <div class="input-group-custom">
                       <select class="form-select border-2 rounded-4 py-3 px-4 shadow-none custom-focus" id="reason" name="reason" required>
    <option value="" disabled selected>Pourquoi demandez-vous une médiation ?</option>
    
    
    <option value="no_agreement">🤝 Désaccord persistant (Aucun compromis possible)</option>
    <option value="no_response">⏳ Absence de réponse de l'autre partie</option>
    
    
    <option value="fake_evidence">🚫 Preuves fournies jugées fausses ou incomplètes</option>
    <option value="uncooperative">😤 Partie adverse non coopérative ou de mauvaise foi</option>
    <option value="refusal_refund">❌ Refus de remboursement malgré accord ou preuve</option>
    
    <option value="harassment">😡 Comportement agressif, insultes ou menaces</option>
    <option value="fraud_suspicion">⚠️ Suspicion de fraude ou de contournement du système</option>
    <option value="rules_violation">📜 Vente d'article interdit ou non conforme aux règles</option>
    
    <option value="other">❓ Autre raison (préciser dans la description)</option>
</select>
<div class="mt-2 text-muted small px-2">
    <i class="bi bi-info-circle me-1"></i> 
   Notre equipe prendra une décision finale après analyse de vos échanges.
</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label small fw-bold text-uppercase tracking-wider text-muted">Détails supplémentaires</label>
                      <textarea class="form-control rounded-4 shadow-sm py-4 fs-5" 
                      id="description" 
                      name="description" 
                      rows="7" 
                      required
                      placeholder="Expliquez ce qui s'est passé, depuis quand il n'y a plus de réponse, ce qui a été dit, vos tentatives de résolution..."></textarea>
            <small class="text-muted mt-2 d-block">
                <i class="bi bi-lightbulb-fill text-warning me-1"></i>
                Soyez précis : dates, messages clés, preuves... cela accélère le traitement.
            </small>
        </div>
<div class="d-flex justify-content-end mt-1">
    <small id="char-count" class="text-muted" style="font-size: 0.75rem;">0 / 1000 caractères</small>
</div>
                    <div class="d-flex gap-3 mt-5">
                        <button type="button" class="btn btn-light rounded-pill fw-bold py-3 w-100 border text-muted" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-danger rounded-pill fw-bold py-3 w-100 shadow-danger-btn">
                            <i class="bi bi-megaphone-fill me-2"></i>Envoyer
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer border-0 justify-content-center pb-4">
                <small class="text-muted d-flex align-items-center">
                    <i class="bi bi-shield-lock me-2"></i> Signalement confidentiel et sécurisé
                </small>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .custom-focus:focus {
        border-color: #dc3545 !important;
        background-color: #fffafa;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.1) !important;
    }

    /* Boîte d'icône décorative */
    .icon-box {
        width: 80px;
        height: 80px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
    }

    .bg-light-danger {
        background-color: #fff5f5;
        border: 2px solid #fee2e2;
    }

    /* Ombre portée personnalisée pour le bouton danger */
    .shadow-danger-btn {
        box-shadow: 0 10px 20px -5px rgba(220, 53, 69, 0.4);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .shadow-danger-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px -5px rgba(220, 53, 69, 0.5);
    }

    /* Espacement des lettres pour les labels */
    .tracking-wider {
        letter-spacing: 0.05em;
    }

    /* Arrondi spécial pour les ombres de modale */
    .shadow-2xl {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
    }

    /* Animation d'ouverture fluide */
    .modal.fade .modal-dialog {
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        transform: scale(0.9) translateY(20px);
    }
    .modal.show .modal-dialog {
        transform: scale(1) translateY(0);
    }
    .shadow-xl { box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important; }
    .hover-lift { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important; }
    .bg-gray-50 { background-color: #f9fafb; }
    .messages-container { scrollbar-width: thin; }
    .messages-container::-webkit-scrollbar { width: 6px; }
    .messages-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    .message-bubble { transition: all 0.3s ease; }
    .message-bubble:hover { transform: translateY(-3px); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }

    const textarea = document.querySelector('textarea[name="content"]');
    if (textarea) textarea.focus();
});
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('description');
    const charCount = document.getElementById('char-count');
    const form = textarea.closest('form');
    const submitBtn = form.querySelector('button[type="submit"]');

    // Mise à jour du compteur
    textarea.addEventListener('input', function () {
        const length = this.value.length;
        charCount.textContent = `${length} / 1000 caractères`;
        
        if (length > 950) charCount.classList.replace('text-muted', 'text-danger');
        else charCount.classList.replace('text-danger', 'text-muted');
    });

    // Éviter le double-clic au moment de l'envoi
    form.addEventListener('submit', function () {
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours...';
        submitBtn.disabled = true;
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/disputes/show.blade.php ENDPATH**/ ?>