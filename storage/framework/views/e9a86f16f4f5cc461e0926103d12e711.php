

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0 fw-bold text-dark">Mes achats</h1>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown">
                <li><a class="dropdown-item <?php echo e(!$currentStatus ? 'active' : ''); ?>" href="<?php echo e(request()->fullUrlWithQuery(['status' => ''])); ?>">Tous</a></li>
                <?php $__currentLoopData = [
                    \App\Enums\OrderStatus::PAID,
                    \App\Enums\OrderStatus::SHIPPED,
                    \App\Enums\OrderStatus::COMPLETED,
                    \App\Enums\OrderStatus::PROCESSING
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a class="dropdown-item <?php echo e($currentStatus === $status->value ? 'active' : ''); ?>" 
                           href="<?php echo e(request()->fullUrlWithQuery(['status' => $status->value])); ?>">
                            <?php echo e($status->label()); ?>

                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>

    <?php if($orders->isEmpty()): ?>
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">Aucune commande trouvée</h3>
                <p class="text-muted">Découvrez des articles exceptionnels dès maintenant.</p>
                <a href="<?php echo e(route('articles.index')); ?>" class="btn btn-primary mt-3">Voir les articles</a>
            </div>
        </div>
    <?php else: ?>
        <div class="accordion" id="ordersAccordion">
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card mb-3 shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white rounded-3 p-3" id="heading<?php echo e($order->id); ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-link text-decoration-none text-start p-0 w-100" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo e($order->id); ?>" aria-expanded="true" aria-controls="collapse<?php echo e($order->id); ?>">
                                <div>
                                    <h5 class="mb-1 text-dark fw-bold">Commande #<?php echo e($order->id); ?></h5>
                                    <small class="text-muted">Passée le <?php echo e($order->created_at->isoFormat('LL')); ?></small>
                                </div>
                            </button>
                            <div>
                                <span class="badge bg-<?php echo e($order->status->color()); ?> rounded-pill"><?php echo e($order->status->label()); ?></span>
                            </div>
                        </div>
                    </div>

                    <div id="collapse<?php echo e($order->id); ?>" class="collapse show" aria-labelledby="heading<?php echo e($order->id); ?>" data-bs-parent="#ordersAccordion">
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <thead>
                                        <tr>
                                            <th>Article</th>
                                            <th class="text-end">Prix unitaire</th>
                                            <th class="text-end">Quantité</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if($item->article && $item->article->photos->isNotEmpty()): ?>
                                                            <img src="<?php echo e($item->article->photos->first()->url); ?>" class="rounded me-3 object-fit-cover" style="width: 80px; height: 80px;" alt="<?php echo e($item->article->name); ?>">
                                                        <?php else: ?>
                                                            <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                                <i class="fas fa-image text-muted"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <?php if($item->article): ?>
                                                                <div class="d-flex align-items-center">
                                                                    <i class="fas fa-box-open text-primary me-2"></i>
                                                                    <a href="<?php echo e(route('articles.show', $item->article)); ?>" class="text-decoration-none fw-bold text-dark" style="font-size: 1.1rem;">
                                                                        <?php echo e($item->article->name); ?>

                                                                    </a>
                                                                </div>
                                                                <?php if($item->article->seller): ?>
                                                                    <div class="d-flex align-items-center mt-1">
                                                                        <i class="fas fa-user-tie text-secondary me-2"></i>
                                                                      <span class="text-muted" style="font-size: 1rem;">
    Vendeur: 
    <a href="<?php echo e(route('users.select', $item->article->seller->id)); ?>" class="text-decoration-none fw-bold text-primary">
        <?php echo e($item->article->seller->name); ?>

    </a>
</span>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">Article supprimé</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-end align-middle"><?php echo e(number_format($item->price ?? 0, 2, ',', ' ')); ?> €</td>
                                                <td class="text-end align-middle"><?php echo e($item->quantity ?? 1); ?></td>
                                                <td class="text-end align-middle"><?php echo e(number_format(($item->price ?? 0) * ($item->quantity ?? 1), 2, ',', ' ')); ?> €</td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-light border-0 h-100 rounded-3">
                                        <div class="card-body">
                                            <h6 class="card-title text-dark fw-bold mb-3"><i class="fas fa-shipping-fast me-2"></i>Adresse de livraison</h6>
                                            <address class="mb-0 text-muted">
                                                <?php echo e($order->transaction->shipping_address ?? 'Non spécifiée'); ?><br>
                                                <?php echo e($order->transaction->shipping_postal_code ?? ''); ?> <?php echo e($order->transaction->shipping_city ?? ''); ?><br>
                                                <?php echo e($order->transaction->shipping_country ?? ''); ?>

                                            </address>
                                            <?php if($order->shipping && $order->shipping->tracking_number): ?>
                                                <div class="mt-2">
                                                    <strong>Numéro de suivi :</strong> <?php echo e($order->shipping->tracking_number); ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card bg-light border-0 h-100 rounded-3">
                                        <div class="card-body">
                                            <h6 class="card-title text-dark fw-bold mb-3"><i class="fas fa-wallet me-2"></i>Détails de paiement</h6>
                                            <div class="d-flex justify-content-between text-muted mb-2">
                                                <span>Sous-total :</span>
                                                <span><?php echo e(number_format($order->items->sum(fn($item) => ($item->price ?? 0) * ($item->quantity ?? 1)), 2, ',', ' ')); ?> €</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-muted mb-2">
                                                <span>Livraison:</span>
                                                <span>
                                                    <?php
                                                        $shippingCost = 0;
                                                        if ($order->shipping) {
                                                            if ($order->shipping->shipping_method === 'express') $shippingCost = 10.00;
                                                            elseif ($order->shipping->shipping_method === 'standard') $shippingCost = 5.00;
                                                        }
                                                    ?>
                                                    <?php echo e(number_format($shippingCost, 2, ',', ' ')); ?> €
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between text-muted mb-2">
                                                <span>TVA (20%):</span>
                                                <span><?php echo e(number_format((($order->total_amount / 100) * 0.2), 2, ',', ' ')); ?> €</span>
                                            </div>
                                            <hr class="my-2">
                                            <div class="d-flex justify-content-between fw-bold text-dark fs-5">
                                                <span>Total:</span>
                                                <span><?php echo e(number_format(($order->total_amount / 100), 2, ',', ' ')); ?> €</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                                <div>
                                    <?php if($order->dispute): ?>
                                        <a href="<?php echo e(route('disputes.show', $order->dispute->id)); ?>" class="btn btn-warning">
                                            <i class="fas fa-comments me-1"></i> Voir le litige
                                        </a>
                                    <?php elseif(in_array($order->status->value, [\App\Enums\OrderStatus::PAID->value, \App\Enums\OrderStatus::PROCESSING->value])): ?>
                                        <div class="d-flex gap-2">
                                            <form action="<?php echo e(route('orders.cancel', $order)); ?>" method="POST">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="fas fa-times me-1"></i> Annuler
                                                </button>
                                            </form>
   <button type="button" 
        class="btn btn-outline-warning" 
        data-bs-toggle="modal" 
        data-bs-target="#disputeModal" 
        data-order-id="<?php echo e($order->id); ?>">
    <i class="fas fa-exclamation-triangle me-1"></i> Signaler un problème
</button>
                                        </div>
                                    <?php elseif(in_array($order->status->value, [\App\Enums\OrderStatus::SHIPPED->value, \App\Enums\OrderStatus::DELIVERED->value, \App\Enums\OrderStatus::COMPLETED->value])): ?>
    <button type="button" 
        class="btn btn-danger" 
        data-bs-toggle="modal" 
        data-bs-target="#disputeModal" 
        data-order-id="<?php echo e($order->id); ?>">
    <i class="fas fa-gavel me-1"></i> Signaler un problème
</button>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <?php if($order->shipping && $order->shipping->provider === 'mondialrelay'): ?>
                                        <a href="<?php echo e(route('shippings.tracking', ['shipping' => $order->shipping->id])); ?>" class="btn btn-outline-primary" target="_blank">
                                            <i class="fas fa-truck me-1"></i> Suivi Mondial Relay
                                        </a>
                                    <?php elseif($order->shipping && $order->shipping->provider === 'main_propre'): ?>
                                        <span class="badge bg-info text-dark p-2"><i class="fas fa-handshake me-1"></i> Main propre</span>
                                    <?php endif; ?>

                                    <?php if($order->transaction && $order->transaction->validation_code): ?>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#validationCodeCollapse<?php echo e($order->id); ?>">
                                                <i class="fas fa-key me-1"></i> Code
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if($order->transaction && $order->transaction->validation_code): ?>
                                <div class="collapse mt-3" id="validationCodeCollapse<?php echo e($order->id); ?>">
                                    <div class="card card-body bg-light border-0">
                                        <div class="input-group input-group-sm" style="max-width: 300px;">
                                            <input id="validationCodeInput<?php echo e($order->id); ?>" type="text" value="<?php echo e($order->transaction->validation_code); ?>" readonly class="form-control bg-white">
                                            <button class="btn btn-primary" onclick="copyValidationCode(<?php echo e($order->id); ?>)">Copier</button>
                                        </div>
                                        <small class="text-muted mt-2">Présentez ce code au vendeur pour valider la transaction.</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="d-flex justify-content-center mt-4">
            <?php echo e($orders->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>
</div>
<div class="modal fade" id="disputeModal" tabindex="-1" aria-labelledby="disputeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-xl border-0 overflow-hidden">
            <!-- Header -->
            <div class="modal-header text-white position-relative" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">
                <div class="position-absolute top-0 end-0 opacity-20">
                    <i class="bi bi-exclamation-triangle-fill display-1"></i>
                </div>
                <div class="position-relative z-3 px-4 py-4">
                    <h5 class="modal-title fw-bold fs-3 d-flex align-items-center" id="disputeModalLabel">
                        <i class="bi bi-gavel me-4 fs-2"></i>
                        Signaler un problème avec votre commande
                    </h5>
                    <p class="mb-0 opacity-90 mt-2 small">Joignez des preuves pour accélérer le traitement</p>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4 z-4" data-bs-dismiss="modal"></button>
            </div>

            <form id="disputeForm" action="<?php echo e(route('disputes.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="order_id" id="disputeOrderId">

                <div class="modal-body p-5 pt-4">
                    <!-- Commande concernée -->
                    <div class="bg-gradient-primary text-white rounded-4 p-4 mb-5 shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-receipt fs-2 opacity-90"></i>
                            <div>
                                <div class="small opacity-90">Commande concernée</div>
                                <div class="fw-bold fs-4" id="debugOrderId">#Aucun</div>
                            </div>
                        </div>
                    </div>

                    <!-- Barre de progression -->
                    <div class="d-flex justify-content-between align-items-center mb-5 position-relative">
                        <div class="position-absolute top-50 start-0 end-0 translate-middle-y" style="height: 4px; background: #e9ecef; border-radius: 2px; z-index: 0;"></div>
                        <div class="position-absolute top-50 start-0 translate-middle-y h-100" id="progressBar" style="width: 25%; background: linear-gradient(90deg, #4361ee, #7950f2); border-radius: 2px; transition: width 0.6s ease; z-index: 1;"></div>
                        <div class="d-flex justify-content-between w-100 z-2">
                            <div class="text-center step-item" data-step="1">
                                <div class="step-circle rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold shadow" style="width: 50px; height: 50px;">1</div>
                                <p class="mt-3 mb-0 step-label fw-medium text-primary">Motif</p>
                            </div>
                            <div class="text-center step-item" data-step="2">
                                <div class="step-circle rounded-circle bg-light text-muted border border-3 border-white d-inline-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px;">2</div>
                                <p class="mt-3 mb-0 step-label text-muted">Description</p>
                            </div>
                            <div class="text-center step-item" data-step="3">
                                <div class="step-circle rounded-circle bg-light text-muted border border-3 border-white d-inline-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px;">3</div>
                                <p class="mt-3 mb-0 step-label text-muted">Preuves</p>
                            </div>
                            <div class="text-center step-item" data-step="4">
                                <div class="step-circle rounded-circle bg-light text-muted border border-3 border-white d-inline-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 50px; height: 50px;">4</div>
                                <p class="mt-3 mb-0 step-label text-muted">Envoi</p>
                            </div>
                        </div>
                    </div>

                    <!-- Motif -->
                    <div class="mb-5">
                        <label class="form-label fw-bold fs-5 d-flex align-items-center mb-3">
                            <i class="bi bi-flag-fill text-danger me-3 fs-4"></i>
                            Motif du problème
                        </label>
                        <select id="disputeReasons" class="form-select form-select-lg rounded-4 shadow-sm border-0 py-3" name="reasons" required>
                            <option value="" disabled selected>Choisissez le motif principal</option>
                            <option value="non_recu">📦 Article non reçu</option>
                            <option value="non_conforme">🔍 Non conforme à la description</option>
                            <option value="endommage">⚠️ Article arrivé endommagé</option>
                            <option value="defectueux">🛠️ Article défectueux</option>
                            <option value="mauvaise_taille">📏 Mauvaise taille / couleur</option>
                            <option value="autre">💬 Autre</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <label class="form-label fw-bold fs-5 d-flex align-items-center mb-3">
                            <i class="bi bi-chat-dots-fill text-danger me-3 fs-4"></i>
                            Décrivez le problème
                        </label>
                        <textarea class="form-control rounded-4 shadow-sm border-0" 
                                  id="disputeMessage" 
                                  name="content" 
                                  rows="6" 
                                  required 
                                  placeholder="Expliquez précisément le problème : date de réception, état de l'article, échanges avec le vendeur..."></textarea>
                        <div class="text-end mt-2">
                            <small class="fw-bold" id="messageCharCount">0 / 1000</small>
                        </div>
                    </div>

                    <!-- Upload de fichiers -->
                    <div class="mb-5">
                        <label class="form-label fw-bold fs-5 d-flex align-items-center mb-3">
                            <i class="bi bi-paperclip text-danger me-3 fs-4"></i>
                            Joindre des preuves (optionnel mais recommandé)
                        </label>
                        <input type="file" class="form-control form-control-lg rounded-4 shadow-sm" 
                               name="attachments[]" id="disputeAttachments" multiple accept="image/*,.pdf">
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Photos, captures d’écran, factures... (max 10 fichiers, 5 Mo par fichier)
                        </div>

                        <!-- Prévisualisation des images -->
                        <div id="previewContainer" class="mt-4 row g-3 d-none"></div>
                    </div>

                    <!-- Alerte -->
                    <div class="bg-gradient-info text-white rounded-4 p-4 shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-shield-check-fill fs-2 mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="d-block fs-5 mb-2">Traitement rapide garanti</strong>
                                <p class="mb-0 opacity-90">
                                    Avec des preuves claires, votre litige sera traité en priorité sous <strong>24 heures</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 px-5 py-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-5 py-3 fw-medium" data-bs-dismiss="modal">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 py-3 fw-bold shadow">
                        <i class="bi bi-paper-plane-fill me-2"></i>Soumettre le litige
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4361ee, #7950f2) !important;
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #0dcaf0, #0d6efd) !important;
    }
    .shadow-xl {
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }
    .form-select-lg, .form-control {
        transition: all 0.3s ease;
    }
    .form-select-lg:focus, .form-control:focus {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(78, 115, 223, 0.2) !important;
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('disputeModal');
    if (!modal) return;

    const hiddenInput = document.getElementById('disputeOrderId');
    const debugSpan = document.getElementById('debugOrderId');
    const reasonsSelect = document.getElementById('disputeReasons');
    const textarea = document.getElementById('disputeMessage');
    const fileInput = document.getElementById('disputeAttachments');
    const previewContainer = document.getElementById('previewContainer');
    const charCount = document.getElementById('messageCharCount');
    const progressBar = document.getElementById('progressBar');
    const steps = modal.querySelectorAll('.step-item');

    function updateProgress() {
        let completed = 0;
        if (reasonsSelect?.value) completed++;
        if (textarea?.value.trim().length > 10) completed++;
        if (fileInput?.files.length > 0) completed++;

        const percentage = (completed / 3) * 100;
        progressBar.style.width = percentage + '%';

        steps.forEach((step, i) => {
            const circle = step.querySelector('.step-circle');
            const label = step.querySelector('.step-label');
            const isActive = i + 1 <= completed + 1;

            circle.classList.toggle('bg-primary', isActive);
            circle.classList.toggle('bg-light', !isActive);
            circle.classList.toggle('text-white', isActive);
            circle.classList.toggle('text-muted', !isActive);
            label.classList.toggle('text-primary', isActive);
            label.classList.toggle('text-muted', !isActive);
            label.classList.toggle('fw-medium', isActive);
        });
    }

    // Prévisualisation des fichiers
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            previewContainer.innerHTML = '';
            previewContainer.classList.toggle('d-none', this.files.length === 0);

            Array.from(this.files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const col = document.createElement('div');
                        col.className = 'col-4 col-md-3';
                        col.innerHTML = `
                            <div class="position-relative rounded-3 overflow-hidden shadow-sm">
                                <img src="${e.target.result}" class="w-100" style="height: 150px; object-fit: cover;">
                                <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-50 text-white text-center py-1 small">
                                    ${file.name}
                                </div>
                            </div>
                        `;
                        previewContainer.appendChild(col);
                    };
                    reader.readAsDataURL(file);
                }
            });
            updateProgress();
        });
    }

    // Événements modale
    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const orderId = button?.getAttribute('data-order-id');

        if (hiddenInput) hiddenInput.value = orderId || '';
        if (debugSpan) debugSpan.textContent = orderId ? `#${orderId}` : 'Aucun';

        document.getElementById('disputeForm').reset();
        previewContainer.innerHTML = '';
        previewContainer.classList.add('d-none');
        progressBar.style.width = '25%';
        updateProgress();
    });

    // Événements champs
    if (reasonsSelect) reasonsSelect.addEventListener('change', updateProgress);
    if (textarea) {
        textarea.addEventListener('input', function () {
            const len = this.value.length;
            charCount.textContent = `${len} / 1000`;
            updateProgress();
        });
    }

    // Loader submit
    const form = document.getElementById('disputeForm');
    if (form) {
        form.addEventListener('submit', function () {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi en cours...';
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('styles'); ?>
<style>

    .card-header {
        cursor: pointer;
    }
    .accordion .card {
        border-radius: 0.75rem !important;
        overflow: hidden;
    }
    .badge {
        font-size: 0.85rem;
        padding: 0.35em 0.65em;
    }
    .table th {
        font-weight: 500;
        color: #6c757d;
    }
    .object-fit-cover {
        object-fit: cover;
        object-position: center;
    }
    .disabled {
        pointer-events: none;
        opacity: 0.6;
    }
    .dropdown-item.active {
        background-color: #0d6efd;
        color: white;
    }
    .btn-link {
        color: inherit;
    }
     :root {
            --primary-color: #4e73df;
            --danger-color: #e74a3b;
            --danger-gradient: linear-gradient(135deg, #e74a3b 0%, #c23525 100%);
            --success-color: #1cc88a;
            --light-bg: #f8f9fc;
            --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .dispute-modal .modal-content {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }
        
        .modal-header-danger {
            background: var(--danger-gradient);
            border-bottom: none;
            padding: 1.5rem;
        }
        
        .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d3e2;
            transition: all 0.2s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .form-text {
            font-size: 0.85rem;
            color: #858796;
        }
        
        .btn-rounded {
            border-radius: 2rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .btn-danger {
            background: var(--danger-gradient);
            border: none;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c23525 0%, #a82a1b 100%);
            transform: translateY(-1px);
        }
        
        .btn-secondary {
            background-color: #858796;
            border: none;
        }
        
        .btn-secondary:hover {
            background-color: #717384;
            transform: translateY(-1px);
        }
        
        .dispute-icon {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e3e6f0;
            transform: translateY(-50%);
            z-index: 1;
        }
        
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: white;
            border: 2px solid #e3e6f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #b7b9cc;
            position: relative;
            z-index: 2;
        }
        
        .step.active {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            color: white;
        }
        
        .step-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: #858796;
            white-space: nowrap;
        }
        
        .step-1, .step-2, .step-3 {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        @media (max-width: 576px) {
            .modal-body {
                padding: 1.5rem;
            }
            
            .step-label {
                font-size: 0.7rem;
            }
        }
        
        .character-count {
            font-size: 0.8rem;
            color: #858796;
            text-align: right;
            margin-top: 0.25rem;
        }
        
        .character-count.warning {
            color: #f6c23e;
        }
        
        .character-count.danger {
            color: var(--danger-color);
        }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/dashboard/my_purchases.blade.php ENDPATH**/ ?>