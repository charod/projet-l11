

<?php $__env->startSection('content'); ?>
<div class="container py-5 px-3 px-md-5">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4 p-md-5">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4 mb-5 pb-4 border-bottom">
                <div>
                    <h1 class="display-5 fw-bold text-primary mb-2">FACTURE</h1>
                    <p class="fs-5 text-muted mb-0">Commande n°<?php echo e($order->id); ?></p>
                    <p class="text-muted">Date : <?php echo e($order->created_at->format('d/m/Y à H:i')); ?></p>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3 align-items-md-end">
                    <a href="<?php echo e(route('orders.download', $order->id)); ?>" class="btn btn-danger rounded-pill px-5 py-3 fw-bold shadow-sm d-flex align-items-center gap-2">
                        <i class="fas fa-file-pdf fs-5"></i> Télécharger PDF
                    </a>
                </div>
            </div>

            
            <div class="row g-4 mb-5 position-relative">
                <!-- Diviseur subtil au milieu sur desktop -->
                <div class="d-none d-lg-block position-absolute top-50 start-50 translate-middle-x border-start border-2 border-light h-100"></div>
                <div class="d-none d-lg-block position-absolute top-50 start-50 translate-middle-x bg-white px-4 z-10">
                    <i class="bi bi-arrow-left-right text-muted fs-1"></i>
                </div>

   
<div class="row g-2 g-md-4 mb-5">
    
    <div class="col-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-gradient-primary text-white py-2 py-md-3 rounded-top-4">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="fas fa-user-circle d-none d-md-inline"></i> Acheteur
                </h6>
            </div>
            <div class="card-body p-2 p-md-4">
                <?php if($order->user): ?>
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-2 mb-2">
                        <img src="<?php echo e($order->user->avatar ? asset('storage/avatars/'.$order->user->avatar) : asset('img/default-avatar.png')); ?>" 
                             class="rounded-circle shadow-sm" style="width: 95px; height: 95px; md-width: 80px; md-height: 90px; object-fit: cover;">
                        <div class="overflow-hidden text-center text-md-start">
                            <p class="fw-bold mb-0 text-truncate small"><?php echo e($order->user->name); ?></p>
                            <small class="text-muted text-truncate d-none d-md-block"><?php echo e($order->user->email); ?></small>
                        </div>
                    </div>
                    
                 <div class="mt-1 pt-2 border-top">
                      <div class="overflow-hidden text-center text-md-start">
                            <p class="fw-bold mb-0 text-truncate small"><?php echo e($order->user->email); ?></p>

                        </div>
                        <small class="fw-bold text-muted text-uppercase d-block mb-1" style="font-size: 0.6rem;">Livraison</small>
                        
                        
                        <div class="d-flex gap-2 text-dark" style="font-size: 0.75rem; line-height: 1.3;">
                            <i class="bi bi-geo-alt-fill text-primary"></i>
                            <div>
                                <?php echo e($order->user->address_line1); ?><br>
                                <?php if($order->user->address_line2): ?>
                                    <?php echo e($order->user->address_line2); ?><br>
                                <?php endif; ?>
                                <?php echo e($order->user->postal_code); ?> <?php echo e($order->user->city_name); ?>

                            </div>
                        </div>

                        
                        <div class="d-flex gap-2 text-dark mt-2" style="font-size: 0.75rem;">
                            <i class="bi bi-telephone-fill text-primary"></i>
                            <span>+33 <?php echo e($order->user->phone); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-gradient-success text-white py-2 py-md-3 rounded-top-4">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="fas fa-store d-none d-md-inline"></i> Vendeur
                </h6>
            </div>
            <div class="card-body p-2 p-md-4">
                <?php if($order->seller): ?>
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-2 mb-2">
                        <img src="<?php echo e($order->seller->avatar ? asset('storage/avatars/'.$order->seller->avatar) : asset('img/default-avatar.png')); ?>" 
                             class="rounded-circle shadow-sm"  style="width: 95px; height: 95px; md-width: 80px; md-height: 90px; object-fit: cover;">
                        <div class="overflow-hidden text-center text-md-start">
                            <p class="fw-bold mb-0 text-truncate small"><?php echo e($order->seller->name); ?></p>
                            <small class="text-muted text-truncate d-none d-md-block"><?php echo e($order->seller->email); ?></small>
                        </div>
                    </div>
                    
                 <div class="mt-1 pt-2 border-top">
                       <div class="overflow-hidden text-center text-md-start">
                            <p class="fw-bold mb-0 text-truncate small"><?php echo e($order->seller->email); ?></p>

                        </div>
                        <small class="fw-bold text-muted text-uppercase d-block mb-1" style="font-size: 0.6rem;">Boutique</small>
                        
                        
                        <div class="d-flex gap-2 text-dark" style="font-size: 0.75rem; line-height: 1.3;">
                            <i class="bi bi-geo-alt-fill text-success"></i>
                            <div>
                                <?php echo e($order->seller->address_line1); ?><br>
                                <?php if($order->seller->address_line2): ?>
                                    <?php echo e($order->seller->address_line2); ?><br>
                                <?php endif; ?>
                                <?php echo e($order->seller->postal_code); ?> <?php echo e($order->seller->city_name); ?>

                            </div>
                        </div>

                        
                        <div class="d-flex gap-2 text-dark mt-2" style="font-size: 0.75rem;">
                            <i class="bi bi-telephone-fill text-success"></i>
                            <span>+33 <?php echo e($order->seller->phone); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
            
            <h4 class="h5 fw-bold mb-4 d-flex align-items-center gap-3">
                <i class="fas fa-shopping-bag text-primary"></i> Articles commandés
            </h4>
            <div class="table-responsive rounded-4 overflow-hidden shadow-sm mb-5">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Article</th>
                            <th class="text-end">Prix unitaire</th>
                            <th class="text-center">Quantité</th>
                            <th class="text-end pe-4">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $subtotal = 0; ?>
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $lineTotal = $item->price * $item->quantity;
                                $subtotal += $lineTotal;
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?php echo e($item->article && $item->article->photos->isNotEmpty() ? asset('storage/' . $item->article->photos->first()->path) : asset('images/placeholder.jpg')); ?>" 
                                             class="rounded shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                                        <div>
                                            <h6 class="fw-bold mb-1"><?php echo e($item->article->name ?? 'Article inconnu'); ?></h6>
                                            <small class="text-muted"><?php echo e(Str::limit($item->article->description ?? '', 60)); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end fw-medium"><?php echo e(number_format($item->price, 2)); ?> €</td>
                                <td class="text-center"><?php echo e($item->quantity); ?></td>
                                <td class="text-end fw-bold text-primary"><?php echo e(number_format($lineTotal, 2)); ?> €</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            
            <div class="row justify-content-end">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between py-2">
                                <span>Sous-total articles</span>
                                <span class="fw-medium"><?php echo e(number_format($subtotal, 2)); ?> €</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span>Frais de livraison</span>
                                <span class="fw-medium"><?php echo e(number_format($order->shipping_cost ?? 0, 2)); ?> €</span>
                            </div>
                            <div class="d-flex justify-content-between py-2 text-primary fw-bold">
                                <span>Frais de service</span>
                                <span><?php echo e(number_format(($order->transaction->service_fee ?? 0) / 100, 2)); ?> €</span>
                            </div>
                            <div class="d-flex justify-content-between py-2">
                                <span>TVA (20%)</span>
                                <span class="fw-medium"><?php echo e(number_format(($order->tax_amount ?? $order->total_amount * 0.2 / 100), 2)); ?> €</span>
                            </div>
                            <hr class="my-3">
                            <div class="d-flex justify-content-between py-3">
                                <span class="h4 fw-bold">Total</span>
                                <span class="h4 fw-bold text-primary"><?php echo e(number_format($order->total_amount / 100, 2)); ?> €</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="mt-5 pt-4 border-top text-center">
                <span class="fw-bold me-3">Statut de la commande :</span>
                <?php if($order->status->value === 'resolved'): ?>
                    <span class="badge bg-success rounded-pill px-5 py-3 fs-5 shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(ucfirst($order->status->value)); ?>

                    </span>
                <?php else: ?>
                    <span class="badge bg-warning rounded-pill px-5 py-3 fs-5 shadow-sm text-dark">
                        <i class="bi bi-hourglass-split me-2"></i> <?php echo e(ucfirst($order->status->value)); ?>

                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/dashboard/show_order.blade.php ENDPATH**/ ?>