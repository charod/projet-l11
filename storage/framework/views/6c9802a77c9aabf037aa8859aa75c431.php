<?php $__env->startSection('meta_title', $donation->name . " - Don sur L'OkazDuCoin"); ?>
<?php $__env->startSection('meta_description', \Illuminate\Support\Str::limit(strip_tags($donation->description), 160)); ?>
<?php $__env->startSection('meta_image', $donation->photos->first()?->url ?? url('assets/images/1.png')); ?>
<?php $__env->startSection('meta_url', route('donations.show', $donation)); ?>
<?php $__env->startSection('content'); ?>

<?php
    $isUnavailable = in_array($donation->status, ['given', 'completed', 'retired']);

    $existingConversation = Auth::check()
        ? App\Models\Conversation::where('donation_id', $donation->id)
            ->where(fn($q) => $q
                ->where('user_one_id', Auth::id())->where('user_two_id', $donation->user_id)
                ->orWhere('user_one_id', $donation->user_id)->where('user_two_id', Auth::id())
            )->first()
        : null;

    $currentUserPendingReservation = Auth::check() && Auth::id() !== $donation->user_id
        ? \App\Models\DonationReservationsRequest::where('donation_id', $donation->id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->latest('requested_at')
            ->first()
        : null;

    $pendingReservationExpiresAtMs = $currentUserPendingReservation?->requested_at
        ? $currentUserPendingReservation->requested_at->copy()->addHours(24)->timestamp * 1000
        : null;

    $ownerPendingRequests = Auth::check() && Auth::id() === $donation->user_id
        ? \App\Models\DonationReservationsRequest::with('user')
            ->where('donation_id', $donation->id)
            ->where('status', 'pending')
            ->latest('requested_at')
            ->get()
        : collect();
?>


<div class="show-hero">

    
    <div class="show-gallery">

        <div class="show-main-img-wrap" id="mainImgWrap">
            <?php if($donation->photos->count() > 0): ?>
                <img src="<?php echo e($donation->photos->first()->url); ?>"
                     id="mainImg"
                     class="show-main-img"
                     alt="<?php echo e($donation->name); ?>"
                     onclick="openLightbox(this.src)">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100 bg-light flex-column gap-2">
                    <i class="bi bi-gift fs-1 text-muted opacity-50"></i>
                    <span class="text-muted small">Aucune photo disponible</span>
                </div>
            <?php endif; ?>

            
            <?php if($isUnavailable): ?>
                <span class="show-status-badge">
                    <i class="bi bi-check-circle-fill me-1"></i>Don terminé
                </span>
            <?php endif; ?>

            
            <span class="show-gratuit-badge">
                <i class="bi bi-gift-fill me-1"></i>Gratuit
            </span>

            
            <?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('donations.favorite', $donation)); ?>"
                      method="POST" class="show-fav-btn favorite-form">
                    <?php echo csrf_field(); ?>
                    <?php $isFav = auth()->user()->favoriteDonations->contains($donation); ?>
                    <button type="submit" class="btn-fav-circle">
                        <i class="bi <?php echo e($isFav ? 'bi-heart-fill text-danger' : 'bi-heart'); ?>"></i>
                    </button>
                </form>
            <?php endif; ?>

            <div class="show-zoom-hint"><i class="bi bi-arrows-fullscreen me-1"></i>Agrandir</div>
        </div>

        
        <?php if($donation->photos->count() > 1): ?>
            <div class="show-thumbnails">
                <?php $__currentLoopData = $donation->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e($photo->url); ?>"
                         class="show-thumb <?php echo e($i === 0 ? 'active' : ''); ?>"
                         onclick="switchMainImg(this)"
                         alt="Photo <?php echo e($i+1); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="show-info">

        
        <a href="<?php echo e(route('users.select', $donation->user->id)); ?>" class="show-seller-row">
            <div class="show-seller-avatar">
                <?php if($donation->user->avatar): ?>
                    <img src="<?php echo e(asset('storage/avatars/'.$donation->user->avatar)); ?>"
                         alt="<?php echo e($donation->user->name); ?>" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span><?php echo e(substr($donation->user->name,0,1)); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <div class="show-seller-name">
                    <?php echo e($donation->user->name); ?>

                    <?php if($donation->user->is_kyc_verified): ?>
                        <i class="bi bi-patch-check-fill text-info ms-1"></i>
                    <?php endif; ?>
                </div>
                <div class="show-seller-since">Membre depuis <?php echo e($donation->user->created_at->format('M Y')); ?></div>
            </div>
            <i class="bi bi-chevron-right ms-auto text-muted"></i>
        </a>

        
        <h1 class="show-title"><?php echo e($donation->name); ?></h1>

        
        <div class="show-price-row">
            <span class="show-price-don">
                <i class="bi bi-gift-fill me-2"></i>Don Gratuit
            </span>
            <?php if($donation->city): ?>
                <span class="show-city">
                    <i class="bi bi-geo-alt me-1"></i><?php echo e($donation->city->name); ?>

                    <?php if($donation->city->postal_code): ?> (<?php echo e($donation->city->postal_code); ?>) <?php endif; ?>
                </span>
            <?php endif; ?>
        </div>

        
        <div class="show-badges">
            <span class="show-badge show-badge-cat">
                <i class="bi bi-tag me-1"></i><?php echo e($donation->category->name); ?>

            </span>
            <?php if($donation->condition): ?>
                <span class="show-badge show-badge-condition">
                    <i class="bi bi-stars me-1"></i><?php echo e(ucfirst($donation->condition)); ?>

                </span>
            <?php endif; ?>
            <span class="show-badge show-badge-date">
                <i class="bi bi-clock me-1"></i><?php echo e($donation->created_at->diffForHumans()); ?>

            </span>
        </div>

        
        <div class="show-cta">
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::id() !== $donation->user_id): ?>
                    <?php if($existingConversation): ?>
                        <a href="<?php echo e(route('messages.show_donation', $existingConversation->id)); ?>"
                           class="btn-cta-primary">
                            <i class="bi bi-chat-left-text-fill me-2"></i>Reprendre la conversation
                        </a>
                    <?php elseif($currentUserPendingReservation): ?>
                        <div class="show-owner-notice">
                            <i class="bi bi-hourglass-split me-2"></i>
                            Demande en attente
                            <?php if($pendingReservationExpiresAtMs): ?>
                                <div class="small text-muted mt-1">
                                    Temps restant :
                                    <span id="pendingReservationCountdown"
                                          data-expires-at="<?php echo e($pendingReservationExpiresAtMs); ?>">--:--:--</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <button class="btn-cta-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#contactDonationModal">
                            <i class="bi bi-hand-thumbs-up me-2"></i>Je suis intéressé !
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="show-owner-notice">
                        <i class="bi bi-info-circle me-2"></i>C'est votre don.
                    </div>
                    <?php if($ownerPendingRequests->isNotEmpty()): ?>
                        <div class="owner-pending-list mt-2">
                            <div class="owner-pending-title">
                                <i class="bi bi-hourglass-split me-1"></i>
                                <?php echo e($ownerPendingRequests->count()); ?> demande(s) en attente
                            </div>
                            <?php $__currentLoopData = $ownerPendingRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pendingRequest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $expiresAtMs = $pendingRequest->requested_at
                                        ? $pendingRequest->requested_at->copy()->addHours(24)->timestamp * 1000
                                        : null;
                                ?>
                                <div class="owner-pending-item">
                                    <span class="owner-pending-user"><?php echo e($pendingRequest->user->name ?? 'Utilisateur'); ?></span>
                                    <span class="owner-pending-timer"
                                          data-expires-at="<?php echo e($expiresAtMs); ?>">
                                        --:--:--
                                    </span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn-cta-primary">
                    <i class="bi bi-lock me-2"></i>Connectez-vous pour contacter
                </a>
            <?php endif; ?>
        </div>

        
        <div class="show-share">
            <span class="show-share-label">Partager :</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>"
               target="_blank" class="show-share-btn" style="background:#1877F2">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode($donation->name.' - '.url()->current())); ?>"
               target="_blank" class="show-share-btn" style="background:#25D366">
                <i class="bi bi-whatsapp"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(url()->current())); ?>&text=<?php echo e(urlencode($donation->name)); ?>"
               target="_blank" class="show-share-btn" style="background:#000">
                <i class="bi bi-twitter-x"></i>
            </a>
            <button onclick="copyLink()" class="show-share-btn" style="background:#1e1b4b">
                <i class="bi bi-link-45deg"></i>
            </button>
        </div>

    </div>
</div>


<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-file-text me-2"></i>Description</h2>
    <div class="show-description">
        <?php echo nl2br(e($donation->description)); ?>

        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
            <strong class="text-success">Don gratuit</strong>
            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?php echo e($donation->city->name ?? 'Ville inconnue'); ?></small>
        </div>
    </div>
</div>


<?php if($donation->city && $donation->city->latitude && $donation->city->longitude): ?>
<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-map me-2"></i>Localisation</h2>
    <div class="show-map-wrap">
        <div id="map"></div>
    </div>
</div>
<?php endif; ?>


<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-shield-check me-2"></i>Profil Donneur</h2>
    <div class="show-seller-card">
        <a href="<?php echo e(route('users.select', $donation->user->id)); ?>" class="show-seller-full">
            <div class="show-seller-avatar-lg">
                <?php if($donation->user->avatar): ?>
                    <img src="<?php echo e(asset('storage/avatars/'.$donation->user->avatar)); ?>"
                         alt="<?php echo e($donation->user->name); ?>" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span><?php echo e(substr($donation->user->name,0,1)); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <div class="show-seller-name-lg">
                    <?php echo e($donation->user->name); ?>

                    <?php if($donation->user->is_kyc_verified): ?>
                        <i class="bi bi-patch-check-fill text-info ms-1"></i>
                    <?php endif; ?>
                </div>
                <div class="show-seller-since">Membre depuis <?php echo e($donation->user->created_at->format('M Y')); ?></div>
            </div>
        </a>

        <?php if($donation->telephone || $donation->email): ?>
            <div class="show-contact-collapse">
                <button class="btn-cta-outline w-100" data-bs-toggle="collapse"
                        data-bs-target="#contactCollapse">
                    <i class="bi bi-telephone-outbound me-2"></i>Afficher les contacts
                </button>
                <div class="collapse mt-3" id="contactCollapse">
                    <?php if($donation->telephone): ?>
                        <a href="tel:<?php echo e($donation->telephone); ?>" class="show-contact-link">
                            <i class="bi bi-telephone-fill me-2"></i><?php echo e($donation->telephone); ?>

                        </a>
                    <?php endif; ?>
                    <?php if($donation->email): ?>
                        <a href="mailto:<?php echo e($donation->email); ?>" class="show-contact-link small text-muted">
                            <i class="bi bi-envelope-fill me-2"></i><?php echo e($donation->email); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if(isset($otherDonations) && $otherDonations->count() > 0): ?>
        <h3 class="show-subsection-title mt-4">Autres dons de <?php echo e($donation->user->name); ?></h3>
        <div class="show-hscroll">
            <?php $__currentLoopData = $otherDonations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $od): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('donations.show', $od)); ?>" class="show-hcard">
                    <div class="show-hcard-img">
                        <img src="<?php echo e($od->photos->first()->url ?? asset('images/default-image.jpg')); ?>"
                             alt="<?php echo e($od->name); ?>">
                        <span class="show-hcard-badge-don">
                            <i class="bi bi-gift me-1"></i>Gratuit
                        </span>
                    </div>
                    <div class="show-hcard-body">
                        <div class="show-hcard-name"><?php echo e($od->name); ?></div>
                        <div class="show-hcard-city">
                            <i class="bi bi-geo-alt me-1"></i><?php echo e($od->city->name ?? ''); ?>

                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>


<div class="show-section show-actions-bottom">
    <a href="<?php echo e(route('donations.index')); ?>" class="btn-cta-outline">
        <i class="bi bi-arrow-left me-2"></i>Retour aux dons
    </a>
    <?php if(auth()->guard()->check()): ?>
        <?php if(Auth::id() !== $donation->user_id): ?>
            <button class="btn-report" data-bs-toggle="modal" data-bs-target="#reportDonationModal">
                <i class="bi bi-exclamation-triangle me-2"></i>Signaler
            </button>
        <?php endif; ?>
    <?php endif; ?>
</div>


<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close"><i class="bi bi-x-lg"></i></button>
    <img id="lightboxImg" src="" alt="Image agrandie" onclick="event.stopPropagation()">
</div>




<div class="modal fade" id="contactDonationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('messages.donation_store', $donation->id)); ?>"
                  method="POST" enctype="multipart/form-data" id="contactDonationForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="donation_id" value="<?php echo e($donation->id); ?>">
                <input type="hidden" name="recipient_id" value="<?php echo e($donation->user_id); ?>">

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-chat-right-heart-fill me-2" style="color:#06b6d4"></i>
                        Contacter pour : <?php echo e(Str::limit($donation->name, 25)); ?>

                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="alert alert-light border-0 rounded-3 mb-3 small">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Présentez-vous et proposez vos disponibilités pour le retrait.
                    </div>

                    <textarea class="form-control border-2 bg-light shadow-none mb-3 rounded-3"
                              name="content" id="initial_message" rows="5" required minlength="10"
                              placeholder="Bonjour, votre don m'intéresse ! Est-il toujours disponible ?"><?php echo e(old('content')); ?></textarea>

                    <div class="input-group">
                        <label class="input-group-text bg-white border-2 border-end-0">
                            <i class="bi bi-paperclip text-muted"></i>
                        </label>
                        <input class="form-control border-2 border-start-0 bg-white shadow-none"
                               type="file" name="attachment_files[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                    </div>
                    <div class="form-text small mt-1">Max 5MB (JPG, PNG, PDF)</div>

                    <div id="contact-error" class="alert alert-danger d-none mt-3 rounded-3 border-0"></div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;"
                            id="sendContactBtn">
                        <i class="bi bi-send-fill me-2"></i>Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="reportDonationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="reportDonationForm" action="<?php echo e(route('reports.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="donation_id" value="<?php echo e($donation->id); ?>">

                <div class="modal-header border-0" style="background:linear-gradient(135deg,#1e1b4b,#4c0519);">
                    <h5 class="modal-title fw-700 text-white">
                        <i class="bi bi-exclamation-octagon me-2 text-warning"></i>Signaler ce don
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="alert alert-light border-0 rounded-3 small mb-3">
                        <i class="bi bi-shield-check text-primary me-2"></i>
                        Votre signalement est anonyme et traité sous 24h.
                    </div>

                    <select class="form-select mb-3" name="reason" required>
                        <option value="" disabled selected>Pourquoi signalez-vous ce don ?</option>
                        <option value="already_given">Objet déjà donné</option>
                        <option value="fake_donation">Fausse annonce</option>
                        <option value="scam">Suspicion d'arnaque</option>
                        <option value="inappropriate">Contenu inapproprié</option>
                        <option value="wrong_category">Mauvaise catégorie</option>
                        <option value="other">Autre raison</option>
                    </select>

                    <textarea class="form-control" name="description" rows="3"
                              placeholder="Précisions complémentaires…"></textarea>

                    <div id="report-modal-donation-message" class="alert d-none mt-3"></div>
                </div>

                <div class="modal-footer border-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-700">
                        <i class="bi bi-send me-2"></i>Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
<style>
/* =============================================
   SHOW DON — Design System identique article/échange
   ============================================= */
:root {
    --indigo:      #4f46e5;
    --indigo-dark: #1e1b4b;
    --indigo-soft: #eef2ff;
    --emerald:     #10b981;
    --cyan:        #06b6d4;
    --gray:        #64748b;
    --light:       #f8fafc;
    --radius:      1.25rem;
    --shadow:      0 4px 24px rgba(79,70,229,.10);
}
[data-theme="dark"] {
    --indigo-dark: #f8fafc;
    --light: #1e293b;
    --gray: #94a3b8;
    --shadow: 0 4px 24px rgba(0,0,0,.35);
}

/* Layout */
.show-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1rem;
}
@media(max-width:768px) {
    .show-hero { grid-template-columns: 1fr; gap: 1rem; margin: 1rem auto; }
}

/* Galerie */
.show-gallery { display: flex; flex-direction: column; gap: .75rem; }

.show-main-img-wrap {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--light);
    aspect-ratio: 4/3;
    cursor: zoom-in;
      border: 1px solid var(--border-color);
}

.show-main-img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}
.show-main-img-wrap:hover .show-main-img { transform: scale(1.04); }

.show-status-badge {
    position: absolute; top: 12px; left: 12px;
    background: rgba(30,27,75,.85);
    color: white; padding: 5px 12px;
    border-radius: 50px; font-size: .78rem; font-weight: 700;
    backdrop-filter: blur(4px); z-index: 3;
}

/* Badge gratuit spécifique don */
.show-gratuit-badge {
    position: absolute; bottom: 12px; left: 12px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white; padding: 5px 14px;
    border-radius: 50px; font-size: .78rem; font-weight: 700;
    box-shadow: 0 4px 10px rgba(16,185,129,.3); z-index: 3;
}

.show-fav-btn {
    position: absolute; top: 12px; right: 12px; z-index: 3;
}

.btn-fav-circle {
    width: 40px; height: 40px;
    background: rgba(255,255,255,.9);
    border: none; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    box-shadow: 0 2px 10px rgba(0,0,0,.15);
    transition: transform .2s; backdrop-filter: blur(4px); cursor: pointer;
}
.btn-fav-circle:hover { transform: scale(1.15); }

.show-zoom-hint {
    position: absolute; bottom: 12px; right: 12px;
    background: rgba(0,0,0,.5); color: white; font-size: .72rem;
    padding: 4px 10px; border-radius: 50px;
    pointer-events: none; backdrop-filter: blur(3px);
}

.show-thumbnails {
    display: flex; gap: .5rem; overflow-x: auto; scrollbar-width: none;
}
.show-thumbnails::-webkit-scrollbar { display: none; }

.show-thumb {
    width: 70px; height: 70px; object-fit: cover;
    border-radius: .6rem; cursor: pointer;
    border: 2px solid transparent;
    transition: border-color .2s, transform .2s; flex-shrink: 0;
}
.show-thumb.active,
.show-thumb:hover { border-color: var(--emerald); transform: scale(1.05); }

/* Infos */
.show-info { display: flex; flex-direction: column; gap: 1rem; }

.show-seller-row {
    display: flex; align-items: center; gap: .75rem;
    padding: .75rem 1rem;  background: var(--card-bg);
    border-radius: var(--radius); text-decoration: none;
    border: 1px solid var(--border-color); transition: box-shadow .2s;
}
.show-seller-row:hover { box-shadow: var(--shadow); }

.show-seller-avatar {
    width: 42px; height: 42px; border-radius: 50%;
    background: var(--emerald);
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 1.1rem;
    overflow: hidden; flex-shrink: 0;
}

.show-seller-name  { font-weight: 700; color: var(--indigo-dark); font-size: .95rem; }
.show-seller-since { font-size: .75rem; color: var(--gray); }

.show-title {
    font-size: clamp(1.4rem,3vw,2rem);
    font-weight: 800; color: var(--indigo-dark);
    line-height: 1.2; margin: 0;
}

.show-price-row { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }

/* Badge don gratuit */
.show-price-don {
    display: inline-flex; align-items: center;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white; border-radius: 50px;
    padding: 8px 20px; font-size: 1rem; font-weight: 800;
    box-shadow: 0 4px 12px rgba(16,185,129,.3);
}

.show-city {
    background: var(--card-bg); border: 1px solid var(--border-color);
    border-radius: 50px; padding: 4px 12px;
    font-size: .82rem; color: var(--text-secondary);
}

.show-badges { display: flex; flex-wrap: wrap; gap: .5rem; }

.show-badge {
    padding: 5px 12px; border-radius: 50px;
    font-size: .78rem; font-weight: 600;
}
.show-badge-cat       { background: var(--indigo-soft); color: var(--indigo); }
.show-badge-condition { background: #ecfdf5; color: #065f46; }
.show-badge-date      { background: #f1f5f9; color: var(--gray); }

/* CTA */
.btn-cta-primary {
    display: flex; align-items: center; justify-content: center;
    background: var(--emerald); color: white;
    border: none; border-radius: 50px;
    padding: 14px 28px; font-weight: 700; font-size: 1rem;
    text-decoration: none; transition: all .2s; cursor: pointer; width: 100%;
}
.btn-cta-primary:hover {
    background: #059669; color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16,185,129,.3);
}

.btn-cta-outline {
    display: inline-flex; align-items: center;
    border: 2px solid #e2e8f0; background: white; color: var(--gray);
    border-radius: 50px; padding: 10px 24px;
    font-weight: 600; font-size: .9rem;
    text-decoration: none; transition: all .2s; cursor: pointer;
}
.btn-cta-outline:hover { border-color: var(--emerald); color: var(--emerald); }

.show-owner-notice {
    background: var(--light); border: 1px solid var(--border-color);
    border-radius: .875rem; padding: 1rem 1.25rem;
    color: var(--gray); font-size: .9rem; font-weight: 500;
}
.owner-pending-list {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: .875rem;
    padding: .8rem .95rem;
}
.owner-pending-title {
    font-size: .85rem;
    font-weight: 700;
    color: #334155;
    margin-bottom: .5rem;
}
.owner-pending-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: .4rem 0;
    border-top: 1px dashed #e2e8f0;
}
.owner-pending-item:first-of-type {
    border-top: none;
}
.owner-pending-user {
    color: #1e293b;
    font-weight: 600;
    font-size: .82rem;
}
.owner-pending-timer {
    font-variant-numeric: tabular-nums;
    font-size: .78rem;
    font-weight: 700;
    color: #0f766e;
    background: #ecfeff;
    border: 1px solid #a5f3fc;
    border-radius: 999px;
    padding: 2px 9px;
}
.owner-pending-timer.is-critical {
    color: #b91c1c;
    background: #fef2f2;
    border-color: #fecaca;
}

/* Partage */
.show-share { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
.show-share-label { font-size: .82rem; color: var(--gray); font-weight: 600; }

.show-share-btn {
    width: 36px; height: 36px; border-radius: 50%; border: none;
    color: white; display: flex; align-items: center; justify-content: center;
    font-size: 1rem; text-decoration: none;
    transition: transform .2s, box-shadow .2s; cursor: pointer;
}
.show-share-btn:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,.2); }

/* Sections */
.show-section { max-width: 1200px; margin: 0 auto 2rem; padding: 0 1rem; }

.show-section-title {
    font-size: 1.1rem; font-weight: 800; color: var(--indigo-dark);
    margin-bottom: 1rem; padding-bottom: .5rem;
    border-bottom: 2px solid #ecfdf5; /* vert pour le don */
}

.show-subsection-title { font-size: .95rem; font-weight: 700; color: var(--indigo-dark); }

.show-description {
    background: var(--light); border-radius: var(--radius);
    padding: 1.25rem; color: var(--gray);
    line-height: 1.8; font-size: .95rem;
}

/* Carte */
.show-map-wrap { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
#map { height: 300px; width: 100%; }

/* Vendeur */
.show-seller-card {
   background: var(--card-bg); border-radius: var(--radius);
    padding: 1.5rem; border: 1px solid #e2e8f0;
}

.show-seller-full {
    display: flex; align-items: center; gap: 1rem;
    text-decoration: none; margin-bottom: 1rem;
}

.show-seller-avatar-lg {
    width: 64px; height: 64px; border-radius: 50%;
    background: var(--emerald);
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 800; font-size: 1.6rem;
    overflow: hidden; flex-shrink: 0;
    border: 3px solid #ecfdf5;
}

.show-seller-name-lg { font-weight: 800; color: var(--indigo-dark); font-size: 1.1rem; }

.show-contact-link {
    display: flex; align-items: center;
    color: var(--indigo-dark); font-weight: 700; font-size: 1rem;
    text-decoration: none; padding: .5rem 0;
    border-bottom: 1px solid #f1f5f9;
}

/* Scroll horizontal */
.show-hscroll {
    display: flex; overflow-x: auto; gap: .875rem;
    padding-bottom: .5rem; scrollbar-width: none;
}
.show-hscroll::-webkit-scrollbar { display: none; }

.show-hcard {
    flex: 0 0 160px; text-decoration: none;
    border-radius: .875rem; overflow: hidden;
    background: white; border: 1px solid #e2e8f0;
    transition: transform .2s, box-shadow .2s;
}
.show-hcard:hover { transform: translateY(-4px); box-shadow: var(--shadow); }

.show-hcard-img { position: relative; height: 120px; overflow: hidden; }
.show-hcard-img img {
    width: 100%; height: 100%; object-fit: cover; transition: transform .3s;
}
.show-hcard:hover .show-hcard-img img { transform: scale(1.07); }

.show-hcard-badge-don {
    position: absolute; bottom: 6px; right: 6px;
    background: var(--emerald); color: white;
    font-size: .68rem; font-weight: 700;
    padding: 2px 8px; border-radius: 50px;
}

.show-hcard-body { padding: .625rem; }
.show-hcard-name { font-size: .82rem; font-weight: 700; color: var(--indigo-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.show-hcard-city { font-size: .72rem; color: var(--gray); }

/* Actions bas */
.show-actions-bottom { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }

.btn-report {
    display: inline-flex; align-items: center;
    background: #fff1f2; color: #e11d48;
    border: 1px dashed #fecdd3; border-radius: 50px;
    padding: 10px 20px; font-size: .85rem; font-weight: 600;
    cursor: pointer; transition: all .2s;
}
.btn-report:hover { background: #ffe4e6; border-style: solid; }

/* Lightbox */
.lightbox {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,.95); z-index: 9999;
    align-items: center; justify-content: center; cursor: zoom-out;
}
.lightbox.open { display: flex; }
.lightbox img {
    max-width: 95vw; max-height: 95vh;
    object-fit: contain; border-radius: .5rem; cursor: default;
}
.lightbox-close {
    position: absolute; top: 1rem; right: 1rem;
    background: rgba(255,255,255,.15); border: none; color: white;
    width: 44px; height: 44px; border-radius: 50%;
    font-size: 1.2rem; display: flex; align-items: center; justify-content: center;
    cursor: pointer; backdrop-filter: blur(4px); transition: background .2s;
}
.lightbox-close:hover { background: rgba(255,255,255,.3); }

.object-fit-cover { object-fit: cover; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // === Miniatures ===
    window.switchMainImg = function(thumb) {
        document.getElementById('mainImg').src = thumb.src;
        document.querySelectorAll('.show-thumb').forEach(t => t.classList.remove('active'));
        thumb.classList.add('active');
    };

    // === Lightbox ===
    window.openLightbox = function(src) {
        document.getElementById('lightboxImg').src = src;
        document.getElementById('lightbox').classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.closeLightbox = function() {
        document.getElementById('lightbox').classList.remove('open');
        document.body.style.overflow = '';
    };

    document.querySelector('.lightbox-close')?.addEventListener('click', closeLightbox);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });

    // === Formulaire contact AJAX ===
    document.getElementById('contactDonationForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('sendContactBtn');
        const err = document.getElementById('contact-error');
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 15000);
        let finished = false;
        const hardResetTimeout = setTimeout(() => {
            if (finished) return;
            finished = true;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill me-2"></i>Envoyer';
            err.textContent = 'Envoi interrompu (timeout). Vérifiez la connexion puis réessayez.';
            err.classList.remove('d-none');
        }, 17000);
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi…';
        err.classList.add('d-none');

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: { 'Accept': 'application/json' },
            signal: controller.signal
        })
        .then(async r => {
            const raw = await r.text();
            let parsed = {};
            try {
                parsed = raw ? JSON.parse(raw) : {};
            } catch (_) {
                parsed = { error: 'Réponse inattendue du serveur.' };
            }
            return { status: r.status, body: parsed };
        })
        .then(({ status, body }) => {
            if (status < 300) {
                this.reset();
                if (body.conversation_id) {
                    window.location.href = "<?php echo e(route('messages.show_donation', ['conversation' => '__CID__'])); ?>".replace('__CID__', body.conversation_id);
                    return;
                }
                bootstrap.Modal.getInstance(document.getElementById('contactDonationModal'))?.hide();
            } else if (status === 422 && body.errors) {
                err.textContent = Object.values(body.errors).flat().join(' ');
                err.classList.remove('d-none');
            } else {
                err.textContent = body.error || 'Une erreur est survenue.';
                err.classList.remove('d-none');
            }
        })
        .catch((fetchError) => {
            if (fetchError.name === 'AbortError') {
                err.textContent = 'Le serveur met trop de temps à répondre. Réessayez dans quelques secondes.';
            } else {
                err.textContent = 'Erreur réseau. Veuillez réessayer.';
            }
            err.classList.remove('d-none');
        })
        .finally(() => {
            if (finished) return;
            finished = true;
            clearTimeout(timeoutId);
            clearTimeout(hardResetTimeout);
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill me-2"></i>Envoyer';
        });
    });

    // === Favori AJAX ===
    document.querySelectorAll('.favorite-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = form.querySelector('button');
            if (btn.disabled) return;
            btn.disabled = true;

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                const icon = form.querySelector('i');
                if (data.is_favorite) {
                    icon.className = 'bi bi-heart-fill text-danger';
                } else {
                    icon.className = 'bi bi-heart';
                }
                btn.style.transform = 'scale(1.2)';
                setTimeout(() => btn.style.transform = 'scale(1)', 200);
            })
            .finally(() => btn.disabled = false);
        });
    });

    // === Signalement AJAX ===
    document.getElementById('reportDonationForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const msgDiv = document.getElementById('report-modal-donation-message');
        const btn    = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi…';

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json().then(d => ({ status: r.status, body: d })))
        .then(({ status, body }) => {
            msgDiv.className = 'alert mt-3';
            if (status < 300) {
                msgDiv.classList.add('alert-success');
                msgDiv.textContent = body.message || 'Signalement envoyé.';
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('reportDonationModal'))?.hide();
                    this.reset();
                }, 2000);
            } else {
                msgDiv.classList.add('alert-danger');
                msgDiv.textContent = body.message || 'Une erreur est survenue.';
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send me-2"></i>Envoyer';
        });
    });

    // === Carte Leaflet ===
    <?php if($donation->city && $donation->city->latitude && $donation->city->longitude): ?>
        const map = L.map('map').setView([<?php echo e($donation->city->latitude); ?>, <?php echo e($donation->city->longitude); ?>], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([<?php echo e($donation->city->latitude); ?>, <?php echo e($donation->city->longitude); ?>])
            .addTo(map)
            .bindPopup('<b><?php echo e($donation->city->name); ?></b>')
            .openPopup();
    <?php endif; ?>

    // === Utilitaires ===
    window.copyLink = function() {
        navigator.clipboard.writeText(window.location.href)
            .then(() => alert('Lien copié !'));
    };

    // === Countdown demande de réservation (24h) ===
    const renderCountdown = (el) => {
        const expiresAt = Number(el.dataset.expiresAt || 0);
        if (!expiresAt) return;

        const remaining = expiresAt - Date.now();
        if (remaining <= 0) {
            el.textContent = 'Expiré';
            el.classList.add('is-critical');
            return;
        }

        if (remaining <= 3600000) { // < 1h
            el.classList.add('is-critical');
        } else {
            el.classList.remove('is-critical');
        }

        const totalSeconds = Math.floor(remaining / 1000);
        const hours = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
        const minutes = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
        const seconds = Math.floor(totalSeconds % 60).toString().padStart(2, '0');
        el.textContent = `${hours}:${minutes}:${seconds}`;
    };

    const allCountdowns = document.querySelectorAll('#pendingReservationCountdown, .owner-pending-timer');
    if (allCountdowns.length) {
        const tick = () => allCountdowns.forEach(renderCountdown);
        tick();
        setInterval(tick, 1000);
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/donations/show.blade.php ENDPATH**/ ?>