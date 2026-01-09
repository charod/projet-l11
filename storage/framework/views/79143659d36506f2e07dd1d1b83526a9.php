

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Sécurité du compte</h5>
        </div>
        <div class="card-body">
            <h6 class="fw-bold">Authentification à deux facteurs (2FA)</h6>
            <p>
                L’authentification à deux facteurs ajoute une couche de sécurité supplémentaire 
                à votre compte en vous demandant un code unique en plus de votre mot de passe.
            </p>

            <?php if(auth()->user()->two_factor_secret): ?>
                
                <div class="alert alert-success">
                    ✅ 2FA activée
                </div>

                
                <div class="mb-3">
                    <p>Scannez ce QR Code avec Google Authenticator :</p>
                    <?php echo auth()->user()->twoFactorQrCodeSvg(); ?>

                </div>

                
                <div class="mb-3">
                    <p><strong>Codes de récupération :</strong></p>
                    <ul>
                        <?php $__currentLoopData = json_decode(decrypt(auth()->user()->two_factor_recovery_codes), true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><code><?php echo e($code); ?></code></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                <form method="POST" action="<?php echo e(route('two-factor.disable')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-shield-x me-2"></i> Désactiver 2FA
                    </button>
                </form>
            <?php else: ?>
                
                <div class="alert alert-warning">
                    ⚠️ 2FA non activée
                </div>

                <form method="POST" action="<?php echo e(route('two-factor.enable')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-shield-check me-2"></i> Activer 2FA
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/profile/security.blade.php ENDPATH**/ ?>