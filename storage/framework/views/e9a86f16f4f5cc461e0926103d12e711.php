

<?php $__env->startSection('content'); ?>
<div class="orders-v3-shell">

    <div class="orders-v3-header">
        <div>
            <p class="orders-v3-kicker mb-1">Mon espace</p>
            <h1 class="orders-v3-title mb-0">Mes achats</h1>
        </div>

        <div class="dropdown">
            <button class="orders-v3-filter-btn" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-funnel me-2"></i>Filtrer
            </button>
            <ul class="dropdown-menu dropdown-menu-end orders-v3-dropdown" aria-labelledby="filterDropdown">
                <li>
                    <a class="dropdown-item <?php echo e(!$currentStatus ? 'active' : ''); ?>"
                       href="<?php echo e(request()->fullUrlWithQuery(['status' => ''])); ?>">
                        Tous
                    </a>
                </li>

                <?php $__currentLoopData = [
                    \App\Enums\OrderStatus::PAID,
                    \App\Enums\OrderStatus::SHIPPED,
                    \App\Enums\OrderStatus::COMPLETED,
                    \App\Enums\OrderStatus::PROCESSING,
                    \App\Enums\OrderStatus::PENDING_SCHEDULING,
                    \App\Enums\OrderStatus::SCHEDULED,
                    \App\Enums\OrderStatus::DELIVERED,
                    \App\Enums\OrderStatus::CANCELLED,
                    \App\Enums\OrderStatus::RESERVED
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
        <div class="orders-v3-empty">
            <div class="orders-v3-empty-icon">
                <i class="bi bi-bag-x"></i>
            </div>
            <h2 class="orders-v3-empty-title">Aucune commande trouvée</h2>
            <p class="orders-v3-empty-text">
                Vous n’avez pas encore d’achat affiché ici. Découvrez les articles disponibles dès maintenant.
            </p>
            <a href="<?php echo e(route('articles.index')); ?>" class="orders-v3-btn orders-v3-btn-primary">
                Voir les articles
            </a>
        </div>
    <?php else: ?>
        <div class="orders-v3-list">
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="orders-v3-card">

                    
                    <div class="orders-v3-card-top">
                        <button class="orders-v3-collapse-btn"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse<?php echo e($order->id); ?>"
                                aria-expanded="true"
                                aria-controls="collapse<?php echo e($order->id); ?>">
                            <div class="orders-v3-card-top-left">
                                <p class="orders-v3-order-number mb-1">Commande #<?php echo e($order->id); ?></p>
                                <p class="orders-v3-order-date mb-0">
                                    Passée le <?php echo e($order->created_at->isoFormat('LL')); ?>

                                </p>
                            </div>

                            <div class="orders-v3-card-top-right">
                                <span class="orders-v3-status-badge orders-v3-status-<?php echo e(strtolower($order->status->value)); ?>">
                                    <?php echo e($order->status->label()); ?>

                                </span>
                                <i class="bi bi-chevron-down orders-v3-chevron"></i>
                            </div>
                        </button>
                    </div>

                    
                    <div id="collapse<?php echo e($order->id); ?>" class="collapse show">
                        <div class="orders-v3-card-body">

                            
                            <div class="orders-v3-items">
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="orders-v3-item-row">
                                        <div class="orders-v3-item-left">
                                            <?php if($item->article && $item->article->photos->isNotEmpty()): ?>
                                                <img src="<?php echo e($item->article->photos->first()->url); ?>"
                                                     class="orders-v3-item-image"
                                                     alt="<?php echo e($item->article->name); ?>">
                                            <?php else: ?>
                                                <div class="orders-v3-item-placeholder">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            <?php endif; ?>

                                            <div class="orders-v3-item-info">
                                                <?php if($item->article): ?>
                                                    <a href="<?php echo e(route('articles.show', $item->article)); ?>"
                                                       class="orders-v3-item-name">
                                                        <?php echo e($item->article->name); ?>

                                                    </a>

                                                    <?php if($item->article->seller): ?>
                                                        <div class="orders-v3-seller">
                                                            <span class="text-muted">Vendeur :</span>
                                                            <a href="<?php echo e(route('users.select', $item->article->seller->id)); ?>"
                                                               class="orders-v3-seller-link">
                                                                <?php echo e($item->article->seller->name); ?>

                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Article supprimé</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="orders-v3-item-right">
                                            <div class="orders-v3-price-line">
                                                <span class="orders-v3-mini-label">Prix</span>
                                                <strong><?php echo e(number_format($item->price / 100 ?? 0, 2, ',', ' ')); ?> €</strong>
                                            </div>
                                            <div class="orders-v3-price-line">
                                                <span class="orders-v3-mini-label">Qté</span>
                                                <strong><?php echo e($item->quantity ?? 1); ?></strong>
                                            </div>
                                            <div class="orders-v3-price-line">
                                                <span class="orders-v3-mini-label">Total</span>
                                                <strong><?php echo e(number_format(($item->price / 100 ?? 0) * ($item->quantity ?? 1), 2, ',', ' ')); ?> €</strong>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            
                            <div class="orders-v3-grid">
                                <div class="orders-v3-info-card">
                                    <div class="orders-v3-section-head">
                                        <h3 class="orders-v3-section-title mb-0">
                                            <i class="bi bi-geo-alt me-2"></i>Livraison
                                        </h3>
                                    </div>

                                    <div class="orders-v3-info-block">
                                        <p class="mb-0 fw-semibold"><?php echo e($order->transaction->shipping_address ?? 'Non spécifiée'); ?></p>
                                        <p class="mb-0 text-muted">
                                            <?php echo e($order->transaction->shipping_postal_code ?? ''); ?> <?php echo e($order->transaction->shipping_city ?? ''); ?>

                                        </p>
                                        <p class="mb-0 text-muted"><?php echo e($order->transaction->shipping_country ?? ''); ?></p>

                                        <?php if($order->shipping && $order->shipping->tracking_number): ?>
                                            <div class="orders-v3-tracking-inline mt-3">
                                                <span class="orders-v3-mini-label">Numéro de suivi</span>
                                                <strong><?php echo e($order->shipping->tracking_number); ?></strong>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="orders-v3-info-card">
                                    <div class="orders-v3-section-head">
                                        <h3 class="orders-v3-section-title mb-0">
                                            <i class="bi bi-credit-card me-2"></i>Paiement
                                        </h3>
                                    </div>

                                    <div class="orders-v3-summary">
                                        <div class="orders-v3-summary-row">
                                            <span>Sous-total</span>
                                            <strong><?php echo e(number_format($order->items->sum(fn($item) => ($item->price ?? 0) * ($item->quantity ?? 1) /100), 2, ',', ' ')); ?> €</strong>
                                        </div>

                                        <div class="orders-v3-summary-row">
                                            <span>Livraison</span>
                                            <strong>
                                                <?php
                                                    $shippingCost = 0;
                                                    if ($order->shipping) {
                                                        if ($order->shipping->shipping_method === 'express') $shippingCost = 10.00;
                                                        elseif ($order->shipping->shipping_method === 'standard') $shippingCost = 5.00;
                                                    }
                                                ?>
                                                <?php echo e(number_format($shippingCost, 2, ',', ' ')); ?> €
                                            </strong>
                                        </div>

                                        <div class="orders-v3-summary-row">
                                            <span>TVA (20%)</span>
                                            <strong><?php echo e(number_format((($order->total_amount / 100) * 0.2), 2, ',', ' ')); ?> €</strong>
                                        </div>

                                        <div class="orders-v3-summary-line"></div>

                                        <div class="orders-v3-summary-row total">
                                            <span>Total</span>
                                            <strong><?php echo e(number_format(($order->total_amount / 100), 2, ',', ' ')); ?> €</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="orders-v3-actions-row">
                                <div class="orders-v3-actions-left">
                                    <?php if($order->dispute): ?>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="<?php echo e(route('disputes.show', $order->dispute->id)); ?>" class="orders-v3-btn orders-v3-btn-warning">
                                                <i class="bi bi-chat-left-text me-2"></i>Voir le litige
                                            </a>

                                            <?php
                                                $statusMapping = [
                                                    'open' => ['label' => 'Ouvert', 'class' => 'danger'],
                                                    'pending' => ['label' => 'En cours', 'class' => 'info'],
                                                    'resolved' => ['label' => 'Résolu', 'class' => 'success'],
                                                    'closed' => ['label' => 'Fermé', 'class' => 'secondary'],
                                                ];
                                                $currentStatusBadge = $statusMapping[$order->dispute->status] ?? ['label' => $order->dispute->status, 'class' => 'dark'];
                                            ?>

                                            <span class="orders-v3-inline-badge orders-v3-inline-badge-<?php echo e($currentStatusBadge['class']); ?>">
                                                Statut : <?php echo e($currentStatusBadge['label']); ?>

                                            </span>
                                        </div>

                                    <?php elseif($order->status->value === \App\Enums\OrderStatus::COMPLETED->value): ?>
                                        <span class="orders-v3-inline-badge orders-v3-inline-badge-success">
                                            <i class="bi bi-check-circle me-1"></i>Transaction terminée
                                        </span>

                                    <?php elseif(in_array($order->status->value, [\App\Enums\OrderStatus::PAID->value, \App\Enums\OrderStatus::PROCESSING->value])): ?>
                                        <div class="d-flex flex-wrap gap-2">
                                            <button type="button"
                                                    class="orders-v3-btn orders-v3-btn-danger-outline"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#cancelModal<?php echo e($order->id); ?>">
                                                <i class="bi bi-x-circle me-2"></i>Annuler
                                            </button>

                                            <button type="button"
                                                    class="orders-v3-btn orders-v3-btn-warning-outline"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#disputeModal"
                                                    data-order-id="<?php echo e($order->id); ?>">
                                                <i class="bi bi-exclamation-triangle me-2"></i>Signaler un problème
                                            </button>
                                        </div>

                                        
                                        <div class="modal fade" id="cancelModal<?php echo e($order->id); ?>" tabindex="-1" aria-labelledby="cancelModalLabel<?php echo e($order->id); ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow rounded-4">
                                                    <div class="modal-header border-0 pt-4 px-4">
                                                        <h5 class="modal-title fw-bold" id="cancelModalLabel<?php echo e($order->id); ?>">Confirmer l'annulation</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body px-4">
                                                        <?php
                                                            $hasLabel = $order->shippingLabel && $order->shippingLabel->is_generated;
                                                        ?>

                                                        <?php if($hasLabel): ?>
                                                            <div class="alert alert-warning border-0 rounded-4">
                                                                <strong>Attention :</strong> une étiquette a déjà été générée. Les frais de port ne seront pas remboursés.
                                                            </div>
                                                        <?php else: ?>
                                                            <p class="text-muted">Êtes-vous sûr de vouloir annuler cette commande ?</p>
                                                        <?php endif; ?>

                                                        <p class="mb-0">Vous allez annuler la commande <strong>#<?php echo e($order->id); ?></strong>.</p>
                                                    </div>

                                                    <div class="modal-footer border-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Retour</button>
                                                        <form action="<?php echo e(route('orders.cancel', $order)); ?>" method="POST" class="d-inline">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PATCH'); ?>
                                                            <button type="submit" class="btn btn-danger rounded-pill px-4">
                                                                Confirmer
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="orders-v3-actions-right">
                                 <a href="<?php echo e(route('orders.tracking', $order)); ?>" class="orders-v3-btn orders-v3-btn-track">
    <i class="bi bi-box-seam me-2"></i>Suivre ma commande
</a>

                                    <?php if($order->shipping && $order->shipping->provider === 'mondialrelay'): ?>
                                        <a href="<?php echo e(route('shippings.tracking', ['shipping' => $order->shipping->id])); ?>"
                                           class="orders-v3-btn orders-v3-btn-secondary"
                                           target="_blank">
                                            <i class="bi bi-truck me-2"></i>Suivi Mondial Relay
                                        </a>
                                    <?php elseif($order->shipping && $order->shipping->provider === 'main_propre'): ?>
                                        <span class="orders-v3-inline-badge orders-v3-inline-badge-info">
                                            <i class="bi bi-hand-index-thumb me-1"></i>Main propre
                                        </span>
                                    <?php endif; ?>

                                    <?php if($order->transaction && $order->transaction->validation_code): ?>
                                        <button class="orders-v3-btn orders-v3-btn-code"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#validationCodeCollapse<?php echo e($order->id); ?>">
                                            <i class="bi bi-key me-2"></i>Code
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            
                            <?php if($order->transaction && $order->transaction->validation_code): ?>
                                <div class="collapse mt-3" id="validationCodeCollapse<?php echo e($order->id); ?>">
                                    <div class="orders-v3-code-box">
                                        <div class="orders-v3-code-row">
                                            <input id="validationCodeInput<?php echo e($order->id); ?>"
                                                   type="text"
                                                   value="<?php echo e($order->transaction->validation_code); ?>"
                                                   readonly
                                                   class="orders-v3-code-input">

                                            <button class="orders-v3-btn orders-v3-btn-primary"
                                                    type="button"
                                                    onclick="copyValidationCode(<?php echo e($order->id); ?>)">
                                                Copier
                                            </button>
                                        </div>
                                        <p class="orders-v3-code-help mb-0">
                                            Présentez ce code au vendeur pour valider la transaction.
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="orders-v3-pagination">
            <?php echo e($orders->appends(request()->query())->links()); ?>

        </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="disputeModal" tabindex="-1" aria-labelledby="disputeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-xl border-0 overflow-hidden">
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
                    <div class="bg-gradient-primary text-white rounded-4 p-4 mb-5 shadow-sm">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-receipt fs-2 opacity-90"></i>
                            <div>
                                <div class="small opacity-90">Commande concernée</div>
                                <div class="fw-bold fs-4" id="debugOrderId">#Aucun</div>
                            </div>
                        </div>
                    </div>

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

                    <div class="mb-5">
                        <label class="form-label fw-bold fs-5 d-flex align-items-center mb-3">
                            <i class="bi bi-paperclip text-danger me-3 fs-4"></i>
                            Joindre des preuves (optionnel mais recommandé)
                        </label>
                        <input type="file"
                               class="form-control form-control-lg rounded-4 shadow-sm"
                               name="attachments[]"
                               id="disputeAttachments"
                               multiple
                               accept="image/*,.pdf">
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Photos, captures d’écran, factures... (max 10 fichiers, 5 Mo par fichier)
                        </div>

                        <div id="previewContainer" class="mt-4 row g-3 d-none"></div>
                    </div>

                    <div class="bg-gradient-info text-white rounded-4 p-4 shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-shield-check-fill fs-2 mt-1 flex-shrink-0"></i>
                            <div>
                                <strong class="d-block fs-5 mb-2">Traitement prioritaire</strong>
                                <p class="mb-0 opacity-90">
                                    Avec des preuves claires, votre litige pourra être traité plus rapidement.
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
:root {
    --ov3-bg: #f6f8fc;
    --ov3-surface: rgba(255,255,255,0.94);
    --ov3-text: #0f172a;
    --ov3-muted: #64748b;
    --ov3-border: #e2e8f0;
    --ov3-shadow: 0 12px 36px rgba(15, 23, 42, 0.06);
    --ov3-shadow-soft: 0 4px 16px rgba(15, 23, 42, 0.05);
    --ov3-radius-xl: 28px;
    --ov3-radius-lg: 22px;
    --ov3-radius-md: 16px;
    --ov3-dark: #111827;
    --ov3-green: #16a34a;
    --ov3-green-soft: #dcfce7;
    --ov3-blue: #2563eb;
    --ov3-blue-soft: #dbeafe;
    --ov3-orange: #ea580c;
    --ov3-orange-soft: #ffedd5;
    --ov3-red: #dc2626;
    --ov3-red-soft: #fee2e2;
}

.orders-v3-shell {
    min-height: 100vh;
    max-width: 720px;
    margin: 0 auto;
    padding: 20px 16px 32px;
    background:
        radial-gradient(circle at top right, rgba(37,99,235,0.08), transparent 24%),
        radial-gradient(circle at top left, rgba(22,163,74,0.07), transparent 24%),
        linear-gradient(180deg, #fbfcff 0%, var(--ov3-bg) 100%);
}

.orders-v3-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}

.orders-v3-kicker {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--ov3-muted);
    font-weight: 800;
}

.orders-v3-title {
    font-size: 1.85rem;
    font-weight: 900;
    letter-spacing: -0.04em;
    color: var(--ov3-text);
}

.orders-v3-filter-btn {
    border: 1px solid var(--ov3-border);
    background: rgba(255,255,255,0.88);
    color: var(--ov3-text);
    border-radius: 16px;
    padding: 11px 14px;
    font-weight: 700;
    box-shadow: var(--ov3-shadow-soft);
}

.orders-v3-dropdown {
    border: 1px solid var(--ov3-border);
    border-radius: 16px;
    padding: 8px;
    box-shadow: var(--ov3-shadow);
}

.orders-v3-dropdown .dropdown-item {
    border-radius: 12px;
    padding: 10px 12px;
    font-weight: 600;
}

.orders-v3-dropdown .dropdown-item.active {
    background: var(--ov3-dark);
    color: white;
}

.orders-v3-empty {
    background: var(--ov3-surface);
    border: 1px solid rgba(226,232,240,0.85);
    border-radius: var(--ov3-radius-xl);
    box-shadow: var(--ov3-shadow);
    padding: 34px 22px;
    text-align: center;
}

.orders-v3-empty-icon {
    width: 76px;
    height: 76px;
    margin: 0 auto 16px;
    border-radius: 24px;
    background: #eef2ff;
    color: #4f46e5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.9rem;
}

.orders-v3-empty-title {
    font-size: 1.3rem;
    font-weight: 850;
    margin-bottom: 8px;
    color: var(--ov3-text);
}

.orders-v3-empty-text {
    color: var(--ov3-muted);
    line-height: 1.5;
    margin-bottom: 18px;
}

.orders-v3-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.orders-v3-card {
    background: var(--ov3-surface);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(226,232,240,0.84);
    border-radius: var(--ov3-radius-xl);
    box-shadow: var(--ov3-shadow);
    overflow: hidden;
}

.orders-v3-card-top {
    padding: 16px 16px 0;
}

.orders-v3-collapse-btn {
    width: 100%;
    background: transparent;
    border: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    text-align: left;
    padding: 0;
}

.orders-v3-card-top-left {
    min-width: 0;
}

.orders-v3-order-number {
    font-size: 1rem;
    font-weight: 850;
    color: var(--ov3-text);
}

.orders-v3-order-date {
    color: var(--ov3-muted);
    font-size: 0.9rem;
}

.orders-v3-card-top-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.orders-v3-chevron {
    color: var(--ov3-muted);
    font-size: 0.9rem;
}

.orders-v3-status-badge {
    padding: 8px 12px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 800;
    white-space: nowrap;
}

.orders-v3-status-paid,
.orders-v3-status-processing {
    background: var(--ov3-blue-soft);
    color: var(--ov3-blue);
}

.orders-v3-status-completed {
    background: var(--ov3-green-soft);
    color: #15803d;
}

.orders-v3-status-shipped {
    background: var(--ov3-orange-soft);
    color: var(--ov3-orange);
}

.orders-v3-card-body {
    padding: 16px;
}

.orders-v3-items {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.orders-v3-item-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    border: 1px solid var(--ov3-border);
    background: #fbfdff;
    border-radius: 20px;
    padding: 14px;
}

.orders-v3-item-left {
    display: flex;
    gap: 12px;
    min-width: 0;
    flex: 1;
}

.orders-v3-item-image,
.orders-v3-item-placeholder {
    width: 82px;
    height: 82px;
    border-radius: 18px;
    flex-shrink: 0;
    object-fit: cover;
}

.orders-v3-item-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: var(--ov3-muted);
    font-size: 1.4rem;
}

.orders-v3-item-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.orders-v3-item-name {
    color: var(--ov3-text);
    text-decoration: none;
    font-weight: 800;
    font-size: 1rem;
    line-height: 1.3;
}

.orders-v3-item-name:hover {
    color: var(--ov3-text);
}

.orders-v3-seller {
    margin-top: 6px;
    font-size: 0.92rem;
}

.orders-v3-seller-link {
    text-decoration: none;
    font-weight: 700;
    color: var(--ov3-blue);
}

.orders-v3-item-right {
    min-width: 110px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: flex-end;
    justify-content: center;
}

.orders-v3-price-line {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 2px;
}

.orders-v3-mini-label {
    font-size: 0.75rem;
    color: var(--ov3-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 700;
}

.orders-v3-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-top: 16px;
}

.orders-v3-info-card {
    border: 1px solid var(--ov3-border);
    background: #fbfdff;
    border-radius: 22px;
    padding: 16px;
}

.orders-v3-section-head {
    margin-bottom: 12px;
}

.orders-v3-section-title {
    font-size: 0.98rem;
    font-weight: 850;
    color: var(--ov3-text);
}

.orders-v3-info-block {
    color: var(--ov3-text);
    line-height: 1.5;
    font-size: 0.95rem;
}

.orders-v3-tracking-inline {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.orders-v3-summary {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.orders-v3-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    color: var(--ov3-muted);
    font-size: 0.94rem;
}

.orders-v3-summary-row strong {
    color: var(--ov3-text);
    font-weight: 800;
}

.orders-v3-summary-line {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
}

.orders-v3-summary-row.total {
    color: var(--ov3-text);
    font-weight: 850;
}

.orders-v3-summary-row.total strong {
    font-size: 1.06rem;
}

.orders-v3-actions-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-top: 18px;
}

.orders-v3-actions-left,
.orders-v3-actions-right {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.orders-v3-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border-radius: 16px;
    padding: 11px 14px;
    font-weight: 800;
    font-size: 0.9rem;
    border: none;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.orders-v3-btn:hover {
    transform: translateY(-1px);
}

.orders-v3-btn-primary {
    background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
    color: white;
    box-shadow: 0 10px 24px rgba(17,24,39,0.15);
}

.orders-v3-btn-primary:hover {
    color: white;
}

.orders-v3-btn-secondary {
    background: white;
    color: var(--ov3-text);
    border: 1px solid var(--ov3-border);
    box-shadow: var(--ov3-shadow-soft);
}

.orders-v3-btn-secondary:hover {
    color: var(--ov3-text);
}

.orders-v3-btn-track {
    background: #ecfeff;
    color: #0f766e;
    border: 1px solid #bae6fd;
}

.orders-v3-btn-track:hover {
    color: #0f766e;
}

.orders-v3-btn-code {
    background: #f8fafc;
    color: var(--ov3-text);
    border: 1px solid var(--ov3-border);
}

.orders-v3-btn-danger-outline {
    background: white;
    color: var(--ov3-red);
    border: 1px solid #fecaca;
}

.orders-v3-btn-warning {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
}

.orders-v3-btn-warning-outline {
    background: white;
    color: #b45309;
    border: 1px solid #fcd34d;
}

.orders-v3-inline-badge {
    display: inline-flex;
    align-items: center;
    padding: 9px 12px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 800;
}

.orders-v3-inline-badge-success {
    background: var(--ov3-green-soft);
    color: #15803d;
}

.orders-v3-inline-badge-danger {
    background: #fee2e2;
    color: #b91c1c;
}

.orders-v3-inline-badge-info {
    background: #dbeafe;
    color: #1d4ed8;
}

.orders-v3-inline-badge-secondary {
    background: #e5e7eb;
    color: #374151;
}

.orders-v3-inline-badge-dark {
    background: #e5e7eb;
    color: #111827;
}

.orders-v3-code-box {
    background: #f8fafc;
    border: 1px solid var(--ov3-border);
    border-radius: 20px;
    padding: 14px;
}

.orders-v3-code-row {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.orders-v3-code-input {
    flex: 1;
    min-width: 180px;
    border: 1px solid var(--ov3-border);
    background: white;
    border-radius: 14px;
    padding: 12px 14px;
    font-weight: 800;
    color: var(--ov3-text);
}

.orders-v3-code-help {
    margin-top: 10px;
    color: var(--ov3-muted);
    font-size: 0.88rem;
    line-height: 1.45;
}

.orders-v3-pagination {
    margin-top: 22px;
    display: flex;
    justify-content: center;
}

/* styles modale litige gardés et compatibles */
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

@media (max-width: 768px) {
    .orders-v3-shell {
        padding: 16px 12px 24px;
    }

    .orders-v3-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .orders-v3-title {
        font-size: 1.55rem;
    }

    .orders-v3-item-row {
        flex-direction: column;
    }

    .orders-v3-item-right {
        align-items: flex-start;
        min-width: 100%;
        flex-direction: row;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .orders-v3-price-line {
        align-items: flex-start;
    }

    .orders-v3-grid {
        grid-template-columns: 1fr;
    }

    .orders-v3-actions-row {
        flex-direction: column;
        align-items: stretch;
    }

    .orders-v3-actions-left,
    .orders-v3-actions-right {
        width: 100%;
    }

    .orders-v3-btn,
    .orders-v3-inline-badge {
        width: 100%;
        justify-content: center;
    }

    .orders-v3-code-row {
        flex-direction: column;
        align-items: stretch;
    }

    .orders-v3-code-input {
        width: 100%;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function copyValidationCode(orderId) {
    const input = document.getElementById('validationCodeInput' + orderId);
    if (!input) return;

    input.select();
    input.setSelectionRange(0, 99999);

    try {
        navigator.clipboard.writeText(input.value);
    } catch (e) {
        document.execCommand('copy');
    }
}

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

    if (reasonsSelect) reasonsSelect.addEventListener('change', updateProgress);

    if (textarea) {
        textarea.addEventListener('input', function () {
            const len = this.value.length;
            charCount.textContent = `${len} / 1000`;
            updateProgress();
        });
    }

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
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/dashboard/my_purchases.blade.php ENDPATH**/ ?>