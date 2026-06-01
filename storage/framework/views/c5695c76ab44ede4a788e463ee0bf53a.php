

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

<div class="page-wrapper py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    <div class="container">
        
        <div class="header-section d-flex justify-content-between align-items-center mb-5 fade-up">
            <div>
                <h1 class="fw-800 text-dark mb-1" style="font-size: 2rem;">Mes Ventes</h1>
                <p class="text-muted">Suivez l'état de vos transactions en temps réel.</p>
            </div>
            <a href="<?php echo e(route('disputes.index')); ?>" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold shadow-sm bg-white">
                <i class="fas fa-shield-alt me-2"></i>Mes Litiges
            </a>
        </div>

        <?php if($articles->isEmpty()): ?>
            <div class="text-center py-5 my-5 fade-up">
                <div class="empty-state mx-auto" style="max-width: 500px;">
                    <div class="mb-4">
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
    $currentOrder = $article->orderItems->first()?->order;
    $hasDispute = $currentOrder?->dispute;

    $deliveryMode = $currentOrder?->transaction?->delivery_mode;

    $orderStatus = $currentOrder?->status?->value;

    $shippingStatus = $currentOrder?->shipping?->status;

    $articleStatus = is_object($article->status) && isset($article->status->value)
        ? $article->status->value
        : $article->status;

    $status = null;
    $progress = 0;
    $statusLabel = 'Aucune transaction';

    // MAIN PROPRE : on suit la commande
    if ($currentOrder && $deliveryMode === 'main_propre') {
        $status = $orderStatus;

        switch ($orderStatus) {
            case 'paid':
            case 'processing':
                $progress = 20;
                $statusLabel = 'Paiement validé';
                break;

            case 'pending_scheduling':
                $progress = 45;
                $statusLabel = 'Planification du rendez-vous';
                break;

            case 'scheduled':
                $progress = 75;
                $statusLabel = 'Rendez-vous confirmé';
                break;

            case 'delivered':
                $progress = 90;
                $statusLabel = 'Remise effectuée';
                break;

            case 'completed':
                $progress = 100;
                $statusLabel = 'Transaction terminée';
                break;

            case 'cancelled':
                $progress = 0;
                $statusLabel = 'Commande annulée';
                break;

            default:
                $progress = 10;
                $statusLabel = ucfirst(str_replace('_', ' ', $orderStatus ?? 'en attente'));
                break;
        }
    }

    // LIVRAISON / MONDIAL RELAY : priorité au shipping, sinon fallback sur article
    elseif ($currentOrder) {
        $status = $shippingStatus ?: $articleStatus;

        if ($shippingStatus) {
            switch ($shippingStatus) {
                case 'pending':
                    $progress = 25;
                    $statusLabel = 'Préparation';
                    break;

                case 'shipped':
                    $progress = 66;
                    $statusLabel = 'Colis expédié';
                    break;

                case 'delivered':
                    $progress = 100;
                    $statusLabel = 'Colis livré';
                    break;

                case 'cancelled':
                    $progress = 0;
                    $statusLabel = 'Commande annulée';
                    break;

                default:
                    $progress = 15;
                    $statusLabel = ucfirst(str_replace('_', ' ', $shippingStatus));
                    break;
            }
        } else {
            switch ($articleStatus) {
                case 'reserved':
                case 'paid':
                case 'processing':
                    $progress = 25;
                    $statusLabel = 'Commande validée';
                    break;

                case 'shipped':
                    $progress = 66;
                    $statusLabel = 'Article expédié';
                    break;

                case 'delivered':
                    $progress = 90;
                    $statusLabel = 'Article livré';
                    break;

                case 'completed':
                case 'sold':
                    $progress = 100;
                    $statusLabel = 'Transaction terminée';
                    break;

                case 'cancelled':
                    $progress = 0;
                    $statusLabel = 'Commande annulée';
                    break;

                default:
                    $progress = 15;
                    $statusLabel = ucfirst(str_replace('_', ' ', $articleStatus ?? 'en attente'));
                    break;
            }
        }
    }
?>
                    <div class="col-lg-4 col-md-6 fade-up" style="animation-delay: <?php echo e($index * 0.1); ?>s">
                        <div class="card border-0 bg-transparent h-100 position-relative favorite-card-vinted">
                            
                            <a href="<?php echo e(route('articles.show', $article)); ?>" class="stretched-link"></a>

                            
                            <div class="position-relative rounded-4 overflow-hidden mb-2 shadow-sm" style="height: 200px;">
                                <img src="<?php echo e($article->photos->first()?->url ?? 'https://via.placeholder.com/400x300'); ?>" 
                                     class="w-100 h-100 object-fit-cover <?php echo e(in_array($status, ['completed', 'cancelled']) ? 'opacity-75 grayscale' : ''); ?>" 
                                     alt="<?php echo e($article->name); ?>">

                                
                                <div class="position-absolute top-0 start-0 m-2 d-flex flex-column gap-1" style="z-index: 5;">
                                    <?php if($hasDispute): ?>
                                        <span class="badge bg-danger rounded-pill px-2 py-1 shadow-sm" style="font-size: 0.65rem;">
                                            <i class="fas fa-exclamation-triangle me-1"></i> LITIGE
                                        </span>
                                    <?php endif; ?>
                                    <?php if($status): ?>
                                        <span class="badge bg-dark rounded-pill px-2 py-1 shadow-sm text-uppercase" style="font-size: 0.65rem; opacity: 0.9;">
                                            <?php echo e($status); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>

                                
                                <?php if($currentOrder && $status != 'cancelled'): ?>
                                    <div class="position-absolute bottom-0 w-100 px-3 pb-3" style="z-index: 3;">
                                        <div class="progress rounded-pill shadow-sm" style="height: 6px; background: rgba(255,255,255,0.4); backdrop-filter: blur(4px);">
                                            <div class="progress-bar <?php echo e($status == 'completed' ? 'bg-success' : 'bg-primary'); ?> progress-bar-striped progress-bar-animated" 
                                                 role="progressbar" 
                                                 style="width: <?php echo e($progress); ?>%">
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="px-1">
                                <h6 class="fw-600 text-dark mb-1 text-truncate" style="font-size: 1rem;"><?php echo e($article->name); ?></h6>
                                <div class="fw-800 text-primary mb-2" style="font-size: 1.2rem;">
                                    <?php echo e(number_format($article->price, 0, ',', ' ')); ?> €
                                </div>

                                
                                <div class="d-flex align-items-center text-muted" style="font-size: 0.8rem;">
                                    <?php if($currentOrder): ?>
                                        <i class="bi bi- megaphone me-2 text-primary"></i>
                                        <span class="fw-500">
                                            <?php if($progress == 0): ?> Annulée / En attente
                                            <?php elseif($progress <= 33): ?> Prêt à être envoyé
                                            <?php elseif($progress <= 66): ?> Colis en cours de livraison
                                            <?php elseif($progress <= 75): ?> Remise programmée
                                            <?php else: ?> Transaction terminée
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="opacity-50 italic">Aucune transaction</span>
                                    <?php endif; ?>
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

<style>
    .fw-800 { font-weight: 800; }
    .fw-600 { font-weight: 600; }
    .fw-500 { font-weight: 500; }

    .favorite-card-vinted {
        transition: transform 0.25s ease;
    }
    
    .favorite-card-vinted:hover {
        transform: translateY(-5px);
    }

    .grayscale {
        filter: grayscale(100%);
    }

    .object-fit-cover {
        object-fit: cover;
    }

    /* Animation Fade Up */
    .fade-up {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-litige:hover {
        background-color: #dc3545;
        color: white !important;
    }
</style>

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