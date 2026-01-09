

<?php $__env->startSection('title', 'Modifier le Profil'); ?>
<?php $__env->startSection('page-title', 'Modifier le Profil'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="mb-4 fw-bold text-gray-800">Paramètres du profil</h1>

            
            
            <form method="POST" action="<?php echo e(route('users.update', $user->id)); ?>" enctype="multipart/form-data" class="bg-white shadow-sm rounded-4 p-4 p-md-5 border">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="row mb-5 align-items-center bg-light p-4 rounded-4 mx-0">
                    <div class="col-auto">
                        <div class="position-relative">
                            <img id="avatar-preview" 
                                 class="rounded-circle border border-4 border-white shadow" 
                                 src="<?php echo e($user->avatar ? asset('storage/avatars/'.$user->avatar) : asset('img/undraw_profile.svg')); ?>" 
                                 alt="Avatar" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                            <label for="avatar" class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle shadow">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                        </div>
                    </div>
                    <div class="col mt-3 mt-md-0">
                        <h5 class="fw-bold mb-1">Photo de profil</h5>
                        <p class="text-muted small mb-3">Sélectionnez une image carrée de préférence (JPG, PNG, max 5 Mo).</p>
                        <input type="file" class="form-control form-control-sm <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               name="avatar" id="avatar" onchange="previewImage(event)" hidden>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('avatar').click()">
                            Parcourir les fichiers
                        </button>
                        <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-2"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="row g-4">
                    
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nom complet</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="name" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                        </div>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-semibold">Nom d'utilisateur</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-at text-muted"></i></span>
                            <input type="text" class="form-control <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="username" name="username" value="<?php echo e(old('username', $user->username)); ?>" required>
                        </div>
                        <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Adresse Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                        </div>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-telephone text-muted"></i></span>
                            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>">
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="order-2 order-md-1">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                            <i class="bi bi-check-circle me-2"></i>Mettre à jour le profil
                        </button>
                        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-link text-decoration-none text-muted">Annuler</a>
                    </div>
                    
                    <div class="order-1 order-md-2">
                        <button type="button" class="btn btn-outline-warning fw-bold py-2" data-bs-toggle="modal" data-bs-target="#confirmResetPasswordModal">
                            <i class="bi bi-shield-lock me-2"></i>Changer le mot de passe
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="confirmResetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning text-dark border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Action sécurisée</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-envelope-check text-warning" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bold">Envoyer un lien de reset ?</h4>
                <p class="text-muted px-4">
                    Par mesure de sécurité, nous allons envoyer un lien de modification de mot de passe à l'adresse suivante :<br>
                    <strong class="text-primary"><?php echo e($user->email); ?></strong>
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light px-4 border" data-bs-dismiss="modal">Annuler</button>
                <form method="POST" action="<?php echo e(route('users.sendPasswordReset', $user->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-warning px-4 fw-bold">
                        Confirmer et envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Preview de l'avatar en temps réel
     */
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('avatar-preview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    .rounded-4 { border-radius: 1rem !important; }
    .btn-primary { background-color: #4e73df; border-color: #4e73df; }
    .form-control:focus { border-color: #4e73df; box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1); }
    .input-group-text { border-right: none; }
    .input-group .form-control { border-left: none; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/users/edit.blade.php ENDPATH**/ ?>