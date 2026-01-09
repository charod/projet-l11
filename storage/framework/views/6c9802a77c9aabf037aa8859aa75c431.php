

<?php $__env->startSection('content'); ?>
<div class="container py-5">

    <!-- Badge DON GRATUIT -->
    <div class="position-relative">
        <div class="position-absolute top-0 start-0 m-4 z-3">
            <span class="badge bg-danger fs-4 px-5 py-3 rounded-pill shadow-lg animate__animated animate__pulse animate__infinite">
                <i class="bi bi-gift-fill me-2"></i>
                DON GRATUIT
            </span>
        </div>
    </div>

    <!-- Photo principale -->
    <div class="row mb-5">
        <div class="col-12">
            <?php if($donation->photos->count() > 0): ?>
                <?php if($donation->photos->count() > 1): ?>
                    <div id="donationCarousel" class="carousel slide rounded-4 shadow-lg" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4">
                            <?php $__currentLoopData = $donation->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-item <?php echo e($i === 0 ? 'active' : ''); ?>">
                                    <img src="<?php echo e($photo->url); ?>" 
                                         class="d-block w-100 rounded-4" 
                                         style="max-height: 580px; object-fit: cover;"
                                         alt="<?php echo e($donation->name); ?>">
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <button class="carousel-control-prev" data-bs-target="#donationCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" data-bs-target="#donationCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                <?php else: ?>
                    <img src="<?php echo e($donation->photos->first()->url); ?>" 
                         class="img-fluid rounded-4 shadow-lg" 
                         style="max-height: 580px; object-fit: cover;"
                         alt="<?php echo e($donation->name); ?>">
                <?php endif; ?>
            <?php else: ?>
                <div class="bg-light d-flex align-items-center justify-content-center rounded-4 shadow" style="height: 450px;">
                    <i class="bi bi-gift fs-1 text-danger opacity-25"></i>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="row g-5">
        <!-- Infos don -->
        <div class="col-lg-8">
            <h1 class="display-5 fw-bold text-primary mb-4"><?php echo e($donation->name); ?></h1>

            <div class="d-flex flex-wrap gap-3 align-items-center mb-5">
                <span class="badge bg-danger fs-4 px-4 py-3 rounded-pill">
                    <i class="bi bi-gift-fill me-2"></i> DON GRATUIT
                </span>
                <?php if($donation->city): ?>
                    <span class="badge bg-info text-dark fs-6 px-3 py-2">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        <?php echo e($donation->city->name); ?>

                    </span>
                <?php endif; ?>
                <span class="badge bg-secondary fs-6 px-3 py-2">
                    <?php echo e($donation->category->name); ?>

                </span>
            </div>

            <!-- Description -->
            <div class="bg-white p-5 rounded-4 shadow-sm mb-5">
                <p class="lead text-dark lh-lg" style="white-space: pre-wrap;">
                    <?php echo e($donation->description); ?>

                </p>
            </div>

            <!-- Bouton contact -->
        <div class="text-center text-md-start">
    <?php if(auth()->guard()->check()): ?>
        <?php if(Auth::id() !== $donation->user_id): ?>
            <?php if($existingConversation ?? false): ?>
                
                <a href="<?php echo e(route('messages.showDonation', $existingConversation->id)); ?>" 
                   class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                    <i class="bi bi-chat-left-text-fill me-2"></i>
                    Reprendre la conversation
                </a>
            <?php else: ?>
                
                <button class="btn btn-success btn-lg px-5 rounded-pill shadow-lg"
                        data-bs-toggle="modal" 
                        data-bs-target="#contactDonationModal">
                    <i class="bi bi-envelope-plus me-2"></i>
                    Je suis intéressé !
                </button>
            <?php endif; ?>
        <?php else: ?>
            
            <button class="btn btn-secondary btn-lg px-5 rounded-pill" disabled>
                C'est votre don
            </button>
        <?php endif; ?>
    <?php else: ?>
        
        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
            <i class="bi bi-person-fill me-2"></i>
            Se connecter pour contacter
        </a>
    <?php endif; ?>
</div>
        </div>

<div class="modal fade" id="contactDonationModal" tabindex="-1" aria-labelledby="contactDonationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="contactDonationModalLabel">
                    <i class="bi bi-gift-fill me-2"></i> Contacter pour le Don : <?php echo e($donation->name); ?>

                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?php echo e(route('messages.donation_store', $donation->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                
                
                <input type="hidden" name="donation_id" value="<?php echo e($donation->id); ?>">
                <input type="hidden" name="recipient_id" value="<?php echo e($donation->user_id); ?>">
                
                <div class="modal-body">
                    <p class="text-muted">Envoyez un premier message au donneur pour exprimer votre intérêt et demander les détails du retrait.</p>
                    
                    <div class="mb-3">
                        <label for="initial_message" class="form-label">Votre message</label>
                        <textarea class="form-control <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="initial_message" name="content" rows="4" 
                                     required minlength="10" placeholder="Bonjour, je suis intéressé par votre don. Est-ce toujours disponible ? Où peut-on organiser le retrait ?"><?php echo e(old('content')); ?></textarea>
                        
                        
                        <?php $__errorArgs = ['donation_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                         <?php $__errorArgs = ['recipient_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        
                        
                        <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="attachment_path" class="form-label">Pièce jointe (Max 5MB)</label>
                        <input type="file" class="form-control <?php $__errorArgs = ['attachment_path'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="attachment_path" name="attachment_path">
                         <?php $__errorArgs = ['attachment_path'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send-fill me-1"></i> Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
        <!-- Profil donneur + Autres annonces -->
        <div class="col-lg-4">
            <!-- Profil -->
            <div class="card border-0 shadow rounded-4 p-4 mb-4 bg-white">
                <div class="text-center">
                    <div class="avatar-circle bg-danger text-white mx-auto mb-3 shadow-lg" 
                         style="width: 90px; height: 90px; font-size: 2.5rem;">
                        <?php echo e(substr($donation->user->name, 0, 1)); ?>

                    </div>
                    <h4 class="fw-bold text-danger"><?php echo e($donation->user->name); ?></h4>
                    <small class="text-muted">
                        Membre depuis <?php echo e($donation->user->created_at->format('M Y')); ?>

                    </small>

                    <?php if($donation->telephone || $donation->email): ?>
                        <div class="mt-4">
                            <button class="btn btn-outline-danger rounded-pill px-5" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#contactDonor">
                                <i class="bi bi-telephone me-2"></i> Contacter
                            </button>
                            <div class="collapse mt-3" id="contactDonor">
                                <?php if($donation->telephone): ?>
                                    <p class="mb-2 text-danger">
                                        <i class="bi bi-telephone"></i>
                                        <a href="tel:<?php echo e($donation->telephone); ?>" class="text-danger fw-bold">
                                            <?php echo e($donation->telephone); ?>

                                        </a>
                                    </p>
                                <?php endif; ?>
                                <?php if($donation->email): ?>
                                    <p class="mb-0 text-danger">
                                        <i class="bi bi-envelope"></i>
                                        <a href="mailto:<?php echo e($donation->email); ?>" class="text-danger fw-bold">
                                            <?php echo e($donation->email); ?>

                                        </a>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Autres annonces du donneur -->
            <?php if(isset($otherDonations) && $otherDonations->count() > 0): ?>
                <div class="card border-0 shadow rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-danger mb-4">
                        <i class="bi bi-gift me-2"></i>
                        Autres dons de <?php echo e($donation->user->name); ?>

                    </h5>
                    <div class="row g-3">
                        <?php $__currentLoopData = $otherDonations->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-6">
                                <a href="<?php echo e(route('donations.show', $other)); ?>" class="text-decoration-none">
                                    <div class="bg-light rounded-3 p-3 text-center hover-lift">
                                        <?php if($other->photos->first()): ?>
                                            <img src="<?php echo e($other->photos->first()->url); ?>" 
                                                 class="img-fluid rounded mb-2" 
                                                 style="height: 80px; object-fit: cover;">
                                        <?php endif; ?>
                                        <p class="small mb-0 text-dark fw-bold">
                                            <?php echo e(Str::limit($other->name, 30)); ?>

                                        </p>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Partage + Localisation -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-gradient text-white text-center py-4" 
                     style="background: linear-gradient(135deg, #dc3545, #c82333);">
                    <h4 class="mb-0 fw-bold">
                        <i class="bi bi-share-fill me-3"></i>
                        Partager & Localisation
                    </h4>
                </div>

                <div class="card-body p-5 bg-light">
                    <div class="row g-5 text-center">

                        <!-- Partage -->
                        <div class="col-md-6">
                            <h5 class="fw-bold text-danger mb-4">
                                <i class="bi bi-share-fill me-2"></i>Partager ce don
                            </h5>
                            <div class="d-flex justify-content-center gap-4">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>"
                                   class="btn btn-primary rounded-circle p-4 shadow-sm" target="_blank">
                                    <i class="bi bi-facebook fs-3"></i>
                                </a>
                                <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode('DON GRATUIT : ' . $donation->name . ' → ' . url()->current())); ?>"
                                   class="btn btn-success rounded-circle p-4 shadow-sm" target="_blank">
                                    <i class="bi bi-whatsapp fs-3"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(url()->current())); ?>&text=<?php echo e(urlencode('DON GRATUIT : ' . $donation->name)); ?>"
                                   class="btn btn-info text-white rounded-circle p-4 shadow-sm" target="_blank">
                                    <i class="bi bi-twitter fs-3"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Localisation -->
                     
    
     <?php if($donation->city && $donation->city->latitude && $donation->city->longitude): ?>
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pin-map-fill me-2"></i>Localisation</h5>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: 350px; width: 100%; border-radius: 0 0 0.75rem 0.75rem;"></div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton signaler -->
    <div class="text-center mt-5">
        <?php if(auth()->guard()->check()): ?>
            <?php if(Auth::id() !== $donation->user_id): ?>
                <button class="btn btn-outline-danger btn-lg rounded-pill px-5 shadow-sm">
                    <i class="bi bi-flag-fill me-2"></i> Signaler ce don
                </button>
            <?php endif; ?>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-danger btn-lg rounded-pill">
                Se connecter pour signaler
            </a>
        <?php endif; ?>
    </div>
</div>


<?php if($donation->city?->latitude && $donation->city?->longitude): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('map').setView([<?php echo e($donation->city->latitude); ?>, <?php echo e($donation->city->longitude); ?>], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([<?php echo e($donation->city->latitude); ?>, <?php echo e($donation->city->longitude); ?>])
        .addTo(map)
        .bindPopup('<strong><?php echo e($donation->city->name); ?></strong>')
        .openPopup();
});
</script>
<?php endif; ?>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('contactDonationForm');
        const modal = document.getElementById('contactDonationModal');
        const alertContainer = document.querySelector('.container.py-5'); // Conteneur où afficher l'alerte
        
        // 1. Assurez-vous que la carte Leaflet est initialisée (votre code est déjà correct)
        <?php if($donation->city?->latitude && $donation->city?->longitude): ?>
            const map = L.map('map').setView([<?php echo e($donation->city->latitude); ?>, <?php echo e($donation->city->longitude); ?>], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            L.marker([<?php echo e($donation->city->latitude); ?>, <?php echo e($donation->city->longitude); ?>])
                .addTo(map)
                .bindPopup('<strong><?php echo e($donation->city->name); ?></strong>')
                .openPopup();
        <?php endif; ?>

        // 2. Gestion de l'envoi du formulaire via AJAX
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault(); // Empêche l'envoi de formulaire par défaut
                
                const formData = new FormData(form);
                const submitButton = form.querySelector('button[type="submit"]');

                // Désactiver le bouton pendant l'envoi
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Envoi...';

                // Nettoyer les messages d'erreur précédents
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                form.querySelectorAll('.text-danger.mt-1').forEach(el => el.remove());

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json', // S'assurer que le serveur répond en JSON
                        // Laravel gère souvent le CSRF via FormData, mais on le laisse ici pour être sûr:
                        // 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                    }
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(({ status, body }) => {
                    // Réactiver le bouton
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="bi bi-send-fill me-1"></i> Envoyer le message';

                    if (status === 200 || status === 201) {
                        // 3. SUCCÈS : Fermer la modale et afficher l'alerte
                        const modalInstance = bootstrap.Modal.getInstance(modal);
                        if (modalInstance) {
                            modalInstance.hide();
                        }
                        
                        // Créer l'alerte de succès
                        const successAlert = `
                            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                <strong>Message envoyé !</strong> Votre message a été envoyé au donneur. Vous pouvez reprendre la discussion dans votre espace messages.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `;
                        
                        // Injecter l'alerte dans le conteneur (au début du conteneur principal)
                        alertContainer.insertAdjacentHTML('afterbegin', successAlert);
                        
                        // Optionnel : Réinitialiser le formulaire
                        form.reset(); 
                        
                        // Optionnel : Rediriger l'utilisateur vers la conversation (pour les conversations suivantes)
                        // window.location.href = body.conversation_url; // Si votre JSON renvoie l'URL
                        
                    } else if (status === 422 && body.errors) {
                        // 4. ERREUR DE VALIDATION : Afficher les erreurs sous les champs
                        Object.keys(body.errors).forEach(key => {
                            const input = form.querySelector(`[name="${key}"]`);
                            if (input) {
                                input.classList.add('is-invalid');
                                const errorDiv = document.createElement('div');
                                errorDiv.classList.add('text-danger', 'mt-1');
                                errorDiv.textContent = body.errors[key][0];
                                input.after(errorDiv);
                            }
                        });
                        
                        // S'assurer que la modale reste ouverte en cas d'erreur de validation
                        
                    } else {
                        // 5. AUTRES ERREURS (500, etc.) : Afficher une alerte générique
                        alert(`Erreur lors de l'envoi: ${body.error || 'Veuillez vérifier les logs serveur.'}`);
                    }
                })
                .catch(error => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="bi bi-send-fill me-1"></i> Envoyer le message';
                    console.error('Erreur Fetch:', error);
                    alert("Une erreur de communication est survenue. Veuillez réessayer.");
                });
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/donations/show.blade.php ENDPATH**/ ?>