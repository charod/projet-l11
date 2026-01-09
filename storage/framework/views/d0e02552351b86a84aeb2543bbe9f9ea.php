

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="card shadow-lg p-4">
        
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <h1 class="h2 text-primary fw-bold">FACTURE</h1>
            <div class="text-end">
                <p class="mb-0 fw-bold">Commande #<?php echo e($order->id); ?></p>
                <p class="text-muted mb-0">Date de la commande: <?php echo e($order->created_at->format('d/m/Y')); ?></p>
                <a href="<?php echo e(url()->previous()); ?>" class="btn btn-sm btn-outline-secondary mt-2">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </div>

        
        <div class="row mb-4">
            <div class="col-md-6">
                <h4 class="h5 fw-bold mb-3"><i class="fas fa-user me-2 text-primary"></i> Client</h4>
                <?php if($order->user): ?>
                    <p class="mb-1"><strong>Nom:</strong> <?php echo e($order->user->name); ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?php echo e($order->user->email); ?></p>
                    
                <?php else: ?>
                    <p class="text-danger">Utilisateur non trouvé</p>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <h4 class="h5 fw-bold mb-3"><i class="fas fa-store me-2 text-primary"></i> Vendeur</h4>
                <?php if($order->seller): ?>
                    <p class="mb-1"><strong>Nom:</strong> <?php echo e($order->seller->name); ?></p>
                    <p class="mb-1"><strong>Email:</strong> <?php echo e($order->seller->email); ?></p>
                <?php else: ?>
                    <p class="text-danger">Vendeur non trouvé</p>
                <?php endif; ?>
            </div>
        </div>

        <hr class="my-4">

 
<h4 class="h5 fw-bold mb-3"><i class="fas fa-list-alt me-2 text-primary"></i> Articles commandés</h4>
<div class="table-responsive mb-4">
    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th scope="col">Article</th>
                <th scope="col" class="text-end">Prix unitaire</th>
                <th scope="col" class="text-end">Quantité</th>
                <th scope="col" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $subtotal = 0;
            ?>
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $lineTotal = $item->price * $item->quantity;
                    $subtotal += $lineTotal;
                ?>
                <tr>
                    
                    <td>
                        <div class="d-flex align-items-center">
                            
                            <?php if($item->article && $item->article->photos->isNotEmpty()): ?>
                                <img src="<?php echo e(asset('storage/' . $item->article->photos->first()->path)); ?>" alt="<?php echo e($item->article->name); ?>" class="img-fluid rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/placeholder.jpg')); ?>" alt="Image par défaut" class="img-fluid rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php endif; ?>
                            
                            <span><?php echo e($item->article->name ?? 'Article inconnu'); ?></span>
                        </div>
                    </td>
                    
                    <td class="text-end"><?php echo e(number_format($item->price, 2)); ?> €</td>
                    
                    <td class="text-end"><?php echo e($item->quantity); ?></td>
                    
                    <td class="text-end"><?php echo e(number_format($lineTotal, 2)); ?> €</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
        
        
        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table table-borderless text-end">
                    <tbody>
                        <tr>
                            <td class="fw-bold">Sous-total:</td>
                            <td><?php echo e(number_format($subtotal, 2)); ?> €</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Frais de livraison:</td>
                            <td>
                                <?php if(isset($order->shipping_cost)): ?>
                                    <?php echo e(number_format($order->shipping_cost, 2)); ?> €
                                <?php else: ?>
                                    0.00 €
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr class="table-primary">
                            <td class="fw-bold h4">Montant Total:</td>
                            <td class="fw-bold h4"><?php echo e(number_format($order->total_amount, 2)); ?> €</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        
        <hr class="my-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="fw-bold">Statut de la commande:</span>
                <?php if($order->status->value === 'resolved'): ?>
                    <span class="badge bg-success py-2 px-3 ms-2"><?php echo e(ucfirst($order->status->value)); ?></span>
                <?php else: ?>
                    <span class="badge bg-danger py-2 px-3 ms-2"><?php echo e(ucfirst($order->status->value)); ?></span>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/dashboard/show_order.blade.php ENDPATH**/ ?>