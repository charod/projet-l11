

<?php $__env->startSection('content'); ?>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        --danger-gradient: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
    }

    .page-wrapper {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f8fafc;
        min-height: 100vh;
        padding-top: 2rem;
    }

    /* En-tête */
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 3rem;
    }
    
    .page-title { font-weight: 800; letter-spacing: -0.025em; color: #1e293b; }

    .btn-litige {
        background: white;
        color: #ef4444;
        border: 2px solid #fee2e2;
        padding: 0.6rem 1.2rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
    }

    .btn-litige:hover { background: #fee2e2; transform: translateY(-2px); }

    /* Cartes Articles */
    .modern-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 24px;
        transition: all 0.4s ease;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: var(--card-shadow);
    }

    .modern-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }

    .image-container { position: relative; height: 240px; overflow: hidden; }
    .image-container img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }

    .status-overlay { position: absolute; top: 15px; left: 15px; z-index: 2; }

    .badge-modern {
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .bg-vendu { background: rgba(239, 68, 68, 0.9); color: white; }
    .bg-cours { background: rgba(245, 158, 11, 0.9); color: white; }

    .card-body-modern { padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column; }
    .price-tag { font-size: 1.5rem; font-weight: 800; color: #4f46e5; margin-bottom: 1rem; }

    .card-actions {
        border-top: 1px solid #f1f5f9;
        padding: 1rem 1.5rem;
        background: #fafafa;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Modale & Pills */
    .modal-content-modern { border-radius: 28px; border: none; overflow: hidden; }
    .modal-header-modern { background: var(--danger-gradient); color: white; padding: 1.5rem 2rem; }

    .reason-pill {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #dee2e6;
        background: #fff;
        color: #495057;
        font-size: 0.85rem;
        padding: 8px 15px;
        border-radius: 50px;
    }

    .reason-pill:hover { background-color: #f8d7da; border-color: #f5c2c7; }
    .reason-pill.active {
        background-color: #ef4444;
        color: white;
        border-color: #ef4444;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }

    .fade-up { animation: fadeInUp 0.6s ease backwards; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="page-wrapper">
    <div class="container">
        <div class="header-section fade-up">
            <div>
                <h1 class="page-title">Mes Ventes</h1>
                <p class="text-muted">Suivez l'état de vos transactions en temps réel.</p>
            </div>
            <a href="<?php echo e(route('user.disputes')); ?>" class="btn-litige shadow-sm">
                <i class="fas fa-shield-alt me-2"></i>Mes Litiges
            </a>
        </div>

        <?php if($articles->isEmpty()): ?>
            <div class="text-center py-5 my-5 fade-up">
                <div class="empty-state mx-auto" style="max-width: 500px;">
                    <div class="mb-5">
                        <i class="bi bi-inbox display-1 text-primary opacity-25"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-3">Rien pour le moment</h3>
                    <p class="text-muted fs-5 mb-5">Dès qu’un article sera vendu ou en cours de transaction, il apparaîtra ici.</p>
                    <a href="<?php echo e(route('articles.create')); ?>" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow fw-bold">
                        Commencer à vendre
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $currentOrderItem = $article->orderItems->firstWhere(fn($item) => $item->order && !in_array($item->order->status, [\App\Enums\OrderStatus::CANCELLED, \App\Enums\OrderStatus::COMPLETED]));
                        $soldOrderItem = $article->orderItems->firstWhere(fn($item) => $item->order && $item->order->status === \App\Enums\OrderStatus::COMPLETED);
                        $hasDispute = $article->orderItems->contains(fn($item) => $item->order && $item->order->dispute);
                    ?>

                    <div class="col-lg-4 col-md-6 fade-up" style="animation-delay: <?php echo e($index * 0.1); ?>s">
                        <div class="modern-card">
                            <div class="image-container">
                                <?php if($hasDispute): ?>
                                    <div class="status-overlay">
                                        <span class="badge-modern bg-vendu"><i class="fas fa-exclamation-triangle me-1"></i> Litige</span>
                                    </div>
                                <?php endif; ?>
                                <img src="<?php echo e($article->photos->count() > 0 ? $article->photos->first()->url : 'https://via.placeholder.com/400x300'); ?>" alt="<?php echo e($article->name); ?>">
                            </div>

                            <div class="card-body-modern">
                                <h3 class="article-name text-truncate h5 fw-bold"><?php echo e($article->name); ?></h3>
                                <div class="price-tag"><?php echo e(number_format($article->price, 2)); ?> €</div>
                                
                                <div class="mt-auto">
                                    <?php if($currentOrderItem): ?>
                                        <span class="badge-modern bg-cours w-100 d-block text-center">
                                            En cours : <?php echo e($currentOrderItem->order->status->value); ?>

                                        </span>
                                    <?php elseif($soldOrderItem): ?>
                                        <span class="badge-modern bg-vendu w-100 d-block text-center">Vendu</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="card-actions">
                                <a href="<?php echo e(route('articles.show', $article)); ?>" class="btn-manage text-decoration-none fw-bold">
                                    Gérer <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                                
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        <?php $__currentLoopData = $article->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($orderItem->order): ?>
                                                <li><a class="dropdown-item" href="<?php echo e(route('user.order.show', $orderItem->order)); ?>">Commande #<?php echo e($orderItem->order->id); ?></a></li>
                                                <?php if(!$orderItem->order->dispute): ?>
                                                    <li>
                                                        <button class="dropdown-item text-danger" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#disputeModal" 
                                                                data-order-id="<?php echo e($orderItem->order->id); ?>">
                                                            Signaler un problème
                                                        </button>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-5 d-flex justify-content-center">
                <?php echo e($articles->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="disputeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-modern shadow-lg">
            <div class="modal-header modal-header-modern border-0">
                <h5 class="modal-title fw-bold" id="modalDisputeTitle">
                    <i class="fas fa-exclamation-triangle me-2"></i>Signaler un problème
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="disputeForm" action="<?php echo e(route('disputes.store')); ?>" method="POST" class="p-4">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="order_id" id="disputeOrderId">

                <div class="mb-3">
                    <label class="form-label fw-bold text-secondary mb-3">Quel est le problème ?</label>
                    <div id="reasonSuggestions" class="d-flex flex-wrap gap-2 mb-3">
                        <span class="reason-pill" data-reason="Paiement non reçu">Paiement non reçu</span>
                        <span class="reason-pill" data-reason="L'acheteur ne répond plus">L'acheteur ne répond plus</span>
                        <span class="reason-pill" data-reason="Colis retourné à l'expéditeur">Colis retourné</span>
                        <span class="reason-pill" data-reason="Transaction suspecte">Transaction suspecte</span>
                        <span class="reason-pill" data-reason="Autre">Autre...</span>
                    </div>
                    
                    <input type="text" class="form-control rounded-3 py-2" name="reasons" id="mainReasonInput" placeholder="Précisez la raison..." required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-secondary">Description détaillée</label>
                    <textarea class="form-control rounded-3" name="content" rows="4" placeholder="Expliquez la situation..." required></textarea>
                </div>

                <div class="d-grid shadow-sm">
                    <button type="submit" class="btn btn-danger rounded-pill py-2 fw-bold">Envoyer la réclamation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const disputeModal = document.getElementById('disputeModal');
    const pills = document.querySelectorAll('.reason-pill');
    const inputReason = document.getElementById('mainReasonInput');
    const inputOrderId = document.getElementById('disputeOrderId');
    const modalTitle = document.getElementById('modalDisputeTitle');

    // Ouverture de la modale
    disputeModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const orderId = button.getAttribute('data-order-id');
        
        // Reset modale
        inputOrderId.value = orderId;
        modalTitle.innerText = `Signaler un problème (Commande #${orderId})`;
        inputReason.value = '';
        pills.forEach(p => p.classList.remove('active'));
    });

    // Clic sur les Pills
    pills.forEach(pill => {
        pill.addEventListener('click', function() {
            pills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            
            const val = this.getAttribute('data-reason');
            if(val === 'Autre') {
                inputReason.value = '';
                inputReason.focus();
            } else {
                inputReason.value = val;
            }
        });
    });

    // Désactiver pills si saisie manuelle
    inputReason.addEventListener('input', () => pills.forEach(p => p.classList.remove('active')));
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/dashboard/my_sold_items.blade.php ENDPATH**/ ?>