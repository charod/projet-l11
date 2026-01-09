

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h1>Vérification d'identité (KYC)</h1>
    <hr>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    
    <?php if($kycVerification): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Statut de votre vérification</h5>
                <p>Statut actuel :
                    <?php if($kycVerification->status === 'pending'): ?>
                        <span class="badge bg-warning text-dark">En attente</span>
                    <?php elseif($kycVerification->status === 'in_review'): ?>
                        <span class="badge bg-info text-dark">En cours de vérification</span>
                    <?php elseif($kycVerification->status === 'verified'): ?>
                        <span class="badge bg-success">Vérifié</span>
                    <?php elseif($kycVerification->status === 'rejected'): ?>
                        <span class="badge bg-danger">Rejeté</span>
                    <?php endif; ?>
                </p>

                <?php if($kycVerification->status === 'rejected' && $kycVerification->rejection_reason): ?>
                    <div class="alert alert-danger mt-3">
                        <p class="mb-0"><strong>Raison du rejet :</strong> <?php echo e($kycVerification->rejection_reason); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if(!$kycVerification || $kycVerification->status === 'rejected'): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Soumettre vos documents manuellement</h5>
                <form action="<?php echo e(route('kyc.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label for="document_type" class="form-label">Type de document</label>
                        <select class="form-select <?php $__errorArgs = ['document_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="document_type" name="document_type">
                            <option value="cni" selected>Carte Nationale d'Identité (CNI)</option>
                            <option value="passport">Passeport</option>
                        </select>
                        <?php $__errorArgs = ['document_type'];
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

                    <div class="mb-3">
                        <label for="document_front" class="form-label">Recto du document</label>
                        <input class="form-control <?php $__errorArgs = ['document_front'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="file" id="document_front" name="document_front" required>
                        <?php $__errorArgs = ['document_front'];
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

                    <div class="mb-3" id="document_back_div">
                        <label for="document_back" class="form-label">Verso du document (si applicable)</label>
                        <input class="form-control <?php $__errorArgs = ['document_back'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="file" id="document_back" name="document_back">
                        <?php $__errorArgs = ['document_back'];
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

                    <div class="mb-3">
                        <label for="selfie_with_document" class="form-label">Selfie avec votre document</label>
                        <input class="form-control <?php $__errorArgs = ['selfie_with_document'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="file" id="selfie_with_document" name="selfie_with_document">
                        <?php $__errorArgs = ['selfie_with_document'];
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

                    <button type="submit" class="btn btn-primary mt-3">Soumettre les documents</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if(!$kycVerification || in_array($kycVerification->status, ['pending', 'rejected'])): ?>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Commencer la vérification Didit</h5>
                <p class="text-muted">Cliquez sur le workflow souhaité pour lancer la vérification Didit.</p>

                <a href="<?php echo e(route('kyc.start', ['type' => 'custom'])); ?>" class="btn btn-primary mb-2">KYC Standard</a>
                <a href="<?php echo e(route('kyc.start', ['type' => 'age'])); ?>" class="btn btn-secondary mb-2">Vérification de l'âge</a>
                <a href="<?php echo e(route('kyc.start', ['type' => 'biometric'])); ?>" class="btn btn-success mb-2">Authentification biométrique</a>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Votre vérification est déjà en cours ou terminée. Vous n’avez pas besoin de relancer les workflows.
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const documentType = document.getElementById('document_type');
    const documentBackDiv = document.getElementById('document_back_div');

    function toggleDocumentBack() {
        if (documentType.value === 'passport') {
            documentBackDiv.style.display = 'none';
        } else {
            documentBackDiv.style.display = 'block';
        }
    }

    documentType.addEventListener('change', toggleDocumentBack);
    toggleDocumentBack(); // initial check
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/profile/kyc.blade.php ENDPATH**/ ?>