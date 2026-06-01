

<?php $__env->startSection('meta_title', $article->name . " - L'OkazDuCoin"); ?>
<?php $__env->startSection('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->description), 160)); ?>
<?php $__env->startSection('meta_image', $article->photos->first()?->url ?? url('assets/images/1.png')); ?>
<?php $__env->startSection('meta_url', route('articles.show', $article)); ?>
<?php $__env->startSection('content'); ?>

<?php
    $hasPhotos     = $article->photos->count() > 0;
    $defaultImage  = asset('images/default-article.png');
    $statusValue   = strtolower($article->status->value ?? $article->status);
    $isUnavailable = in_array($statusValue, ['sold','shipped','delivered','reserved','given','completed']);

    $existingConversation = Auth::check()
        ? App\Models\Conversation::where('article_id', $article->id)
            ->where(fn($q) => $q
                ->where('user_one_id', Auth::id())->where('user_two_id', $article->user_id)
                ->orWhere('user_one_id', $article->user_id)->where('user_two_id', Auth::id())
            )->first()
        : null;
?>


<div class="show-hero">

    
    <div class="show-gallery">

        
        <div class="show-main-img-wrap" id="mainImgWrap">
            <?php if($hasPhotos): ?>
                <img src="<?php echo e($article->photos->first()->url ?? asset('storage/'.$article->photos->first()->path)); ?>"
                     id="mainImg"
                     class="show-main-img"
                     alt="<?php echo e($article->name); ?>"
                     onclick="openLightbox(this.src)">
            <?php else: ?>
                <img src="<?php echo e($defaultImage); ?>" class="show-main-img" alt="Aucune photo">
            <?php endif; ?>

            
            <?php if($isUnavailable): ?>
                <span class="show-status-badge">
                    <?php if($statusValue === 'reserved'): ?> <i class="bi bi-bookmark-check-fill"></i> Réservé
                    <?php elseif($statusValue === 'shipped'): ?> <i class="bi bi-truck"></i> Expédié
                    <?php elseif(in_array($statusValue,['delivered','completed'])): ?> <i class="bi bi-check-circle-fill"></i> Vendu & Livré
                    <?php else: ?> <i class="bi bi-hourglass-split"></i> Indisponible
                    <?php endif; ?>
                </span>
            <?php endif; ?>

            
            <?php if(auth()->guard()->check()): ?>
                <form id="favorite-form-show"
                      action="<?php echo e(route('articles.favorite', $article)); ?>"
                      method="POST"
                      class="show-fav-btn">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method"
                           value="<?php echo e(auth()->user()->favoriteArticles->contains($article) ? 'DELETE' : 'POST'); ?>">
                    <button type="submit" class="btn-fav-circle">
                        <i class="<?php echo e(auth()->user()->favoriteArticles->contains($article) ? 'bi bi-heart-fill text-danger' : 'bi bi-heart'); ?>"
                           data-action="<?php echo e(auth()->user()->favoriteArticles->contains($article) ? 'remove' : 'add'); ?>"></i>
                    </button>
                </form>
            <?php endif; ?>

            
            <div class="show-zoom-hint"><i class="bi bi-arrows-fullscreen me-1"></i>Agrandir</div>
        </div>

        
        <?php if($article->photos->count() > 1): ?>
            <div class="show-thumbnails">
                <?php $__currentLoopData = $article->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e($photo->url ?? asset('storage/'.$photo->path)); ?>"
                         class="show-thumb <?php echo e($i === 0 ? 'active' : ''); ?>"
                         onclick="switchMainImg(this)"
                         alt="Photo <?php echo e($i+1); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="show-info">

        
        <a href="<?php echo e(route('users.select', $article->user->id)); ?>" class="show-seller-row">
            <div class="show-seller-avatar">
                <?php if($article->user->avatar): ?>
                    <img src="<?php echo e(asset('storage/avatars/'.$article->user->avatar)); ?>"
                         alt="<?php echo e($article->user->name); ?>" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span><?php echo e(substr($article->user->name,0,1)); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <div class="show-seller-name">
                    <?php echo e($article->user->name); ?>

                    <?php if($article->user->is_kyc_verified): ?>
                        <i class="bi bi-patch-check-fill text-info ms-1"></i>
                    <?php endif; ?>
                </div>
                <div class="show-seller-since">
                    Membre depuis <?php echo e($article->user->created_at->format('M Y')); ?>

                </div>
            </div>
            <i class="bi bi-chevron-right ms-auto text-muted"></i>
        </a>

        
        <h1 class="show-title"><?php echo e($article->name); ?></h1>

        <div class="show-price-row">
            <span class="show-price"><?php echo e(number_format($article->price, 0, ',', ' ')); ?> €</span>
            <?php if($article->city): ?>
                <span class="show-city"><i class="bi bi-geo-alt me-1"></i><?php echo e($article->city->name); ?></span>
            <?php endif; ?>
        </div>

        
        <div class="show-badges">
            <span class="show-badge show-badge-cat">
                <i class="bi bi-tag me-1"></i><?php echo e($article->category->name); ?>

            </span>
            <span class="show-badge show-badge-date">
                <i class="bi bi-clock me-1"></i><?php echo e($article->created_at->diffForHumans()); ?>

            </span>
        </div>

        
        <div class="show-cta">
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::id() !== $article->user_id): ?>
                    <?php if($existingConversation): ?>
                        <button class="btn-cta-primary" data-bs-toggle="modal" data-bs-target="#conversationModal">
                            <i class="bi bi-chat-left-text me-2"></i>Reprendre la conversation
                        </button>
                    <?php else: ?>
                        <button class="btn-cta-primary" data-bs-toggle="modal" data-bs-target="#messageModal">
                            <i class="bi bi-envelope-plus me-2"></i>Envoyer un message
                        </button>
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="btn-cta-primary">
                    <i class="bi bi-lock me-2"></i>Connectez-vous pour contacter
                </a>
            <?php endif; ?>
        </div>

        
        <div class="show-delivery">
            <?php if($article->type_remise === 'livraison'): ?>
                <div class="show-delivery-chip">
                    <i class="bi bi-truck text-primary me-2"></i>
                    <span>Livraison disponible</span>
                </div>
            <?php endif; ?>
            <div class="show-delivery-chip" data-bs-toggle="modal" data-bs-target="#handDeliveryInfoModal"
                 style="cursor:pointer;">
                <i class="bi bi-handshake text-success me-2"></i>
                <span>Remise en main propre</span>
                <i class="bi bi-info-circle text-muted ms-2 small"></i>
            </div>
        </div>

        
        <div class="show-share">
            <span class="show-share-label">Partager :</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(urlencode(url()->current())); ?>"
               target="_blank" class="show-share-btn" style="background:#1877F2">
                <i class="bi bi-facebook"></i>
            </a>
            <a href="https://api.whatsapp.com/send?text=<?php echo e(urlencode($article->name.' - '.url()->current())); ?>"
               target="_blank" class="show-share-btn" style="background:#25D366">
                <i class="bi bi-whatsapp"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo e(urlencode(url()->current())); ?>&text=<?php echo e(urlencode($article->name)); ?>"
               target="_blank" class="show-share-btn" style="background:#000">
                <i class="bi bi-twitter-x"></i>
            </a>
            <button onclick="copyToClipboard()" class="show-share-btn" style="background:#1e1b4b">
                <i class="bi bi-link-45deg"></i>
            </button>
        </div>

    </div>
</div>


<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-file-text me-2"></i>Description</h2>

    <?php
        $fullText   = $article->description;
        $shortText  = \Illuminate\Support\Str::limit($fullText, 300, '');
        $needsMore  = strlen($fullText) > 300;
    ?>

    <div class="show-description">
        <p id="descShort"><?php echo e($shortText); ?><?php if($needsMore): ?><span class="text-primary fw-600">… Lire plus</span><?php endif; ?></p>
        <?php if($needsMore): ?>
            <div id="descFull" style="display:none">
                <p><?php echo nl2br(e($fullText)); ?></p>
            </div>
            <button id="toggleDesc" class="btn-read-more">
                <span class="rm-more"><i class="bi bi-chevron-down me-1"></i>Lire plus</span>
                <span class="rm-less" style="display:none"><i class="bi bi-chevron-up me-1"></i>Lire moins</span>
            </button>
        <?php endif; ?>
    </div>
</div>


<?php if($article->vehicleDetail): ?>
<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-car-front me-2"></i>Caractéristiques</h2>
    <div class="show-vehicle-grid">
        <?php
            $vd = $article->vehicleDetail;
            $specs = [
                ['bi-bookmark',       'Marque/Modèle',     ($vd->make->name??'N/A').' / '.($vd->model->name??'N/A')],
                ['bi-calendar-date',  'Année',             $vd->year],
                ['bi-speedometer2',   'Kilométrage',       number_format($vd->km,0,',',' ').' km'],
                ['bi-fuel-pump',      'Carburant',         ucfirst($vd->fuel_type)],
                ['bi-gear-fill',      'Transmission',      ucfirst($vd->transmission)],
                ['bi-palette',        'Couleur',           $vd->color],
                ['bi-lightning-charge','Puissance DIN',    $vd->din_power ? $vd->din_power.' ch' : null],
                ['bi-file-text',      'Puissance Fiscale', $vd->fiscal_power ? $vd->fiscal_power.' CV' : null],
                ['bi-door-open',      'Portes',            $vd->number_of_doors],
                ['bi-people',         'Places',            $vd->number_of_seats],
                ['bi-gem',            'Finition',          $vd->finishing],
                ['bi-leaf',           'Norme Euro',        $vd->euro_standard?->label()],
            ];
        ?>
        <?php $__currentLoopData = $specs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($value): ?>
                <div class="show-spec-item">
                    <i class="bi <?php echo e($icon); ?> show-spec-icon"></i>
                    <div>
                        <div class="show-spec-label"><?php echo e($label); ?></div>
                        <div class="show-spec-value"><?php echo e($value); ?></div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<?php if($article->city && $article->city->latitude && $article->city->longitude): ?>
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
        <a href="<?php echo e(route('users.select', $article->user->id)); ?>" class="show-seller-full">
            <div class="show-seller-avatar-lg">
                <?php if($article->user->avatar): ?>
                    <img src="<?php echo e(asset('storage/avatars/'.$article->user->avatar)); ?>"
                         alt="<?php echo e($article->user->name); ?>" class="w-100 h-100 object-fit-cover">
                <?php else: ?>
                    <span><?php echo e(substr($article->user->name,0,1)); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <div class="show-seller-name-lg"><?php echo e($article->user->name); ?></div>
                <div class="show-seller-since">Membre depuis <?php echo e($article->user->created_at->format('M Y')); ?></div>
            </div>
        </a>

        <?php if($article->telephone || $article->email): ?>
            <div class="show-contact-collapse">
                <button class="btn-cta-outline w-100" data-bs-toggle="collapse"
                        data-bs-target="#contactCollapse">
                    <i class="bi bi-telephone-outbound me-2"></i>Afficher les contacts
                </button>
                <div class="collapse mt-3" id="contactCollapse">
                    <?php if($article->telephone): ?>
                        <a href="tel:<?php echo e($article->telephone); ?>" class="show-contact-link">
                            <i class="bi bi-telephone-fill me-2"></i><?php echo e($article->telephone); ?>

                        </a>
                    <?php endif; ?>
                    <?php if($article->email): ?>
                        <a href="mailto:<?php echo e($article->email); ?>" class="show-contact-link small text-muted">
                            <i class="bi bi-envelope-fill me-2"></i><?php echo e($article->email); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if(isset($sellerArticles) && $sellerArticles->isNotEmpty()): ?>
        <h3 class="show-subsection-title mt-4">Autres annonces de <?php echo e($article->user->name); ?></h3>
        <div class="show-hscroll">
            <?php $__currentLoopData = $sellerArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('articles.show', $sa)); ?>" class="show-hcard">
                    <div class="show-hcard-img">
                        <img src="<?php echo e($sa->main_photo); ?>" alt="<?php echo e($sa->name); ?>">
                    </div>
                    <div class="show-hcard-body">
                        <div class="show-hcard-name"><?php echo e($sa->name); ?></div>
                        <div class="show-hcard-price"><?php echo e(number_format($sa->price,0,',',' ')); ?> €</div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>


<?php if(isset($similarArticles) && $similarArticles->isNotEmpty()): ?>
<div class="show-section">
    <h2 class="show-section-title"><i class="bi bi-stars me-2"></i>Annonces similaires</h2>
    <div class="show-hscroll">
        <?php $__currentLoopData = $similarArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('articles.show', $sa->id)); ?>" class="show-hcard">
                <div class="show-hcard-img">
                    <img src="<?php echo e($sa->main_photo); ?>" alt="<?php echo e($sa->name); ?>">
                    <span class="show-hcard-badge"><?php echo e(number_format($sa->price,0,',',' ')); ?> €</span>
                </div>
                <div class="show-hcard-body">
                    <div class="show-hcard-name"><?php echo e($sa->name); ?></div>
                    <div class="show-hcard-city"><i class="bi bi-geo-alt me-1"></i><?php echo e($sa->city->name ?? ''); ?></div>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<div class="show-section show-actions-bottom">
    <a href="<?php echo e(route('articles.index')); ?>" class="btn-cta-outline">
        <i class="bi bi-arrow-left me-2"></i>Retour aux articles
    </a>
    <?php if(auth()->guard()->check()): ?>
        <?php if(Auth::id() !== $article->user_id): ?>
            <button class="btn-report" data-bs-toggle="modal" data-bs-target="#reportModal">
                <i class="bi bi-exclamation-triangle me-2"></i>Signaler
            </button>
        <?php endif; ?>
    <?php endif; ?>
</div>


<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">
        <i class="bi bi-x-lg"></i>
    </button>
    <img id="lightboxImg" src="" alt="Image agrandie">
</div>


<?php echo $__env->make('articles.partials.message_modal_new', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('articles.partials.conversation_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div class="modal fade" id="handDeliveryInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-700"><i class="bi bi-handshake me-2 text-success"></i>Remise en main propre</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0 d-flex gap-3">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width:28px;height:28px;flex-shrink:0">1</span>
                        <span>Convenez d'un lieu public pour le rendez-vous.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex gap-3">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width:28px;height:28px;flex-shrink:0">2</span>
                        <span class="fw-700">Vérifiez l'article scrupuleusement sur place.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex gap-3">
                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width:28px;height:28px;flex-shrink:0">3</span>
                        <span>Finalisez via la plateforme pour débloquer les fonds.</span>
                    </li>
                </ul>
                <div class="alert alert-primary border-0 rounded-3 mt-3 small mb-0">
                    <i class="bi bi-shield-lock me-2"></i>Utilisez notre paiement sécurisé pour rester protégé.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button class="btn btn-primary rounded-pill px-4 w-100" data-bs-dismiss="modal">Compris !</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="reportArticleForm" action="<?php echo e(route('reports.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-700 text-danger"><i class="bi bi-exclamation-octagon me-2"></i>Signaler</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <select class="form-select mb-3" name="reason" required>
                        <option value="" disabled selected>Choisissez une raison…</option>
                        <option value="fake_item">Objet contrefait</option>
                        <option value="inappropriate_content">Contenu choquant</option>
                        <option value="scam">Arnaque / Fraude</option>
                        <option value="spam">Spam ou doublon</option>
                        <option value="illegal_item">Produit interdit</option>
                        <option value="other">Autre</option>
                    </select>
                    <textarea class="form-control" name="description" rows="3" placeholder="Détails…"></textarea>
                </div>
                <div class="modal-footer border-0 justify-content-between">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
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
   SHOW PAGE — Design System
   ============================================= */
:root {
    --indigo:       #4f46e5;
    --indigo-dark:  #1e1b4b;
    --indigo-soft:  #eef2ff;
    --emerald:      #10b981;
    --gray:         #64748b;
    --light:        #f8fafc;
    --radius:       1.25rem;
    --shadow:       0 4px 24px rgba(79,70,229,0.10);
    --shadow-lg:    0 8px 40px rgba(79,70,229,0.15);
      --primary-color: #4f46e5;
        --primary-color-rgb: 79, 70, 229;
        --secondary-color: #10b981;
}

/* Layout général */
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

/* === GALERIE === */
.show-gallery { display: flex; flex-direction: column; gap: .75rem; }

.show-main-img-wrap {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    background: #f1f5f9;
    aspect-ratio: 4/3;
    cursor: zoom-in;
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
    color: white;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: .78rem;
    font-weight: 700;
    backdrop-filter: blur(4px);
    z-index: 3;
}

.show-fav-btn {
    position: absolute; top: 12px; right: 12px;
    z-index: 3;
}

.btn-fav-circle {
    width: 40px; height: 40px;
    background: rgba(255,255,255,.9);
    border: none; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,.15);
    transition: transform .2s;
    backdrop-filter: blur(4px);
}
.btn-fav-circle:hover { transform: scale(1.15); }

.show-zoom-hint {
    position: absolute; bottom: 12px; right: 12px;
    background: rgba(0,0,0,.5);
    color: white;
    font-size: .72rem;
    padding: 4px 10px;
    border-radius: 50px;
    pointer-events: none;
    backdrop-filter: blur(3px);
}

.show-thumbnails {
    display: flex; gap: .5rem; overflow-x: auto;
    scrollbar-width: none;
}
.show-thumbnails::-webkit-scrollbar { display: none; }

.show-thumb {
    width: 70px; height: 70px;
    object-fit: cover;
    border-radius: .6rem;
    cursor: pointer;
    border: 2px solid transparent;
    transition: border-color .2s, transform .2s;
    flex-shrink: 0;
}
.show-thumb.active,
.show-thumb:hover { border-color: var(--indigo); transform: scale(1.05); }

/* === INFOS === */
.show-info {
    display: flex; flex-direction: column; gap: 1rem;
}

.show-seller-row {
    display: flex; align-items: center; gap: .75rem;
    padding: .75rem 1rem;
    background: var(--light);
    border-radius: var(--radius);
    text-decoration: none;
    border: 1px solid #e2e8f0;
    transition: box-shadow .2s;
}
.show-seller-row:hover { box-shadow: var(--shadow); }

.show-seller-avatar {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: var(--indigo);
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 1.1rem;
    overflow: hidden; flex-shrink: 0;
}

.show-seller-name { font-weight: 700; color: var(--indigo-dark); font-size: .95rem; }
.show-seller-since { font-size: .75rem; color: var(--gray); }

.show-title {
    font-size: clamp(1.4rem, 3vw, 2rem);
    font-weight: 800;
    color: var(--indigo-dark);
    line-height: 1.2;
    margin: 0;
}

.show-price-row {
    display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
}

.show-price {
    font-size: clamp(1.6rem, 4vw, 2.2rem);
    font-weight: 800;
    color: var(--indigo);
}

.show-city {
    background: var(--light);
    border: 1px solid #e2e8f0;
    border-radius: 50px;
    padding: 4px 12px;
    font-size: .82rem;
    color: var(--gray);
}

.show-badges { display: flex; flex-wrap: wrap; gap: .5rem; }

.show-badge {
    padding: 5px 12px;
    border-radius: 50px;
    font-size: .78rem;
    font-weight: 600;
}
.show-badge-cat  { background: var(--indigo-soft); color: var(--indigo); }
.show-badge-date { background: #f1f5f9; color: var(--gray); }

/* CTA */
.btn-cta-primary {
    display: flex; align-items: center; justify-content: center;
    background: var(--indigo);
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
    background: var(--indigo-dark);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79,70,229,.3);
}

.btn-cta-outline {
    display: inline-flex; align-items: center;
    border: 2px solid #e2e8f0;
    background: white;
    color: var(--gray);
    border-radius: 50px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: .9rem;
    text-decoration: none;
    transition: all .2s;
    cursor: pointer;
}
.btn-cta-outline:hover {
    border-color: var(--indigo);
    color: var(--indigo);
}

/* Livraison */
.show-delivery { display: flex; flex-wrap: wrap; gap: .5rem; }

.show-delivery-chip {
    display: inline-flex; align-items: center;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 50px;
    padding: 6px 14px;
    font-size: .82rem;
    font-weight: 600;
    color: #166534;
}

/* Partage */
.show-share {
    display: flex; align-items: center; gap: .5rem; flex-wrap: wrap;
}
.show-share-label { font-size: .82rem; color: var(--gray); font-weight: 600; }

.show-share-btn {
    width: 36px; height: 36px;
    border-radius: 50%;
    border: none;
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    text-decoration: none;
    transition: transform .2s, box-shadow .2s;
    cursor: pointer;
}
.show-share-btn:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,.2); }

/* === SECTIONS === */
.show-section {
    max-width: 1200px;
    margin: 0 auto 2rem;
    padding: 0 1rem;
}

.show-section-title {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--indigo-dark);
    margin-bottom: 1rem;
    padding-bottom: .5rem;
    border-bottom: 2px solid var(--indigo-soft);
}

.show-subsection-title {
    font-size: .95rem;
    font-weight: 700;
    color: var(--indigo-dark);
}

/* Description */
.show-description {
    background: var(--light);
    border-radius: var(--radius);
    padding: 1.25rem;
    color: var(--gray);
    line-height: 1.8;
    font-size: .95rem;
}

.btn-read-more {
    background: none; border: none;
    color: var(--indigo);
    font-weight: 600;
    font-size: .88rem;
    cursor: pointer;
    margin-top: .5rem;
    padding: 0;
}

/* Véhicule */
.show-vehicle-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: .75rem;
}

.show-spec-item {
    display: flex; align-items: flex-start; gap: .75rem;
    background: var(--light);
    border-radius: .75rem;
    padding: .875rem;
    border: 1px solid #e2e8f0;
}

.show-spec-icon {
    font-size: 1.1rem;
    color: var(--indigo);
    margin-top: 2px;
    flex-shrink: 0;
}

.show-spec-label { font-size: .72rem; color: var(--gray); font-weight: 600; text-transform: uppercase; }
.show-spec-value { font-size: .9rem; color: var(--indigo-dark); font-weight: 700; }

/* Carte */
.show-map-wrap {
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
}
#map { height: 300px; width: 100%; }

/* Vendeur */
.show-seller-card {
    background: var(--light);
    border-radius: var(--radius);
    padding: 1.5rem;
    border: 1px solid #e2e8f0;
}

.show-seller-full {
    display: flex; align-items: center; gap: 1rem;
    text-decoration: none; margin-bottom: 1rem;
}

.show-seller-avatar-lg {
    width: 64px; height: 64px;
    border-radius: 50%;
    background: var(--indigo);
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 800; font-size: 1.6rem;
    overflow: hidden; flex-shrink: 0;
    border: 3px solid var(--indigo-soft);
}

.show-seller-name-lg { font-weight: 800; color: var(--indigo-dark); font-size: 1.1rem; }

.show-contact-link {
    display: flex; align-items: center;
    color: var(--indigo-dark);
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    padding: .5rem 0;
    border-bottom: 1px solid #f1f5f9;
}

/* Scroll horizontal */
.show-hscroll {
    display: flex;
    overflow-x: auto;
    gap: .875rem;
    padding-bottom: .5rem;
    scrollbar-width: none;
}
.show-hscroll::-webkit-scrollbar { display: none; }

.show-hcard {
    flex: 0 0 160px;
    text-decoration: none;
    border-radius: .875rem;
    overflow: hidden;
    background: white;
    border: 1px solid #e2e8f0;
    transition: transform .2s, box-shadow .2s;
}
.show-hcard:hover { transform: translateY(-4px); box-shadow: var(--shadow); }

.show-hcard-img {
    position: relative;
    height: 120px;
    overflow: hidden;
}
.show-hcard-img img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .3s;
}
.show-hcard:hover .show-hcard-img img { transform: scale(1.07); }

.show-hcard-badge {
    position: absolute; bottom: 6px; right: 6px;
    background: white;
    color: var(--indigo);
    font-size: .72rem; font-weight: 700;
    padding: 2px 8px;
    border-radius: 50px;
    box-shadow: 0 2px 6px rgba(0,0,0,.15);
}

.show-hcard-body { padding: .625rem; }
.show-hcard-name  { font-size: .82rem; font-weight: 700; color: var(--indigo-dark); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.show-hcard-price { font-size: .85rem; font-weight: 800; color: var(--indigo); }
.show-hcard-city  { font-size: .72rem; color: var(--gray); }

/* Actions bas */
.show-actions-bottom {
    display: flex; align-items: center; gap: 1rem;
    flex-wrap: wrap;
}

.btn-report {
    display: inline-flex; align-items: center;
    background: #fff1f2;
    color: #e11d48;
    border: 1px dashed #fecdd3;
    border-radius: 50px;
    padding: 10px 20px;
    font-size: .85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
}
.btn-report:hover { background: #ffe4e6; border-style: solid; }

/* === LIGHTBOX === */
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
.lightbox.open { display: flex; }

.lightbox img {
    max-width: 95vw;
    max-height: 95vh;
    object-fit: contain;
    border-radius: .5rem;
    cursor: default;
}

.lightbox-close {
    position: absolute; top: 1rem; right: 1rem;
    background: rgba(255,255,255,.15);
    border: none;
    color: white;
    width: 44px; height: 44px;
    border-radius: 50%;
    font-size: 1.2rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    backdrop-filter: blur(4px);
    transition: background .2s;
}
.lightbox-close:hover { background: rgba(255,255,255,.3); }

</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeLightbox();
    });

    document.getElementById('lightboxImg')?.addEventListener('click', e => e.stopPropagation());

    // === Lire plus/moins ===
    document.getElementById('toggleDesc')?.addEventListener('click', function () {
        const full    = document.getElementById('descFull');
        const short   = document.getElementById('descShort');
        const more    = this.querySelector('.rm-more');
        const less    = this.querySelector('.rm-less');
        const open    = full.style.display === 'none';
        full.style.display  = open ? 'block' : 'none';
        short.style.display = open ? 'none'  : 'block';
        more.style.display  = open ? 'none'  : 'inline';
        less.style.display  = open ? 'inline': 'none';
    });

    // === Carte Leaflet ===
    <?php if($article->city && $article->city->latitude && $article->city->longitude): ?>
        const map = L.map('map').setView([<?php echo e($article->city->latitude); ?>, <?php echo e($article->city->longitude); ?>], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([<?php echo e($article->city->latitude); ?>, <?php echo e($article->city->longitude); ?>])
            .addTo(map)
            .bindPopup('<b><?php echo e($article->city->name); ?></b>')
            .openPopup();
    <?php endif; ?>

    // === Copier lien ===
    window.copyToClipboard = function() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            Swal.fire({ icon:'success', title:'Lien copié !', timer:1500, showConfirmButton:false });
        });
    };

    // === Favori AJAX ===
    const favForm = document.getElementById('favorite-form-show');
    if (favForm) {
        const heartIcon   = favForm.querySelector('i');
        const methodInput = favForm.querySelector('[name="_method"]');
        const csrfToken   = document.querySelector('meta[name="csrf-token"]').content;

        favForm.addEventListener('submit', function(e) {
            e.preventDefault();
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({ _token: csrfToken, _method: methodInput.value })
            })
            .then(r => r.json())
            .then(data => {
                if (data.action === 'added') {
                    heartIcon.className = 'bi bi-heart-fill text-danger';
                    heartIcon.dataset.action = 'remove';
                    methodInput.value = 'DELETE';
                    favForm.action = '<?php echo e(route('articles.unfavorite', $article)); ?>';
                } else {
                    heartIcon.className = 'bi bi-heart';
                    heartIcon.dataset.action = 'add';
                    methodInput.value = 'POST';
                    favForm.action = '<?php echo e(route('articles.favorite', $article)); ?>';
                }
            });
        });
    }

    // === Signalement AJAX ===
    document.getElementById('reportArticleForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Envoi…';

        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': this.querySelector('[name="_token"]').value,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                article_id:  this.querySelector('[name="article_id"]').value,
                reason:      this.querySelector('[name="reason"]').value,
                description: this.querySelector('[name="description"]').value,
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok || data.success) {
                Swal.fire({ icon:'success', title:'Signalement envoyé', timer:2000, showConfirmButton:false });
                bootstrap.Modal.getInstance(document.getElementById('reportModal'))?.hide();
                this.reset();
            } else {
                Swal.fire('Erreur', data.message || 'Une erreur est survenue.', 'error');
            }
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send me-2"></i>Envoyer';
        });
    });

});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app3', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/articles/show.blade.php ENDPATH**/ ?>