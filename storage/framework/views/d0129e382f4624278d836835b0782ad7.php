

<?php $__env->startSection('title', 'Modifier le Profil'); ?>
<?php $__env->startSection('page-title', 'Modifier le Profil'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="h3 mb-4 fw-800 text-indigo-night">Paramètres du profil</h1>

            
            <form method="POST" action="<?php echo e(route('users.update', $user->id)); ?>" enctype="multipart/form-data" class="bg-white shadow-sm rounded-4 p-4 p-md-5 border-0">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="row mb-5 align-items-center bg-soft-indigo p-4 rounded-4 mx-0 border border-indigo-subtle">
                    <div class="col-auto">
                        <div class="position-relative shadow-sm rounded-circle">
                            <img id="avatar-preview" 
                                 class="rounded-circle border border-4 border-white object-fit-cover" 
                                 src="<?php echo e($user->avatar ? asset('storage/avatars/'.$user->avatar) : asset('img/undraw_profile.svg')); ?>" 
                                 alt="Avatar" 
                                 style="width: 120px; height: 120px;">
                            <label for="avatar" class="btn btn-primary-indigo btn-sm position-absolute bottom-0 end-0 rounded-circle shadow p-2">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                        </div>
                    </div>
                    <div class="col mt-3 mt-md-0">
                        <h5 class="fw-800 text-indigo-night mb-1">Photo de profil</h5>
                        <p class="text-muted small mb-3">Sera visible par les autres membres sur vos annonces.</p>
                        <input type="file" class="form-control" name="avatar" id="avatar" onchange="previewImage(event)" hidden>
                        <button type="button" class="btn btn-white btn-sm border fw-bold rounded-pill px-3 shadow-sm" onclick="document.getElementById('avatar').click()">
                            Changer l'image
                        </button>
                        <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-2 fw-bold"><i class="bi bi-exclamation-circle me-1"></i><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="row g-4">
                    
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">Nom complet</label>
                        <div class="input-group custom-input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['name'];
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
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">Nom d'utilisateur</label>
                        <div class="input-group custom-input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-at text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['username'];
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
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">Adresse Email</label>
                        <div class="input-group custom-input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['email'];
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
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">Téléphone</label>
                        <div class="input-group custom-input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0" id="phone" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>">
                        </div>
                    </div>
                    <div class="col-12 mt-4">
    <div class="profile-section-title">
        <i class="bi bi-geo-alt-fill me-2"></i>
        Adresse de domicile
    </div>
    <p class="text-muted small mb-3">
        Facultatif. Cette adresse pourra aussi être complétée au moment d’une commande.
    </p>
</div>

<div class="col-md-12">
    <label for="address_line1" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">
        Adresse
    </label>
    <div class="input-group custom-input-group">
        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-house text-muted"></i>
        </span>
        <input type="text"
               class="form-control border-start-0 ps-0 <?php $__errorArgs = ['address_line1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               id="address_line1"
               name="address_line1"
               value="<?php echo e(old('address_line1', $user->address_line1)); ?>"
               placeholder="12 rue de la Paix">
    </div>
    <?php $__errorArgs = ['address_line1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="col-md-12">
    <label for="address_line2" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">
        Complément d’adresse
    </label>
    <div class="input-group custom-input-group">
        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-building text-muted"></i>
        </span>
        <input type="text"
               class="form-control border-start-0 ps-0 <?php $__errorArgs = ['address_line2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               id="address_line2"
               name="address_line2"
               value="<?php echo e(old('address_line2', $user->address_line2)); ?>"
               placeholder="Appartement, bâtiment, étage...">
    </div>
    <?php $__errorArgs = ['address_line2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="col-md-4">
    <label for="postal_code" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">
        Code postal
    </label>
    <div class="input-group custom-input-group">
        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-mailbox text-muted"></i>
        </span>
        <input type="text"
               class="form-control border-start-0 ps-0 <?php $__errorArgs = ['postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               id="postal_code"
               name="postal_code"
               value="<?php echo e(old('postal_code', $user->postal_code)); ?>"
               placeholder="75001">
    </div>
    <?php $__errorArgs = ['postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="col-md-4">
    <label for="city_name" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">
        Ville
    </label>
    <div class="input-group custom-input-group">
        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-buildings text-muted"></i>
        </span>
        <input type="text"
               class="form-control border-start-0 ps-0 <?php $__errorArgs = ['city_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
               id="city_name"
               name="city_name"
               value="<?php echo e(old('city_name', $user->city_name)); ?>"
               placeholder="Paris">
    </div>
    <?php $__errorArgs = ['city_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="col-md-4">
    <label for="country_code" class="form-label fw-700 text-indigo-night small text-uppercase ls-1">
        Pays
    </label>
    <div class="input-group custom-input-group">
        <span class="input-group-text bg-white border-end-0">
            <i class="bi bi-globe2 text-muted"></i>
        </span>
        <select id="country_code"
                name="country_code"
                class="form-select border-start-0 ps-0 <?php $__errorArgs = ['country_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <option value="">Pays</option>
            <option value="FR" <?php echo e(old('country_code', $user->country_code) === 'FR' ? 'selected' : ''); ?>>France</option>
            <option value="BE" <?php echo e(old('country_code', $user->country_code) === 'BE' ? 'selected' : ''); ?>>Belgique</option>
            <option value="LU" <?php echo e(old('country_code', $user->country_code) === 'LU' ? 'selected' : ''); ?>>Luxembourg</option>
            <option value="ES" <?php echo e(old('country_code', $user->country_code) === 'ES' ? 'selected' : ''); ?>>Espagne</option>
        </select>
    </div>
    <?php $__errorArgs = ['country_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mt-1 fw-bold"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
                </div>

                <hr class="my-5 opacity-50">

                
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="order-2 order-md-1">
                        <button type="submit" class="btn btn-primary-indigo px-5 py-3 fw-bold shadow-sm rounded-pill">
                            Enregistrer les modifications
                        </button>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-link text-decoration-none text-muted fw-600 ms-2">Annuler</a>
                    </div>
                    
                    <div class="order-1 order-md-2">
                        <button type="button" class="btn btn-soft-warning fw-bold py-2 rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#confirmResetPasswordModal">
                            <i class="bi bi-shield-lock me-2"></i>Sécurité du compte
                        </button>
                    </div>
                </div>
            </form>

            
            <?php if(Auth::user()->subscribed('ads_subscription')): ?>
                <div class="card border-0 shadow-sm rounded-4 bg-indigo-night text-white mt-4 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-soft-indigo p-3 rounded-circle me-3">
                                    <i class="bi bi-credit-card-2-front text-white fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="fw-800 mb-0">Gestion de l'abonnement</h6>
                                    <p class="text-indigo-subtle small mb-0">Le renouvellement automatique est activé.</p>
                                </div>
                            </div>
                            <form action="<?php echo e(route('ads.stop')); ?>" method="POST" onsubmit="return confirm('Arrêter le renouvellement automatique ?')">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-4 fw-bold border-2">
                                    Désactiver l'auto-renouvellement
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="modal fade" id="confirmResetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body text-center py-5">
                <div class="mb-4 d-inline-block bg-soft-warning p-4 rounded-circle">
                    <i class="bi bi-shield-lock-fill text-warning" style="font-size: 3rem;"></i>
                </div>
                <h4 class="fw-800 text-indigo-night mb-3">Changer le mot de passe ?</h4>
                <p class="text-muted px-4 mb-4">
                    Par sécurité, nous vous enverrons un lien sécurisé sur :<br>
                    <strong class="text-primary-indigo"><?php echo e($user->email); ?></strong>
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-bold border" data-bs-dismiss="modal">Annuler</button>
                    <form method="POST" action="<?php echo e(route('users.sendPasswordReset', $user->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-warning px-4 rounded-pill fw-bold text-dark">
                            Envoyer le lien
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
    .fw-700 { font-weight: 700; }
    .ls-1 { letter-spacing: 0.5px; }
    .text-indigo-subtle { color: #c7d2fe; }
    .bg-indigo-subtle { background-color: #e0e7ff; }
    .border-indigo-subtle { border-color: #c7d2fe !important; }

    /* Custom Inputs */
    .custom-input-group .form-control {
        border-radius: 0 12px 12px 0;
        background-color: #fcfdfe;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
    .custom-input-group .input-group-text {
        border-radius: 12px 0 0 12px;
        background-color: #fcfdfe;
    }

    /* Soft Warning Button */
    .btn-soft-warning {
        background-color: rgba(245, 158, 11, 0.1);
        color: #d97706;
        border: none;
    }
    .btn-soft-warning:hover {
        background-color: #f59e0b;
        color: white;
    }

    /* White button for actions */
    .btn-white {
        background-color: white;
        color: #1e1b4b;
    }
    .profile-section-title {
    display: inline-flex;
    align-items: center;
    padding: 10px 14px;
    border-radius: 999px;
    background: #eef2ff;
    color: #4f46e5;
    font-weight: 800;
    font-size: .9rem;
}
</style>
<script>
    /**
     * Preview de l'avatar en temps réel
     */
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('avatar-preview');
        
        // Vérifie si un fichier a été sélectionné
        if (input.files && input.files[0]) {
            const file = input.files[0];

            // Petite validation côté client pour le type de fichier
            if (!file.type.match('image.*')) {
                alert("Veuillez sélectionner une image valide (JPG, PNG, etc.)");
                input.value = ''; // Réinitialise l'input
                return;
            }

            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Applique la source à l'image de preview
                preview.src = e.target.result;
                
                // Ajoute une petite animation de flash pour confirmer le changement
                preview.style.opacity = '0';
                setTimeout(() => {
                    preview.style.transition = 'opacity 0.5s';
                    preview.style.opacity = '1';
                }, 50);
            }
            
            reader.readAsDataURL(file);
        }
    }
</script>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/users/edit.blade.php ENDPATH**/ ?>