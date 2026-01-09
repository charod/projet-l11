



<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0"><i class="bi bi-calendar-plus me-2"></i> Planification du Rendez-vous de Remise</h4>
                </div>
                
                <div class="card-body p-4">
                    
                    
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <p class="lead">
                        Veuillez proposer une date et heure pour la remise en main propre de l'article **<?php echo e($article->name); ?>** (#<?php echo e($article->id); ?>).
                    </p>
                    
                    
                    <div class="alert alert-info small p-3 mb-4">
                        <h6 class="text-info"><i class="bi bi-geo-alt-fill me-1"></i> Lieu de Remise (Adresse de l'Acheteur)</h6>
                        <address class="mb-0">
                            <?php echo e($shipping->shipping_address ?? 'Non spécifié'); ?><br>
                            <?php echo e($shipping->shipping_postal_code ?? 'N/A'); ?> <?php echo e($shipping->shipping_city ?? 'N/A'); ?><br>
                            <?php echo e($shipping->shipping_country ?? 'N/A'); ?>

                        </address>
                        <hr class="my-2">
                        <small class="text-muted">Il s'agit de l'adresse renseignée par l'acheteur lors de la commande.</small>
                    </div>

                    
                    <form method="POST" id="schedule-form" action="<?php echo e(route('shipping.schedule.store', $shipping->id)); ?>">
                        <?php echo csrf_field(); ?>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">Date du rendez-vous <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="appointment_date" 
                                       id="appointment_date" 
                                       class="form-control <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       required 
                                       
                                       min="<?php echo e(now()->format('Y-m-d')); ?>"
                                       value="<?php echo e(old('appointment_date')); ?>">
                                
                                <?php $__errorArgs = ['appointment_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="appointment_time" class="form-label">Heure du rendez-vous <span class="text-danger">*</span></label>
                                <input type="time" 
                                       name="appointment_time" 
                                       id="appointment_time" 
                                       class="form-control <?php $__errorArgs = ['appointment_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       required
                                       value="<?php echo e(old('appointment_time')); ?>">

                                <?php $__errorArgs = ['appointment_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?php echo e(route('user.sold.items')); ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Annuler et revenir
                            </a>
                            <button type="submit" id="submit-button" class="btn btn-success">
                                <i class="bi bi-send me-2"></i> Proposer le Créneau à l'acheteur
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('schedule-form');
        const submitButton = document.getElementById('submit-button');
        
        if (form && submitButton) {
            form.addEventListener('submit', function() {
                // Désactiver le bouton et changer le texte pour éviter les doubles soumissions
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi en cours...';
            });
        }

        // Optionnel : S'assurer que la date minimum est respectée même si le navigateur la gère
        const dateInput = document.getElementById('appointment_date');
        const today = new Date().toISOString().split('T')[0];
        if (dateInput) {
            dateInput.setAttribute('min', today);
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/shippings/schedule_handover.blade.php ENDPATH**/ ?>