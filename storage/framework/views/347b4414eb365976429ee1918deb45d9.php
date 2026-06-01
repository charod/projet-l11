
<?php $__env->startSection('meta_title', $echange->name . " - Échange sur L'OkazDuCoin"); ?>
<?php $__env->startSection('meta_description', \Illuminate\Support\Str::limit(strip_tags($echange->description), 160)); ?>
<?php $__env->startSection('meta_image', $echange->photos->first()?->url ?? url('assets/images/1.png')); ?>
<?php $__env->startSection('meta_url', route('echanges.show', $echange)); ?>
<?php $__env->startSection('content'); ?>

<?php
    use App\Enums\EchangeStatus;
    $statusValue = $echange->status;
    $isUnavailable = in_array($statusValue, [
        EchangeStatus::SOLD, EchangeStatus::EXCHANGED,
        EchangeStatus::COMPLETED, EchangeStatus::RETIRED
    ]);

    $existingConversation = Auth::check()
        ? App\Models\Conversation::where('echange_id', $echange->id)
            ->where(fn($q) => $q
                ->where('user_one_id', Auth::id())->where('user_two_id', $echange->user_id)
                ->orWhere('user_one_id', $echange->user_id)->where('user_two_id', Auth::id())
            )->first()
        : null;
?>


<div class="show-hero">

    
    <div class="show-gallery">

        <div class="show-main-img-wrap" id="mainImgWrap">
            <?php if($echange->photos->count() > 0): ?>
                <img src="<?php echo e($echange->photos->first()->url); ?>"
                     id="mainImg"
                     class="show-main-img"
                     alt="<?php echo e($echange->name); ?>"
                     onclick="openLightbox(this.src)">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100 bg-light">
                    <span class="text-muted"><i class="bi bi-image fs-1"></i></span>
                </div>
            <?php endif; ?>

            
            <?php if($isUnavailable): ?>
                <span class="show-status-badge">
                    <?php switch($statusValue):
                        case (EchangeStatus::SOLD): ?>      <i class="bi bi-cart-check"></i> Vendu <?php break; ?>
                        <?php case (EchangeStatus::EXCHANGED): ?> <i class="bi bi-arrow-left-right"></i> Échangé <?php break; ?>
                        <?php case (EchangeStatus::COMPLETED): ?> <i class="bi bi-check-circle-fill"></i> Terminé <?php break; ?>
                        <?php case (EchangeStatus::RETIRED): ?>   <i class="bi bi-x-circle"></i> Retiré <?php break; ?>
                    <?php endswitch; ?>
                </span>
            <?php elseif($statusValue === EchangeStatus::RESERVED): ?>
                <span class="show-status-badge" style="background:rgba(234,179,8,.85);">
                    <i class="bi bi-bookmark-fill"></i> Réservé
                </span>
            <?php endif; ?>

            
            <div class="show-fav-btn d-flex gap-2">
           
                <?php if(auth()->guard()->check()): ?>
                    <form action="<?php echo e(route('echanges.favorite', $echange)); ?>"
                          method="POST" class="favorite-form-echange">
                        <?php echo csrf_field(); ?>
                        <?php $isFav = auth()->user()->favoriteEchanges->contains($echange); ?>
                        <button type="submit" class="btn-fav-circle">
                            <i class="bi <?php echo e($isFav ? 'bi-heart-fill text-danger' : 'bi-heart'); ?>"></i>
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="show-zoom-hint"><i class="bi bi-arrows-fullscreen me-1"></i>Agrandir</div>
        </div>

        
        <?php if($echange->photos->count() > 1): ?>
            <div class="show-thumbnails">
                <?php $__currentLoopData = $echange->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e($photo->url); ?>"
                         class="show-thumb <?php echo e($i === 0 ? 'active' : ''); ?>"
                         onclick="switchMainImg(this)"
                         alt="Photo <?php echo e($i+1); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="show-info">

        
        <a href="<?php echo e(route('users.select', $echange->user->id)); ?>" class="show-seller-row">
            <div class="show-seller-avatar">
                <?php if($echange->user->avatar): ?>
                    <img src="<?php echo e(asset('storage/avatars/'.$echange->user->avatar)); ?>"
                         alt="<?php echo e($echange->user->name); ?>" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span><?php echo e(substr($echange->user->name,0,1)); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <div class="show-seller-name">
                    <?php echo e($echange->user->name); ?>

                    <?php if($echange->user->is_kyc_verified): ?>
                        <i class="bi bi-patch-check-fill text-info ms-1"></i>
                    <?php endif; ?>
                </div>
                <div class="show-seller-since">Membre depuis <?php echo e($echange->user->created_at->format('M Y')); ?></div>
            </div>
            <i class="bi bi-chevron-right ms-auto text-muted"></i>
        </a>

        
        <h1 class="show-title"><?php echo e($echange->name); ?></h1>

        
        <div class="show-price-row">
            <span class="show-price-troc">
                <i class="bi bi-arrow-left-right me-2"></i>Troc
            </span>
            <?php if($echange->city): ?>
                <span class="show-city">
                    <i class="bi bi-geo-alt me-1"></i><?php echo e($echange->city->name); ?>

                    <?php if($echange->city->postal_code): ?> (<?php echo e($echange->city->postal_code); ?>) <?php endif; ?>
                </span>
            <?php endif; ?>
        </div>

        
        <div class="show-badges">
            <span class="show-badge show-badge-cat">
                <i class="bi bi-tag me-1"></i><?php echo e($echange->category->name); ?>

            </span>
            <span class="show-badge show-badge-troc">
                <i class="bi bi-arrow-left-right me-1"></i>Échange
            </span>
            <span class="show-badge show-badge-date">
                <i class="bi bi-clock me-1"></i><?php echo e($echange->created_at->diffForHumans()); ?>

            </span>
        </div>

        
        <?php if($echange->desired_item): ?>
            <div class="show-desired">
                <div class="show-desired-label">
                    <i class="bi bi-search me-2"></i>Recherche en échange :
                </div>
                <div class="show-desired-value"><?php echo e($echange->desired_item); ?></div>
            </div>
        <?php endif; ?>

        
        <div class="show-cta">
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::id() !== $echange->user_id): ?>
                    <?php if($existingConversation): ?>
                        <button class="btn-cta-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#conversationModal"
                                data-conversation-id="<?php echo e($existingConversation->id); ?>"
                                data-recipient-id="<?php echo e($existingConversation->user_one_id === Auth::id() ? $existingConversation->user_two_id : $existingConversation->user_one_id); ?>"
                                data-echange-id="<?php echo e($echange->id); ?>">
                            <i class="bi bi-chat-dots-fill me-2"></i>Reprendre la conversation
                        </button>
                    <?php else: ?>
                        <button class="btn-cta-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#messageModal"
                                data-recipient-id="<?php echo e($echange->user_id); ?>"
                                data-echange-id="<?php echo e($echange->id); ?>"
                                data-echange-name="<?php echo e($echange->name); ?>">
                            <i class="bi bi-envelope-plus me-2"></i>Proposer un échange
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="show-owner-notice">
                        <i class="bi bi-info-circle me-2"></i>
                        C'est votre annonce. Gérez les messages depuis votre messagerie.
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn-cta-primary">
                    <i class="bi bi-lock me-2"></i>Connectez-vous pour échanger
                </a>
            <?php endif; ?>
        </div>

        
        <div class="show-share">
            <span class="show-share-label">Partager :</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>"
               target="_blank" class="show-share-btn" style="background:#1877F2">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode($echange->name.' - '.url()->current())); ?>"
               target="_blank" class="show-share-btn" style="background:#25D366">
                <i class="bi bi-whatsapp"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(url()->current())); ?>&text=<?php echo e(urlencode($echange->name)); ?>"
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
        <?php echo nl2br(e($echange->description)); ?>

    </div>
</div>


<?php if($echange->city && $echange->city->latitude && $echange->city->longitude): ?>
<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-map me-2"></i>Localisation</h2>
    <div class="show-map-wrap">
        <div id="map"></div>
    </div>
</div>
<?php endif; ?>


<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-shield-check me-2"></i>Profil Vendeur</h2>
    <div class="show-seller-card">
        <a href="<?php echo e(route('users.select', $echange->user->id)); ?>" class="show-seller-full">
            <div class="show-seller-avatar-lg">
                <?php if($echange->user->avatar): ?>
                    <img src="<?php echo e(asset('storage/avatars/'.$echange->user->avatar)); ?>"
                         alt="<?php echo e($echange->user->name); ?>" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span><?php echo e(substr($echange->user->name,0,1)); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <div class="show-seller-name-lg">
                    <?php echo e($echange->user->name); ?>

                    <?php if($echange->user->is_kyc_verified): ?>
                        <i class="bi bi-patch-check-fill text-info ms-1"></i>
                    <?php endif; ?>
                </div>
                <div class="show-seller-since">Membre depuis <?php echo e($echange->user->created_at->format('M Y')); ?></div>
            </div>
        </a>

        <?php if($echange->telephone || $echange->email): ?>
            <div class="show-contact-collapse">
                <button class="btn-cta-outline w-100" data-bs-toggle="collapse"
                        data-bs-target="#contactCollapse">
                    <i class="bi bi-telephone-outbound me-2"></i>Afficher les contacts
                </button>
                <div class="collapse mt-3" id="contactCollapse">
                    <?php if($echange->telephone): ?>
                        <a href="tel:<?php echo e($echange->telephone); ?>" class="show-contact-link">
                            <i class="bi bi-telephone-fill me-2"></i><?php echo e($echange->telephone); ?>

                        </a>
                    <?php endif; ?>
                    <?php if($echange->email): ?>
                        <a href="mailto:<?php echo e($echange->email); ?>" class="show-contact-link small text-muted">
                            <i class="bi bi-envelope-fill me-2"></i><?php echo e($echange->email); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


<?php if(isset($similarEchanges) && $similarEchanges->isNotEmpty()): ?>
<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-stars me-2"></i>Échanges similaires</h2>
    <div class="show-hscroll">
        <?php $__currentLoopData = $similarEchanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $se): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('echanges.show', $se->id)); ?>" class="show-hcard">
                <div class="show-hcard-img">
                    <img src="<?php echo e($se->photos->first()->url ?? asset('images/default-image.jpg')); ?>"
                         alt="<?php echo e($se->name); ?>">
                    <span class="show-hcard-badge-troc">
                        <i class="bi bi-arrow-left-right me-1"></i>Troc
                    </span>
                </div>
                <div class="show-hcard-body">
                    <div class="show-hcard-name"><?php echo e($se->name); ?></div>
                    <div class="show-hcard-city"><i class="bi bi-geo-alt me-1"></i><?php echo e($se->city->name ?? ''); ?></div>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<div class="show-section show-actions-bottom">
    <a href="<?php echo e(route('echanges.index')); ?>" class="btn-cta-outline">
        <i class="bi bi-arrow-left me-2"></i>Retour aux échanges
    </a>
    <?php if(auth()->guard()->check()): ?>
        <?php if(Auth::id() !== $echange->user_id): ?>
            <button class="btn-report" data-bs-toggle="modal" data-bs-target="#reportEchangeModal">
                <i class="bi bi-exclamation-triangle me-2"></i>Signaler
            </button>
        <?php endif; ?>
    <?php endif; ?>
</div>


<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close"><i class="bi bi-x-lg"></i></button>
    <img id="lightboxImg" src="" alt="Image agrandie" onclick="event.stopPropagation()">
</div>




<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('messages.exchange_store')); ?>" method="POST"
                  id="messageExchangeForm" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="recipient_id" id="modalRecipientId">
                <input type="hidden" name="echange_id"   id="modalEchangeId">

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-chat-right-dots-fill me-2 text-info"></i>
                        Proposer un échange : <span id="modalEchangeName" class="text-info"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <textarea class="form-control border-2 bg-light shadow-none mb-3"
                              id="messageContent" name="content" rows="5" required
                              placeholder="Bonjour, je suis intéressé par votre échange…"></textarea>

                    <div class="input-group">
                        <label class="input-group-text bg-white border-2 border-end-0">
                            <i class="bi bi-paperclip text-muted"></i>
                        </label>
                        <input class="form-control border-2 border-start-0 bg-white shadow-none"
                               type="file" name="attachment_path"
                               accept="image/*,application/pdf">
                    </div>

                    <div id="modal-error-message" class="alert alert-danger d-none mt-3 rounded-3 border-0"></div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;" id="sendMessageButton">
                        <i class="bi bi-send-fill me-2"></i>Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="reportEchangeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="reportEchangeForm" action="<?php echo e(route('reports.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="echange_id" value="<?php echo e($echange->id); ?>">
                <input type="hidden" name="article_id" value="">

                <div class="modal-header border-0" style="background:linear-gradient(135deg,#1e1b4b,#4c0519);">
                    <h5 class="modal-title fw-700 text-white">
                        <i class="bi bi-exclamation-octagon me-2 text-warning"></i>Signaler l'échange
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <select class="form-select mb-3" name="reason" required>
                        <option value="" disabled selected>Choisissez une raison…</option>
                        <option value="fake_item">Objet non-conforme ou faux</option>
                        <option value="inappropriate_content">Contenu choquant</option>
                        <option value="scam">Suspicion d'arnaque</option>
                        <option value="spam">Spam / Annonce multiple</option>
                        <option value="illegal_item">Produit interdit</option>
                        <option value="other">Autre</option>
                    </select>
                    <textarea class="form-control" name="description" rows="3"
                              placeholder="Précisions optionnelles…"></textarea>
                    <div id="report-modal-echange-message" class="alert d-none mt-3"></div>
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
   SHOW ÉCHANGE — Compatible Light / Dark Mode
============================================= */

:root {
    --indigo: #4f46e5;
    --indigo-dark: #1e1b4b;
    --indigo-soft: #eef2ff;
    --warning: #f59e0b;
    --radius: 1.25rem;
    --shadow: 0 4px 24px rgba(79,70,229,.10);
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
    .show-hero {
        grid-template-columns: 1fr;
        gap: 1rem;
        margin: 1rem auto;
    }
}

/* Galerie */
.show-gallery {
    display: flex;
    flex-direction: column;
    gap: .75rem;
}

.show-main-img-wrap {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--bg-secondary);
    aspect-ratio: 4/3;
    cursor: zoom-in;
}

.show-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
}

.show-main-img-wrap:hover .show-main-img {
    transform: scale(1.04);
}

.show-status-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(30,27,75,.85);
    color: white;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: .78rem;
    font-weight: 700;
    backdrop-filter: blur(4px);
    z-index: 3;
}

.show-fav-btn {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 3;
}

.btn-fav-circle {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,.9);
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    box-shadow: 0 2px 10px rgba(0,0,0,.15);
    transition: transform .2s;
    backdrop-filter: blur(4px);
    cursor: pointer;
}

.btn-fav-circle:hover {
    transform: scale(1.15);
}

.show-zoom-hint {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(0,0,0,.5);
    color: white;
    font-size: .72rem;
    padding: 4px 10px;
    border-radius: 50px;
    pointer-events: none;
    backdrop-filter: blur(3px);
}

.show-thumbnails {
    display: flex;
    gap: .5rem;
    overflow-x: auto;
    scrollbar-width: none;
}

.show-thumbnails::-webkit-scrollbar {
    display: none;
}

.show-thumb {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: .6rem;
    cursor: pointer;
    border: 2px solid transparent;
    transition: border-color .2s, transform .2s;
    flex-shrink: 0;
}

.show-thumb.active,
.show-thumb:hover {
    border-color: var(--primary-indigo);
    transform: scale(1.05);
}

/* Infos */
.show-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.show-seller-row {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .75rem 1rem;
    background: var(--card-bg);
    border-radius: var(--radius);
    text-decoration: none;
    border: 1px solid var(--border-color);
    transition: box-shadow .2s, background-color .2s;
}

.show-seller-row:hover {
    box-shadow: var(--shadow);
}

.show-seller-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--primary-indigo);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
    overflow: hidden;
    flex-shrink: 0;
}

.show-seller-name {
    font-weight: 700;
    color: var(--text-primary);
    font-size: .95rem;
}

.show-seller-since {
    font-size: .75rem;
    color: var(--text-secondary);
}

.show-title {
    font-size: clamp(1.4rem,3vw,2rem);
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.2;
    margin: 0;
}

.show-price-row {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.show-price-troc {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    border-radius: 50px;
    padding: 8px 20px;
    font-size: 1rem;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(245,158,11,.3);
}

.show-city {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 50px;
    padding: 4px 12px;
    font-size: .82rem;
    color: var(--text-secondary);
}

.show-badges {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
}

.show-badge {
    padding: 5px 12px;
    border-radius: 50px;
    font-size: .78rem;
    font-weight: 600;
}

.show-badge-cat {
    background: rgba(79,70,229,.12);
    color: var(--primary-indigo);
}

.show-badge-troc {
    background: #fef3c7;
    color: #92400e;
}

.show-badge-date {
    background: var(--bg-secondary);
    color: var(--text-secondary);
}

/* Recherche vendeur */
.show-desired {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: .875rem;
    padding: 1rem 1.25rem;
}

.show-desired-label {
    font-size: .78rem;
    font-weight: 700;
    color: #d97706;
    text-transform: uppercase;
    margin-bottom: .25rem;
}

.show-desired-value {
    font-weight: 600;
    color: var(--text-primary);
}

/* CTA */
.btn-cta-primary {
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-indigo);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 14px 28px;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    transition: all .2s;
    cursor: pointer;
    width: 100%;
}

.btn-cta-primary:hover {
    background: #312e81;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79,70,229,.3);
}

.btn-cta-outline {
    display: inline-flex;
    align-items: center;
    border: 2px solid var(--border-color);
    background: var(--card-bg);
    color: var(--text-secondary);
    border-radius: 50px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: .9rem;
    text-decoration: none;
    transition: all .2s;
    cursor: pointer;
}

.btn-cta-outline:hover {
    border-color: var(--primary-indigo);
    color: var(--primary-indigo);
}

.show-owner-notice {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: .875rem;
    padding: 1rem 1.25rem;
    color: var(--text-secondary);
    font-size: .9rem;
    font-weight: 500;
}

/* Partage */
.show-share {
    display: flex;
    align-items: center;
    gap: .5rem;
    flex-wrap: wrap;
}

.show-share-label {
    font-size: .82rem;
    color: var(--text-secondary);
    font-weight: 600;
}

.show-share-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    text-decoration: none;
    transition: transform .2s, box-shadow .2s;
    cursor: pointer;
}

.show-share-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,.2);
}

/* Sections */
.show-section {
    max-width: 1200px;
    margin: 0 auto 2rem;
    padding: 0 1rem;
}

.show-section-title {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 1rem;
    padding-bottom: .5rem;
    border-bottom: 2px solid rgba(79,70,229,.18);
}

.show-description {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    padding: 1.25rem;
    color: var(--text-secondary);
    line-height: 1.8;
    font-size: .95rem;
}

/* Carte */
.show-map-wrap {
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
}

#map {
    height: 300px;
    width: 100%;
}

/* Vendeur */
.show-seller-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    padding: 1.5rem;
    border: 1px solid var(--border-color);
}

.show-seller-full {
    display: flex;
    align-items: center;
    gap: 1rem;
    text-decoration: none;
    margin-bottom: 1rem;
}

.show-seller-avatar-lg {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: var(--primary-indigo);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 1.6rem;
    overflow: hidden;
    flex-shrink: 0;
    border: 3px solid rgba(79,70,229,.18);
}

.show-seller-name-lg {
    font-weight: 800;
    color: var(--text-primary);
    font-size: 1.1rem;
}

.show-contact-link {
    display: flex;
    align-items: center;
    color: var(--text-primary);
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    padding: .5rem 0;
    border-bottom: 1px solid var(--border-color);
}

/* Scroll horizontal */
.show-hscroll {
    display: flex;
    overflow-x: auto;
    gap: .875rem;
    padding-bottom: .5rem;
    scrollbar-width: none;
}

.show-hscroll::-webkit-scrollbar {
    display: none;
}

.show-hcard {
    flex: 0 0 160px;
    text-decoration: none;
    border-radius: .875rem;
    overflow: hidden;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    transition: transform .2s, box-shadow .2s;
}

.show-hcard:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow);
}

.show-hcard-img {
    position: relative;
    height: 120px;
    overflow: hidden;
    background: var(--bg-secondary);
}

.show-hcard-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s;
}

.show-hcard:hover .show-hcard-img img {
    transform: scale(1.07);
}

.show-hcard-badge-troc {
    position: absolute;
    bottom: 6px;
    right: 6px;
    background: #f59e0b;
    color: white;
    font-size: .68rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 50px;
}

.show-hcard-body {
    padding: .625rem;
}

.show-hcard-name {
    font-size: .82rem;
    font-weight: 700;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.show-hcard-city {
    font-size: .72rem;
    color: var(--text-secondary);
}

/* Actions bas */
.show-actions-bottom {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-report {
    display: inline-flex;
    align-items: center;
    background: rgba(225,29,72,.08);
    color: #e11d48;
    border: 1px dashed rgba(225,29,72,.30);
    border-radius: 50px;
    padding: 10px 20px;
    font-size: .85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
}

.btn-report:hover {
    background: rgba(225,29,72,.14);
    border-style: solid;
}

/* Lightbox */
.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.95);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    cursor: zoom-out;
}

.lightbox.open {
    display: flex;
}

.lightbox img {
    max-width: 95vw;
    max-height: 95vh;
    object-fit: contain;
    border-radius: .5rem;
    cursor: default;
}

.lightbox-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(255,255,255,.15);
    border: none;
    color: white;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    backdrop-filter: blur(4px);
    transition: background .2s;
}

.lightbox-close:hover {
    background: rgba(255,255,255,.3);
}

.object-fit-cover {
    object-fit: cover;
}

/* =========================
   DARK MODE OVERRIDES
========================= */

[data-theme="dark"] .show-main-img-wrap,
[data-theme="dark"] .show-hcard-img {
    background: #0f172a !important;
}

[data-theme="dark"] .show-seller-row,
[data-theme="dark"] .show-description,
[data-theme="dark"] .show-seller-card,
[data-theme="dark"] .show-hcard,
[data-theme="dark"] .show-desired,
[data-theme="dark"] .show-owner-notice,
[data-theme="dark"] .show-city {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .show-title,
[data-theme="dark"] .show-section-title,
[data-theme="dark"] .show-seller-name,
[data-theme="dark"] .show-seller-name-lg,
[data-theme="dark"] .show-hcard-name,
[data-theme="dark"] .show-contact-link,
[data-theme="dark"] .show-desired-value {
    color: var(--text-primary) !important;
}

[data-theme="dark"] .show-seller-since,
[data-theme="dark"] .show-hcard-city,
[data-theme="dark"] .show-share-label,
[data-theme="dark"] .show-description,
[data-theme="dark"] .show-owner-notice {
    color: var(--text-secondary) !important;
}

[data-theme="dark"] .btn-cta-outline {
    background: var(--card-bg) !important;
    color: var(--text-primary) !important;
    border-color: var(--border-color) !important;
}

[data-theme="dark"] .btn-fav-circle {
    background: rgba(15,23,42,.85) !important;
    color: white !important;
}

[data-theme="dark"] .show-thumb.active,
[data-theme="dark"] .show-thumb:hover {
    border-color: var(--primary-indigo) !important;
}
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

    // === Modal Message ===
    const messageModal = document.getElementById('messageModal');
    if (messageModal) {
        messageModal.addEventListener('show.bs.modal', function(e) {
            const btn = e.relatedTarget;
            document.getElementById('modalRecipientId').value = btn.dataset.recipientId;
            document.getElementById('modalEchangeId').value   = btn.dataset.echangeId;
            document.getElementById('modalEchangeName').textContent = btn.dataset.echangeName ?? '';
            document.getElementById('modal-error-message').classList.add('d-none');
        });

        document.getElementById('messageExchangeForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('sendMessageButton');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi…';

            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json().then(d => ({ status: r.status, body: d })))
            .then(({ status, body }) => {
                if (status < 300) {
                    bootstrap.Modal.getInstance(messageModal)?.hide();
                    this.reset();
                } else {
                    const err = document.getElementById('modal-error-message');
                    err.textContent = body.error || 'Erreur lors de l\'envoi.';
                    err.classList.remove('d-none');
                }
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send-fill me-2"></i>Envoyer';
            });
        });
    }

    // === Favori AJAX ===
    document.querySelectorAll('.favorite-form-echange').forEach(form => {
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
    document.getElementById('reportEchangeForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const msgDiv = document.getElementById('report-modal-echange-message');
        msgDiv.className = 'alert d-none mt-3';

        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json().then(d => ({ status: r.status, body: d })))
        .then(({ status, body }) => {
            msgDiv.classList.remove('d-none');
            if (status < 300) {
                msgDiv.classList.add('alert-success');
                msgDiv.textContent = body.message;
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('reportEchangeModal'))?.hide();
                }, 2000);
            } else {
                msgDiv.classList.add('alert-danger');
                msgDiv.textContent = body.message || 'Une erreur est survenue.';
            }
        });
    });

    // === Carte Leaflet ===
    <?php if($echange->city && $echange->city->latitude && $echange->city->longitude): ?>
        const map = L.map('map').setView([<?php echo e($echange->city->latitude); ?>, <?php echo e($echange->city->longitude); ?>], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([<?php echo e($echange->city->latitude); ?>, <?php echo e($echange->city->longitude); ?>])
            .addTo(map)
            .bindPopup('<b><?php echo e($echange->city->name); ?></b>')
            .openPopup();
    <?php endif; ?>

    // === Utilitaires ===
    window.copyLink = function() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Lien copié !');
        });
    };

    window.shareEchange = function(title, url) {
        if (navigator.share) {
            navigator.share({ title, text: 'Regarde cet échange !', url }).catch(console.error);
        } else {
            navigator.clipboard.writeText(url).then(() => alert('Lien copié !'));
        }
    };

});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app4', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/echanges/show.blade.php ENDPATH**/ ?>