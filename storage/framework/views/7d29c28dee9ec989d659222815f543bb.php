

<?php $__env->startSection('content'); ?>
<div class="conversation-container">

    <div class="conversation-header bg-primary text-white p-3 rounded-top">
        <div class="d-flex align-items-center">
            <a href="<?php echo e(url()->previous()); ?>" class="text-white me-3">
                <i class="bi bi-arrow-left fs-4"></i>
            </a>
            <h1 class="h5 mb-0 fw-bold">Mes conversations</h1>
        </div>
    </div>

    <ul class="nav nav-tabs nav-fill bg-light">
        <li class="nav-item">
            <a class="nav-link <?php if($activeTab === 'article'): ?> active <?php endif; ?>" 
               href="<?php echo e(route('messages.index', ['tab' => 'article'])); ?>">
                Articles
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php if($activeTab === 'echange'): ?> active <?php endif; ?>" 
               href="<?php echo e(route('messages.index', ['tab' => 'echange'])); ?>">
                Échanges & Dons
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <!-- ARTICLES -->
        <div class="tab-pane fade <?php if($activeTab === 'article'): ?> show active <?php endif; ?>">
            <?php $__empty_1 = true; $__currentLoopData = $articleConversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php $item = $conv->item; if (!$item) continue; ?>
              <div class="conversation-wrapper">
            <a href="<?php echo e(route('messages.show_conversation', $conv->id)); ?>" 
               class="conversation-item d-flex align-items-center p-3 text-decoration-none <?php echo e($conv->unread_count > 0 ? 'bg-light' : ''); ?>">
                
                <div class="me-3 position-relative">
                    <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                         class="rounded-circle border" style="width: 70px; height: 70px; object-fit: cover;">
                    <?php if($conv->unread_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo e($conv->unread_count); ?>

                        </span>
                    <?php endif; ?>
                </div>

                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 text-dark <?php echo e($conv->unread_count > 0 ? 'fw-bold' : ''); ?>">
                            <i class="bi bi-tags-fill text-success small me-1"></i>
                            <?php echo e($item->name); ?>

                        </h6>
                        <small class="text-muted">
                            <?php echo e($conv->latest_message?->created_at->diffForHumans()); ?>

                        </small>
                    </div>
                    
 <div class="d-flex justify-content-between align-items-center mb-1">
        <p class="mb-0 small">
            <span class="text-primary fw-medium"><?php echo e($conv->interlocutor->name); ?></span>
        </p>
        
        <small class="text-muted" style="font-size: 0.7rem;">
            <i class="bi bi-circle-fill <?php echo e($conv->interlocutor->is_online ? 'text-success' : 'text-secondary'); ?>" style="font-size: 0.45rem;"></i>
            <?php if($conv->interlocutor->is_online): ?>
                En ligne
            <?php else: ?>
                <?php echo e($conv->interlocutor->last_seen ? $conv->interlocutor->last_seen->diffForHumans() : 'Hors-ligne'); ?>

            <?php endif; ?>
        </small>
    </div>

    
    <p class="mb-0 <?php echo e($conv->unread_count > 0 ? 'text-dark fw-medium unread-shimmer' : 'text-muted'); ?> small">
        <?php echo e(Str::limit($conv->latest_message?->content ?? 'Aucun message...', 50)); ?>

    </p>
                </div>
            </a>
            <hr class="my-0 opacity-25">
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1"></i>
            <p>Aucune conversation d'article</p>
        </div>
    <?php endif; ?>
</div>

        <!-- ÉCHANGES + DONS -->
<div class="tab-pane fade <?php if($activeTab === 'echange'): ?> show active <?php endif; ?>">
    <?php $__empty_1 = true; $__currentLoopData = $exchangeDonConversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php 
            $item = $conv->item; 
            if (!$item) continue; 
            $route = $conv->item_type === 'donation' 
                ? 'messages.show_donation' 
                : 'messages.show_exchange_conversation';
        ?>
        <div class="conversation-wrapper">
            <a href="<?php echo e(route($route, $conv->id)); ?>" 
               class="conversation-item d-flex align-items-center p-3 text-decoration-none <?php echo e($conv->unread_count > 0 ? 'bg-light' : ''); ?>">
                
                <div class="me-3 position-relative">
                    <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                         class="rounded-circle border" style="width: 70px; height: 70px; object-fit: cover;">
                    <?php if($conv->unread_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo e($conv->unread_count); ?>

                        </span>
                    <?php endif; ?>
                </div>

                <div class="flex-grow-1">
                    
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 text-dark <?php echo e($conv->unread_count > 0 ? 'fw-bold' : ''); ?>">
                            <?php if($conv->item_type === 'donation'): ?>
                                <i class="bi bi-gift-fill text-danger small me-1"></i>
                            <?php else: ?>
                                <i class="bi bi-arrow-repeat text-warning small me-1"></i>
                            <?php endif; ?>
                            <?php echo e($item->name); ?>

                        </h6>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <?php echo e($conv->latest_message?->created_at->diffForHumans()); ?>

                        </small>
                    </div>

                    
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-primary small fw-medium"><?php echo e($conv->interlocutor->name); ?></span>
                        
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="bi bi-circle-fill <?php echo e($conv->interlocutor->is_online ? 'text-success' : 'text-secondary'); ?>" style="font-size: 0.45rem;"></i>
                            <?php if($conv->interlocutor->is_online): ?>
                                En ligne
                            <?php else: ?>
                                <?php echo e($conv->interlocutor->last_seen ? $conv->interlocutor->last_seen->diffForHumans() : ''); ?>

                            <?php endif; ?>
                        </small>
                    </div>
                    
                    
                    <p class="mb-0 <?php echo e($conv->unread_count > 0 ? 'text-dark fw-medium unread-shimmer' : 'text-muted'); ?> small">
                        <?php echo e(Str::limit($conv->latest_message?->content ?? '...', 40)); ?>

                    </p>
                </div>
            </a>
            <hr class="my-0 opacity-25">
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-gift fs-1"></i>
            <p>Aucune conversation Échange ou Don</p>
        </div>
    <?php endif; ?>
</div>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<style>
    /* Animation de brillance pour les messages non lus */
.unread-shimmer {
    position: relative;
    display: inline-block; /* Important pour l'alignement du dégradé */
    background: linear-gradient(
        to right, 
        #212529 0%,    /* Couleur du texte (sombre) */
        #212529 40%,   /* Couleur du texte */
        #e60303 50%,   /* Le reflet brillant (blanc) */
        #212529 60%,   /* Retour à la couleur du texte */
        #212529 100%
    );
    background-size: 200% auto;
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shimmer-text 3s linear infinite;
}

@keyframes shimmer-text {
    0% { background-position: 100% 0; }
    100% { background-position: -100% 0; }
}

/* Optionnel : On accentue le fond pour les non-lus */
.conversation-item.bg-light {
    border-left: 4px solid #d90f0f; /* Petite barre à gauche pour marquer le non-lu */
    background-color: rgba(214, 6, 6, 0.03) !important;
}
.badge.bg-danger {
    animation: pulse-red 2s infinite;
    box-shadow: 0 0 0 0 rgba(242, 9, 32, 0.7);
}

@keyframes pulse-red {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(218, 5, 27, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(177, 7, 24, 0); }
}
    /* Vos styles existants */
    .conversation-container { 
        max-width: 700px; 
        margin: 0 auto; 
        box-shadow: 0 2px 15px rgba(0,0,0,0.1); 
        border-radius: 10px; 
        overflow: hidden; 
    }

    .conversation-avatar-link {
        position: relative; 
        display: block; 
    }

    .online-badge {
        width: 14px;  /* Taille du badge */
        height: 14px; /* Taille du badge */
        border: 2px solid #fff !important; /* Bordure blanche pour contraste */
        box-shadow: 0 0 0 1px rgba(0,0,0,0.2); /* Légère ombre pour le faire ressortir */
        z-index: 10; /* S'assurer qu'il est au-dessus d'autres éléments */
        bottom: 0px; /* Positionnement par rapport au coin inférieur droit de l'avatar */
        right: 0px; 
    }

    /* Styles spécifiques pour le glissement (swipe) */
    .conversation-swipe-container {
        overflow: hidden; /* Cache les éléments qui dépassent horizontalement */
        position: relative;
        height: auto; 
        min-height: 400px; /* Hauteur minimale pour éviter le collapse */
    }

    .conversation-swipe-inner {
        display: flex; /* Permet aux panneaux d'être côte à côte */
        width: 200%; /* Contient 2 panneaux de 100% */
        transition: transform 0.3s ease-in-out; /* Pour l'animation de glissement */
    }

    .conversation-list-pane {
        flex: 0 0 50%; /* Chaque panneau prend 50% de la largeur du .conversation-swipe-inner */
        max-width: 50%;
        width: 50%;
        padding-top: 15px; 
        background-color: #fff; 
        overflow-y: auto; 
        max-height: calc(100vh - 200px); 
        /* Retiré les styles de positionnement absolu et d'opacité gérés par JS */
    }
    
    .empty-state {
        padding: 30px; 
        background-color: #f8f9fa; 
        border-radius: 8px;
        margin-top: 20px; 
        color: #6c757d;
    }
    .empty-state i {
        color: #adb5bd;
    }
    .empty-state p {
        margin-bottom: 15px;
    }

    @media (max-width: 576px) {
        .nav-tabs .nav-link {
            font-size: 0.85rem;
            padding: 0.75rem 0.5rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation des conversations (votre code existant)
        const conversationWrappers = document.querySelectorAll('.conversation-wrapper');
        
        conversationWrappers.forEach(wrapper => {
            wrapper.addEventListener('mouseenter', function() {
                this.querySelector('.conversation-item').style.transform = 'translateX(5px)';
                this.querySelector('.conversation-avatar').style.boxShadow = '0 4px 10px rgba(0,0,0,0.15)';
            });
            
            wrapper.addEventListener('mouseleave', function() {
                this.querySelector('.conversation-item').style.transform = 'translateX(0)';
                this.querySelector('.conversation-avatar').style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
            });

            wrapper.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.98)';
            });
            
            wrapper.addEventListener('mouseup', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // --- Logique de Swipe pour les onglets ---
        const conversationTabContent = document.getElementById('conversationTabContent');
        const conversationSwipeInner = conversationTabContent.querySelector('.conversation-swipe-inner'); // Obtenez le conteneur interne
        const articleTabPane = document.getElementById('articles');
        const exchangeTabPane = document.getElementById('echanges');

        let startX;
        let activeTabIndex = "<?php echo e($activeTab); ?>" === 'article' ? 0 : 1;
        const panes = [articleTabPane, exchangeTabPane];

        function setTransform(animate = true) {
            if (animate) {
                conversationSwipeInner.style.transition = 'transform 0.3s ease-in-out';
            } else {
                conversationSwipeInner.style.transition = 'none';
            }
            conversationSwipeInner.style.transform = `translateX(${-activeTabIndex * 50}%)`; // 50% car 2 panneaux dans 200%
            updateActiveTabClasses(); // Assurez-vous que les classes actives sont à jour
        }

        // Fonction pour mettre à jour les classes 'active' sur les liens d'onglets
        function updateActiveTabLinks(index) {
            document.querySelectorAll('#conversationTabs .nav-link').forEach((link, i) => {
                if (i === index) {
                    link.classList.add('active');
                    link.setAttribute('aria-selected', 'true');
                } else {
                    link.classList.remove('active');
                    link.setAttribute('aria-selected', 'false');
                }
            });
        }
        
        // Fonction pour mettre à jour les classes 'active' sur les panneaux
        function updateActiveTabClasses() {
            panes.forEach((pane, i) => {
                if (i === activeTabIndex) {
                    pane.classList.add('show', 'active');
                } else {
                    pane.classList.remove('show', 'active');
                }
            });
        }

        // Initialisation de la position et des classes
        setTransform(false); // Pas d'animation au chargement
        updateActiveTabLinks(activeTabIndex); // Mettre à jour les onglets de navigation

        // Fonction pour activer un onglet
        function activateTab(index) {
            activeTabIndex = index;
            setTransform(); 
            updateActiveTabLinks(index);
            updateUrlForActiveTab();
        }

        // Écouteurs de clic sur les onglets
        document.getElementById('articles-tab').addEventListener('click', function(e) {
            e.preventDefault();
            activateTab(0);
        });

        document.getElementById('echanges-tab').addEventListener('click', function(e) {
            e.preventDefault();
            activateTab(1);
        });

        // Gestion du swipe tactile
        conversationSwipeInner.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            conversationSwipeInner.style.transition = 'none'; // Désactiver la transition pendant le glisser
        });

        conversationSwipeInner.addEventListener('touchmove', (e) => {
            if (startX === undefined) return;
            const currentX = e.touches[0].clientX;
            const diffX = currentX - startX;
            
            let newTranslate = -activeTabIndex * 50 + (diffX / conversationTabContent.offsetWidth) * 50;

            if (newTranslate > 0) newTranslate = 0; 
            if (newTranslate < -(panes.length -1) * 50) newTranslate = -(panes.length -1) * 50; 
            
            conversationSwipeInner.style.transform = `translateX(${newTranslate}%)`;
        });

        conversationSwipeInner.addEventListener('touchend', (e) => {
            if (startX === undefined) return;
            const endX = e.changedTouches[0].clientX;
            const diffX = endX - startX;
            startX = undefined;
            conversationSwipeInner.style.transition = 'transform 0.3s ease-in-out'; // Réactiver la transition

            const threshold = 50; // Distance en pixels pour déclencher le changement d'onglet

            if (diffX > threshold && activeTabIndex > 0) { // Swipe vers la droite
                activateTab(activeTabIndex - 1);
            } else if (diffX < -threshold && activeTabIndex < panes.length - 1) { // Swipe vers la gauche
                activateTab(activeTabIndex + 1);
            } else {
                setTransform(); // Retour à la position de l'onglet actif si pas assez swipé
            }
        });

        // Met à jour l'URL sans recharger la page
        function updateUrlForActiveTab() {
            let newUrl;
            if (activeTabIndex === 0) {
                newUrl = "<?php echo e(route('messages.index', ['tab' => 'article'])); ?>";
            } else {
                newUrl = "<?php echo e(route('messages.index', ['tab' => 'echange'])); ?>";
            }
            window.history.pushState({}, '', newUrl);
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/conversation_index.blade.php ENDPATH**/ ?>