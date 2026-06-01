

<?php $__env->startSection('content'); ?>

<?php if(!$article): ?>

    <div class="chat-v2-shell">
        <div class="chat-v2-panel">
            <div class="chat-v2-panel-title">Article plus disponible</div>
            <p class="chat-v2-panel-text">
                Cette annonce a été supprimée ou n’est plus accessible.
            </p>
        </div>
    </div>

<?php else: ?>

<?php
   

    $currentUserId = auth()->id();
    $isSeller = $currentUserId === $article->user_id;
    $order = $article->order;
    $shipping = $order?->shipping ?? null;
    $articleStatus = is_object($article->status) ? $article->status->value : $article->status;
    $hasOrder = $order !== null;
    $isBuyer = $hasOrder && (int) $currentUserId === (int) $order->user_id;

    $deliveryMode = $shipping?->provider
        ?? $order?->delivery_method
        ?? $article->delivery_method
        ?? 'unknown';

    $isMainPropre = $deliveryMode === 'main_propre';

    $userOffer = auth()->check()
        ? auth()->user()->offers()->where('article_id', $article->id)->latest()->first()
        : null;

    $paidTransaction = $article->transactions()
        ->where('buyer_id', $currentUserId)
        ->where('status', 'paid')
        ->first();

    $latestAppointment = $shipping?->handoverAppointments()?->latest('appointment_at')->first();

    $pendingOffers = $isSeller
        ? $article->offers()
            ->where('is_accepted', false)
            ->where('is_rejected', false)
            ->whereNotNull('expired_at')
            ->with('user')
            ->latest()
            ->get()
        : collect();

    $statusUi = [
        'label' => 'Conversation active',
        'variant' => 'neutral',
        'icon' => 'bi bi-chat-dots',
        'desc' => 'Discutez sereinement avec votre interlocuteur à propos de cet article.',
    ];

    if ($isSeller) {
        if ($articleStatus === 'delivered') {
            $statusUi = [
                'label' => 'Transaction terminée',
                'variant' => 'success',
                'icon' => 'bi bi-trophy',
                'desc' => 'L’article a été remis avec succès.',
            ];
        } elseif ($hasOrder && $shipping && $isMainPropre && $latestAppointment && $latestAppointment->status === 'accepted') {
            $statusUi = [
                'label' => 'Rendez-vous confirmé',
                'variant' => 'success',
                'icon' => 'bi bi-calendar-check',
                'desc' => 'Le rendez-vous est validé. Vous pouvez finaliser la remise.',
            ];
        } elseif ($hasOrder && $shipping && $isMainPropre) {
            $statusUi = [
                'label' => 'Planification en cours',
                'variant' => 'info',
                'icon' => 'bi bi-calendar-event',
                'desc' => 'Organisez la remise directement dans cette conversation.',
            ];
        } elseif ($hasOrder && $articleStatus === 'sold') {
            $statusUi = [
                'label' => 'Paiement reçu',
                'variant' => 'success',
                'icon' => 'bi bi-cash-coin',
                'desc' => 'Confirmez la disponibilité pour lancer la suite.',
            ];
        } elseif ($pendingOffers->isNotEmpty()) {
            $statusUi = [
                'label' => 'Offres en attente',
                'variant' => 'warning',
                'icon' => 'bi bi-hourglass-split',
                'desc' => 'Vous avez des offres à consulter.',
            ];
        }
    } else {
        if ($paidTransaction && $paidTransaction->shipping_method === 'main_propre') {
            if ($shipping && $shipping->status === 'delivered') {
                $statusUi = [
                    'label' => 'Transaction terminée',
                    'variant' => 'success',
                    'icon' => 'bi bi-check-circle',
                    'desc' => 'L’article a bien été remis en main propre.',
                ];
            } elseif ($latestAppointment && $latestAppointment->status === 'accepted') {
                $statusUi = [
                    'label' => 'Rendez-vous confirmé',
                    'variant' => 'success',
                    'icon' => 'bi bi-calendar-check',
                    'desc' => 'Le rendez-vous est validé. Il ne reste plus qu’à se retrouver.',
                ];
            } else {
                $statusUi = [
                    'label' => 'En attente du vendeur',
                    'variant' => 'warning',
                    'icon' => 'bi bi-clock-history',
                    'desc' => 'Le vendeur doit encore proposer un rendez-vous.',
                ];
            }
        } elseif ($paidTransaction && $paidTransaction->shipping_method !== 'main_propre') {
            if ($articleStatus === 'delivered') {
                $statusUi = [
                    'label' => 'Colis reçu',
                    'variant' => 'success',
                    'icon' => 'bi bi-box-seam',
                    'desc' => 'La livraison est terminée.',
                ];
            } elseif ($articleStatus === 'shipped') {
                $statusUi = [
                    'label' => 'Colis expédié',
                    'variant' => 'info',
                    'icon' => 'bi bi-truck',
                    'desc' => 'Votre colis est en cours d’acheminement.',
                ];
            } else {
                $statusUi = [
                    'label' => 'Paiement confirmé',
                    'variant' => 'info',
                    'icon' => 'bi bi-credit-card',
                    'desc' => 'Le vendeur prépare l’expédition.',
                ];
            }
        } elseif ($userOffer?->is_accepted && ! $userOffer->isPaid()) {
            $statusUi = [
                'label' => 'Offre acceptée',
                'variant' => 'success',
                'icon' => 'bi bi-check2-circle',
                'desc' => 'Votre offre a été acceptée. Vous pouvez payer.',
            ];
        } elseif ($userOffer && ! $userOffer->is_accepted && ! $userOffer->is_rejected) {
            $statusUi = [
                'label' => 'Offre envoyée',
                'variant' => 'warning',
                'icon' => 'bi bi-send-check',
                'desc' => 'Votre offre est en attente de réponse.',
            ];
        }
    }
?>

<div class="chat-v2-shell">

    
    
    <div class="chat-v2-topbar">
        <div class="chat-v2-topbar-inner">
            <a href="<?php echo e(url()->previous()); ?>" class="chat-v2-icon-btn">
                <i class="bi bi-chevron-left"></i>
            </a>

            <a href="<?php echo e(route('articles.show', $article->id)); ?>" class="chat-v2-product-card">
                <img
                    src="<?php echo e($article->photos->first()?->url ?? asset('images/default.png')); ?>"
                    alt="<?php echo e($article->name); ?>"
                    class="chat-v2-product-image"
                >
                <div class="chat-v2-product-meta">
                    <div class="chat-v2-product-name"><?php echo e(Str::limit($article->name, 34)); ?></div>
                    <div class="chat-v2-product-subline">
                        <span class="chat-v2-product-price"><?php echo e(number_format($article->price, 0, ',', ' ')); ?> €</span>
                        <span class="chat-v2-dot"></span>
                        <span class="chat-v2-product-link-label">Voir l’annonce</span>
                    </div>
                </div>
            </a>

            <button type="button"
                    class="chat-v2-icon-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#reportUserModal">
                <i class="bi bi-three-dots"></i>
            </button>
        </div>
    </div>

    


    
    <div class="chat-v2-business-zone">
        <div class="chat-v2-business-compact"></div>
        <?php if(auth()->guard()->check()): ?>
            <?php if($isSeller): ?>

                <?php if($articleStatus === 'delivered'): ?>
                    <?php
                        $buyer = $order?->user;
                        $hasLeftReview = \App\Models\Avis::where('author_id', auth()->id())
                            ->where('article_id', $article->id)
                            ->exists();
                        $transactionId = $shipping?->order?->transaction?->id;
                    ?>

                    <div class="chat-v2-panel">
                        <div class="chat-v2-panel-title">Laisser un avis</div>

                        <?php if(!$hasLeftReview && $buyer): ?>
                            <p class="chat-v2-panel-text">
                                Aidez la communauté en laissant un avis sur votre expérience avec <?php echo e($buyer->name); ?>.
                            </p>
                            <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                Laisser un avis
                            </button>
                            <?php echo $__env->make('partials.review_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php else: ?>
                            <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                Avis déjà laissé
                            </span>
                        <?php endif; ?>
                    </div>

                <?php elseif($hasOrder && $shipping): ?>
                    <div class="chat-v2-panel">
                        <?php if($isMainPropre): ?>
                            <?php echo $__env->make('partials.seller_handover_actions', compact('shipping', 'latestAppointment', 'order', 'article'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php else: ?>
                            <?php echo $__env->make('partials.seller_shipping_actions', compact('shipping'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endif; ?>
                    </div>

                <?php elseif($hasOrder && $articleStatus === 'sold'): ?>
                    <div class="chat-v2-panel">
                        <div class="chat-v2-panel-title">Paiement reçu</div>
                        <p class="chat-v2-panel-text">
                            L’acheteur a payé <strong><?php echo e(number_format(($order->total_amount ?? 0)/100, 2, ',', ' ')); ?> €</strong>.
                        </p>
                        <a href="<?php echo e(route('articles.confirm_availability', $article)); ?>" class="btn btn-success rounded-pill px-4">
                            Confirmer la disponibilité
                        </a>
                    </div>

                <?php else: ?>
                    <?php echo $__env->make('partials.seller_accepted_offer_pending_payment', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php endif; ?>

            <?php else: ?>

                <?php
                    $buyerOrder = null;
                    $buyerShipping = null;
                    $latestHandover = null;
                    $isDelivered = false;

                    if ($paidTransaction && $paidTransaction->shipping_method === 'main_propre') {
                        $buyerOrder = \App\Models\Order::where('transaction_id', $paidTransaction->id)->first();

                        if ($buyerOrder) {
                            $buyerShipping = \App\Models\Shipping::where('order_id', $buyerOrder->id)->first();

                            if ($buyerShipping) {
                                if ($buyerShipping->status === 'delivered') {
                                    $isDelivered = true;
                                } elseif (in_array($buyerShipping->status, ['scheduled_proposed', 'scheduled'])) {
                                    $latestHandover = $buyerShipping->handoverAppointments()
                                        ->whereIn('status', ['proposed', 'accepted'])
                                        ->latest('appointment_at')
                                        ->first();
                                }
                            }
                        }
                    }
                ?>

                <?php if($paidTransaction && $paidTransaction->shipping_method === 'main_propre'): ?>

                    <?php if($isDelivered): ?>
                        <?php
                            $seller = $article->user;
                            $hasLeftReview = \App\Models\Avis::where('author_id', auth()->id())
                                ->where('article_id', $article->id)
                                ->exists();
                            $transactionId = $buyerShipping?->order?->transaction?->id;
                        ?>

                        <div class="chat-v2-panel">
                            <div class="chat-v2-panel-title">Transaction terminée</div>
                            <p class="chat-v2-panel-text">
                                L’article a été remis en main propre.
                            </p>

                            <?php if(!$hasLeftReview): ?>
                                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                    Laisser un avis
                                </button>
                                <?php echo $__env->make('partials.review_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                    Avis déjà laissé
                                </span>
                            <?php endif; ?>
                        </div>

                    <?php elseif($latestHandover): ?>
                        <div class="chat-v2-panel">
                            <?php echo $__env->make('partials.handover_actions', [
                                'shipping' => $buyerShipping,
                                'latestAppointment' => $latestHandover,
                                'article' => $article,
                                'order' => $buyerOrder
                            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>

                    <?php else: ?>
                        <div class="chat-v2-panel">
                            <div class="chat-v2-panel-title">En attente du vendeur</div>
                            <p class="chat-v2-panel-text">
                                Le vendeur doit proposer un rendez-vous.
                            </p>
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                                Proposition à venir
                            </span>
                        </div>
                    <?php endif; ?>

                <?php elseif($paidTransaction && $paidTransaction->shipping_method !== 'main_propre'): ?>
                    <div class="chat-v2-panel">
                        <?php if($articleStatus === 'delivered'): ?>
                            <div class="chat-v2-panel-title">Colis reçu</div>
                            <p class="chat-v2-panel-text">Merci pour votre achat.</p>
                        <?php elseif($articleStatus === 'shipped'): ?>
                            <div class="chat-v2-panel-title">Colis expédié</div>
                            <p class="chat-v2-panel-text">Votre colis est en route.</p>
                        <?php else: ?>
                            <div class="chat-v2-panel-title">Paiement confirmé</div>
                            <p class="chat-v2-panel-text">Le vendeur prépare l’envoi.</p>
                        <?php endif; ?>
                    </div>

                <?php elseif($userOffer?->is_accepted && ! $userOffer->isPaid()): ?>
                    <div class="chat-v2-panel">
                        <?php echo $__env->make('partials.buyer_offer_accepted_unpaid', compact('userOffer', 'article'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </div>

                <?php elseif($userOffer && ! $userOffer->is_accepted && ! $userOffer->is_rejected): ?>
                    <?php
                        $now = now();
                        $expiration = $userOffer->expired_at;
                        $isExpired = $expiration ? $now->greaterThan($expiration) : false;
                        $remaining = null;

                        if ($expiration && !$isExpired) {
                            $diff = $now->diff($expiration);
                            $remaining = $diff->d > 0 ? $diff->format('%dj %hh %imin') : $diff->format('%hh %imin');
                        }
                    ?>
                    

<?php if($isExpired): ?>
<div class="chat-v3-expired-box">
    <div class="chat-v3-badge">
        <i class="bi bi-clock-history"></i>
        Offre expirée
    </div>

    <h6 class="chat-v3-title">
        Votre offre de <?php echo e(number_format($userOffer->amount,0,',',' ')); ?> € n’a pas été acceptée
    </h6>

    <p class="chat-v3-text">
        L’article est peut-être encore disponible. Vous pouvez refaire une offre
        ou acheter immédiatement.
    </p>

    <div class="chat-v3-actions">
        <button type="button"
                class="chat-v3-btn primary"
                data-bs-toggle="modal"
                data-bs-target="#offerModal">
            <i class="bi bi-tag-fill me-1"></i>
            Refaire une offre
        </button>

        <a href="<?php echo e(route('payment.direct', $article->id)); ?>"
           class="chat-v3-btn success">
            <i class="bi bi-lightning-charge-fill me-1"></i>
            Acheter maintenant
        </a>
    </div>
</div>

<?php else: ?>
    <div class="chat-v2-panel">
        <div class="chat-v2-panel-title">Offre envoyée</div>

        <p class="chat-v2-panel-text">
            Votre offre de
            <strong><?php echo e(number_format($userOffer->amount, 0, ',', ' ')); ?> €</strong>
            est en attente de réponse du vendeur.
        </p>

        <?php if($remaining): ?>
            <div class="chat-v2-offer-badge mt-2">
                Expire dans <?php echo e($remaining); ?>

            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

                <?php else: ?>
                    <div class="chat-v2-panel">
                        <div class="chat-v2-actions-stack">
                            <a href="<?php echo e(route('payment.direct', $article)); ?>" class="btn btn-primary rounded-pill px-4">
                                Acheter maintenant (<?php echo e(number_format($article->price, 2, ',', ' ')); ?> €)
                            </a>
                            <button class="btn btn-outline-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#offerModal">
                                Faire une offre
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        <?php endif; ?>
    </div>

    
    <div class="chat-v2-thread-shell">
        <div class="chat-v2-thread" id="chatMessages">
            <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isMe = (int) $msg->sender_id === (int) auth()->id();
                    $attachments = $msg->attachment_path ? json_decode($msg->attachment_path, true) : [];
                ?>

                <div class="chat-v2-row <?php echo e($isMe ? 'mine' : 'theirs'); ?>" data-message-id="<?php echo e($msg->id); ?>">
                    <div class="chat-v2-bubble <?php echo e($isMe ? 'mine' : 'theirs'); ?>">

                        <?php if(!empty(trim((string) $msg->content))): ?>
                            <div class="chat-v2-text"><?php echo e($msg->content); ?></div>
                        <?php endif; ?>

                        <?php if(!empty($attachments)): ?>
                            <div class="chat-v2-attachments">
                                <?php $__currentLoopData = $attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                        $url = Storage::url($path);
                                        $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                                    ?>

                                    <?php if($isImage): ?>
                                        <img src="<?php echo e($url); ?>"
                                             alt="Image"
                                             class="chat-v2-image zoomable-image"
                                             data-gallery="msg-<?php echo e($msg->id); ?>"
                                             data-index="<?php echo e($index); ?>"
                                             data-image="<?php echo e($url); ?>">
                                    <?php else: ?>
                                        <a href="<?php echo e($url); ?>" target="_blank" class="chat-v2-file-link">
                                            <i class="bi bi-paperclip"></i> <?php echo e(basename($path)); ?>

                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        <div class="chat-v2-meta <?php echo e($isMe ? 'mine' : 'theirs'); ?>">
                            <span><?php echo e($msg->created_at->format('H:i')); ?></span>
                            <?php if($isMe): ?>
                                <?php if($msg->read): ?>
                                    <i class="bi bi-check2-all text-info"></i>
                                <?php else: ?>
                                    <i class="bi bi-check2"></i>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div id="typingIndicator" class="chat-v2-typing d-none"></div>
    </div>

    
    <div class="chat-v2-composer-shell">
        <form id="chatForm" action="<?php echo e(route('messages.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="recipient_id" value="<?php echo e($interlocutor->id); ?>">
            <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">

            <div id="filePreview" class="chat-v2-preview d-none">
                <div id="filePreviewList" class="chat-v2-preview-list"></div>
                <button type="button" class="btn btn-sm btn-link text-danger px-0 mt-2" id="removeFile">
                    <i class="bi bi-x"></i> Supprimer les fichiers
                </button>
            </div>

            <div class="chat-v2-composer">
                <label class="chat-v2-circle-btn chat-v2-attach">
                    <i class="bi bi-paperclip"></i>
                    <input type="file"
                           name="attachment[]"
                           id="attachmentInput"
                           class="d-none"
                           accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                           multiple>
                </label>

                <textarea name="content"
                          id="messageContent"
                          class="chat-v2-input"
                          rows="1"
                          placeholder="Votre message…"></textarea>

                <button class="chat-v2-circle-btn chat-v2-send" type="submit" id="sendBtn">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </form>
    </div>

    
    <div class="modal fade" id="imageGalleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 bg-dark bg-opacity-75">
                <div class="modal-body text-center position-relative p-3">
                    <button type="button"
                            class="btn btn-light rounded-circle position-absolute top-0 end-0 m-3"
                            data-bs-dismiss="modal"
                            style="z-index: 10;">
                        <i class="bi bi-x-lg"></i>
                    </button>

                    <button type="button"
                            class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-3"
                            id="galleryPrev">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <img id="galleryImage"
                         src=""
                         class="img-fluid rounded-4 shadow"
                         style="max-height: 85vh; object-fit: contain;">

                    <button type="button"
                            class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-3"
                            id="galleryNext">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <?php if(isset($userOffer) && $userOffer): ?>
        <div class="modal fade" id="cancelOfferModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm-custom">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center pt-0">
                        <div class="mb-3 fs-1 text-danger"><i class="bi bi-trash3"></i></div>
                        <h5 class="fw-bold">Annuler votre offre ?</h5>
                        <p class="text-muted">
                            Vous retirez votre offre de <strong><?php echo e(number_format($userOffer->amount, 0, ',', ' ')); ?> €</strong>.
                        </p>
                    </div>
                    <div class="modal-footer border-0 flex-column">
                        <form action="<?php echo e(route('offers.canceled', $userOffer->id)); ?>" method="POST" class="w-100">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger w-100 rounded-pill">Confirmer l'annulation</button>
                        </form>
                        <button type="button" class="btn btn-link text-decoration-none" data-bs-dismiss="modal">Garder mon offre</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="modal fade" id="acceptOfferModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="acceptForm" class="w-100">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="offer_id" id="accept_offer_id">

                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center pt-0">
                        <div class="mb-3 fs-1 text-success"><i class="bi bi-check2-circle"></i></div>
                        <h5 class="fw-bold">Accepter l'offre ?</h5>
                        <p class="text-muted">Offre de <span id="accept_buyer_name" class="fw-semibold"></span></p>
                        <div class="fs-3 fw-bold text-success mb-3" id="accept_amount_display"></div>
                    </div>
                    <div class="modal-footer border-0 flex-column">
                        <button type="submit" class="btn btn-success w-100 rounded-pill">Confirmer et accepter</button>
                        <button type="button" class="btn btn-link text-decoration-none" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="rejectOfferModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="rejectForm" class="w-100">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <input type="hidden" name="offer_id" id="reject_offer_id">

                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pt-0">
                        <div class="text-center mb-4">
                            <div class="mb-3 fs-1 text-danger"><i class="bi bi-x-circle"></i></div>
                            <h5 class="fw-bold">Refuser l'offre ?</h5>
                            <p class="text-muted">De <span id="reject_buyer_name" class="fw-semibold"></span></p>
                        </div>
                        <label class="form-label small fw-semibold">Message de refus</label>
                        <textarea name="reject_message" class="form-control rounded-4" rows="3" placeholder="Message facultatif..."></textarea>
                    </div>
                    <div class="modal-footer border-0 flex-column">
                        <button type="submit" class="btn btn-danger w-100 rounded-pill">Confirmer le refus</button>
                        <button type="button" class="btn btn-link text-decoration-none" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

   <div class="modal fade" id="offerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form action="<?php echo e(route('offers.store')); ?>" method="POST" class="w-100">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">

            <div class="modal-content offer-v3-modal border-0">

                <div class="modal-header border-0 pb-0">
                    <button type="button"
                            class="btn-close ms-auto"
                            data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body pt-0 px-4 pb-4">

                    <div class="text-center mb-4">
                        <div class="offer-v3-icon">
                            <i class="bi bi-tag-fill"></i>
                        </div>

                        <h4 class="fw-bold mb-1">Faire une offre</h4>

                        <p class="text-muted small mb-0">
                            Proposez votre meilleur prix au vendeur
                        </p>
                    </div>

                    
                    <div class="offer-v3-price-box mb-4">
                        <span>Prix affiché</span>
                        <strong><?php echo e(number_format($article->price,0,',',' ')); ?> €</strong>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Votre offre
                        </label>

                        <div class="input-group input-group-lg offer-v3-input">
                            <span class="input-group-text">€</span>

                            <input type="number"
                                   class="form-control"
                                   id="offer_amount"
                                   name="amount"
                                   min="0"
                                   step="0.01"
                                   required
                                   value="<?php echo e(old('amount', isset($userOffer) ? $userOffer->amount : '')); ?>"
                                   placeholder="0.00">
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            Message (facultatif)
                        </label>

                        <textarea class="form-control offer-v3-textarea"
                                  id="offer_message"
                                  name="message"
                                  rows="3"
                                  placeholder="Bonjour, je vous propose ce montant..."><?php echo e(old('message')); ?></textarea>
                    </div>

                    
                    <div class="offer-v3-suggest mb-4">
                        <?php
                            $p = $article->price;
                        ?>

                        <button type="button" onclick="setOffer(<?php echo e(round($p*0.8)); ?>)">
                            <?php echo e(round($p*0.8)); ?> €
                        </button>

                        <button type="button" onclick="setOffer(<?php echo e(round($p*0.9)); ?>)">
                            <?php echo e(round($p*0.9)); ?> €
                        </button>

                        <button type="button" onclick="setOffer(<?php echo e(round($p*0.95)); ?>)">
                            <?php echo e(round($p*0.95)); ?> €
                        </button>
                    </div>

                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="offer-v3-submit">
                            <i class="bi bi-send-fill me-2"></i>
                            Envoyer mon offre
                        </button>

                        <button type="button"
                                class="offer-v3-cancel"
                                data-bs-dismiss="modal">
                            Annuler
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>
</div>




    <div class="modal fade" id="confirmPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="confirmPaymentForm" method="POST" class="w-100">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="offer_id_to_confirm" id="offerIdToConfirm">

                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center pt-0">
                        <div class="mb-3 fs-1 text-success"><i class="bi bi-cash-coin"></i></div>
                        <h5 class="fw-bold">Confirmer le paiement ?</h5>
                        <p class="text-muted">Confirmez-vous avoir reçu les fonds de l'acheteur ?</p>
                    </div>
                    <div class="modal-footer border-0 flex-column">
                        <button type="submit" class="btn btn-success w-100 rounded-pill">Oui, paiement reçu</button>
                        <button type="button" class="btn btn-link text-decoration-none" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="reportUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="reportForm" class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="reported_user_id" value="<?php echo e($interlocutor->id); ?>">
                <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">

                <div class="modal-header border-0">
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="text-center mb-4">
                        <div class="mb-3 fs-1 text-danger"><i class="bi bi-shield-exclamation"></i></div>
                        <h5 class="fw-bold">Signaler un comportement</h5>
                        <p class="text-muted">Votre signalement restera confidentiel.</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Raison</label>
                        <select class="form-select rounded-4" id="report_reason" name="reason" required>
                            <option value="" selected disabled>Pourquoi signalez-vous ?</option>
                            <option value="spam">Spam / Publicité</option>
                            <option value="harassment">Harcèlement / Propos</option>
                            <option value="scam">Tentative d'arnaque</option>
                            <option value="fake_account">Faux profil</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Détails</label>
                        <textarea class="form-control rounded-4" id="reportDescription" name="description" rows="3" placeholder="Expliquez brièvement..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 flex-column">
                    <button type="submit" class="btn btn-danger w-100 rounded-pill" id="submitReportBtn">Envoyer le signalement</button>
                    <button type="button" class="btn btn-link text-decoration-none" data-bs-dismiss="modal">Annuler</button>
                </div>
            </form>
        </div>
    </div>
      </div>

</div>
<script>
function setOffer(value){
    document.getElementById('offer_amount').value = value;
}
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
:root{
    --cv2-bg:#f3f6fb;
    --cv2-surface:rgba(255,255,255,.94);
    --cv2-border:#e6ebf2;
    --cv2-text:#0f172a;
    --cv2-muted:#64748b;
    --cv2-primary:#2563eb;
    --cv2-primary-soft:#eaf2ff;
    --cv2-success:#10b981;
    --cv2-success-soft:#e7fbf4;
    --cv2-warning:#f59e0b;
    --cv2-warning-soft:#fff7e6;
    --cv2-danger:#ef4444;
    --cv2-danger-soft:#fff1f1;
    --cv2-shadow:0 18px 40px rgba(15,23,42,.08);
    --cv2-shadow-soft:0 8px 20px rgba(15,23,42,.05);
    --cv2-radius-xl:30px;
    --cv2-radius-lg:22px;
    --cv2-radius-md:16px;
}
.chat-v2-business-zone{
    max-height: 180px;
    overflow-y: auto;
}

.chat-v2-business-compact{
    max-width: 100%;
}
html, body{
    height:100%;
}

body{
    background:
        radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 24%),
        radial-gradient(circle at top right, rgba(16,185,129,.05), transparent 22%),
        linear-gradient(180deg, #fbfdff 0%, var(--cv2-bg) 100%);
}

.chat-v2-shell{
    max-width:900px;
    margin:0 auto;
    height:calc(100dvh - 10px);
    display:grid;
    grid-template-rows:auto auto auto 1fr auto;
    gap:10px;
    padding:10px 10px calc(env(safe-area-inset-bottom, 0px) + 10px);
    overflow:hidden;
}

.chat-v2-alert{
    margin-bottom:0;
    border-radius:18px;
    box-shadow:var(--cv2-shadow-soft);
}

.chat-v2-topbar{
    background:rgba(255,255,255,.82);
    backdrop-filter:blur(18px);
    border:1px solid rgba(230,235,242,.9);
    border-radius:26px;
    box-shadow:var(--cv2-shadow-soft);
}

.chat-v2-topbar-inner{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px 12px;
}

.chat-v2-icon-btn{
    width:44px;
    height:44px;
    border-radius:50%;
    border:1px solid var(--cv2-border);
    background:#fff;
    color:var(--cv2-text);
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    flex-shrink:0;
    box-shadow:0 2px 8px rgba(15,23,42,.04);
}

.chat-v2-product-card{
    min-width:0;
    flex:1;
    display:flex;
    align-items:center;
    gap:12px;
    text-decoration:none;
    color:inherit;
    background:linear-gradient(180deg, rgba(255,255,255,.9) 0%, rgba(248,250,252,.92) 100%);
    border:1px solid var(--cv2-border);
    border-radius:20px;
    padding:8px;
}

.chat-v2-product-image{
    width:52px;
    height:52px;
    border-radius:16px;
    object-fit:cover;
    flex-shrink:0;
    border:1px solid var(--cv2-border);
}

.chat-v2-product-meta{
    min-width:0;
    flex:1;
}

.chat-v2-product-name{
    font-size:.96rem;
    font-weight:850;
    color:var(--cv2-text);
    line-height:1.25;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
}

.chat-v2-product-subline{
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:3px;
    flex-wrap:wrap;
}

.chat-v2-product-price{
    font-size:.82rem;
    font-weight:800;
    color:var(--cv2-primary);
}

.chat-v2-product-link-label{
    font-size:.78rem;
    color:var(--cv2-muted);
    font-weight:600;
}
.chat-v2-new-offer-btn{
    border:none;
    background:#2563eb;
    color:#fff;
    border-radius:999px;
    padding:9px 16px;
    font-size:.82rem;
    font-weight:800;
    transition:.15s;
}

.chat-v2-new-offer-btn:hover{
    background:#1d4ed8;
}
.chat-v2-dot{
    width:4px;
    height:4px;
    border-radius:50%;
    background:#cbd5e1;
}

.chat-v2-status-card{
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:14px;
    border-radius:24px;
    border:1px solid var(--cv2-border);
    box-shadow:var(--cv2-shadow-soft);
    background:var(--cv2-surface);
}

.chat-v2-status-success{
    background:linear-gradient(180deg, #fff 0%, var(--cv2-success-soft) 100%);
}
.chat-v2-status-warning{
    background:linear-gradient(180deg, #fff 0%, var(--cv2-warning-soft) 100%);
}
.chat-v2-status-info{
    background:linear-gradient(180deg, #fff 0%, var(--cv2-primary-soft) 100%);
}

.chat-v2-status-icon{
    width:44px;
    height:44px;
    border-radius:16px;
    background:#fff;
    border:1px solid var(--cv2-border);
    display:flex;
    align-items:center;
    justify-content:center;
    color:var(--cv2-primary);
    font-size:1.15rem;
    flex-shrink:0;
}

.chat-v2-status-title{
    font-size:.98rem;
    font-weight:850;
    color:var(--cv2-text);
    line-height:1.2;
}

.chat-v2-status-desc{
    font-size:.86rem;
    color:var(--cv2-muted);
    margin-top:2px;
    line-height:1.45;
}

.chat-v2-business-zone{
    max-height:190px;
    overflow-y:auto;
    padding-right:2px;
}

.chat-v2-business-zone::-webkit-scrollbar{
    width:4px;
}
.chat-v2-business-zone::-webkit-scrollbar-thumb{
    background:#d7e0eb;
    border-radius:999px;
}

.chat-v2-panel{
    background:var(--cv2-surface);
    border:1px solid var(--cv2-border);
    border-radius:24px;
    box-shadow:var(--cv2-shadow-soft);
    padding:14px;
}

.chat-v2-panel + .chat-v2-panel{
    margin-top:10px;
}

.chat-v2-panel-title{
    font-size:.95rem;
    font-weight:850;
    color:var(--cv2-text);
    margin-bottom:8px;
}

.chat-v2-panel-text{
    font-size:.88rem;
    color:var(--cv2-muted);
    line-height:1.5;
    margin-bottom:10px;
}

.chat-v2-actions-stack{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.chat-v2-offers-list{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.chat-v2-offer-item{
    display:flex;
    justify-content:space-between;
    gap:12px;
    background:#fbfcff;
    border:1px solid var(--cv2-border);
    border-radius:20px;
    padding:12px;
}

.chat-v2-offer-main{
    display:flex;
    gap:10px;
    min-width:0;
    flex:1;
}

.chat-v2-offer-avatar{
    width:48px;
    height:48px;
    border-radius:50%;
    object-fit:cover;
    flex-shrink:0;
    border:1px solid var(--cv2-border);
}
.chat-v3-expired-box{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    padding:16px;
    margin-top:12px;
}

.chat-v3-badge{
    display:inline-flex;
    gap:6px;
    align-items:center;
    background:#fee2e2;
    color:#b91c1c;
    padding:6px 10px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:800;
}

.chat-v3-title{
    margin-top:12px;
    margin-bottom:8px;
    font-weight:800;
    color:#111827;
}

.chat-v3-text{
    font-size:.87rem;
    color:#6b7280;
    margin-bottom:14px;
}

.chat-v3-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.chat-v3-btn{
    border:none;
    text-decoration:none;
    border-radius:999px;
    padding:10px 16px;
    font-weight:800;
    font-size:.85rem;
}

.chat-v3-btn.primary{
    background:#2563eb;
    color:#fff;
}

.chat-v3-btn.success{
    background:#16a34a;
    color:#fff;
}

/* ========= MODAL ========= */
.offer-v3-modal{
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 30px 60px rgba(0,0,0,.12);
}

.offer-v3-icon{
    width:70px;
    height:70px;
    border-radius:50%;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    color:#fff;
    font-size:1.6rem;
    margin-bottom:14px;
}

.offer-v3-price-box{
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:16px;
    padding:14px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.offer-v3-price-box span{
    color:#6b7280;
    font-size:.82rem;
}

.offer-v3-price-box strong{
    color:#111827;
    font-size:1.05rem;
}

.offer-v3-input .input-group-text{
    border-radius:14px 0 0 14px;
    background:#f8fafc;
}

.offer-v3-input .form-control{
    border-radius:0 14px 14px 0;
    height:54px;
    font-weight:700;
}

.offer-v3-textarea{
    border-radius:16px;
    resize:none;
}

.offer-v3-suggest{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}

.offer-v3-suggest button{
    border:none;
    background:#eff6ff;
    color:#1d4ed8;
    padding:8px 12px;
    border-radius:999px;
    font-size:.8rem;
    font-weight:800;
}

.offer-v3-submit{
    border:none;
    border-radius:999px;
    background:#2563eb;
    color:#fff;
    font-weight:800;
    padding:13px;
}

.offer-v3-cancel{
    border:none;
    background:transparent;
    color:#6b7280;
    font-weight:700;
}

@media(max-width:768px){
    .chat-v3-actions{
        flex-direction:column;
    }

    .chat-v3-btn{
        width:100%;
        text-align:center;
    }
}

.chat-v2-offer-body{
    min-width:0;
}

.chat-v2-offer-user{
    font-size:.9rem;
    font-weight:800;
    color:var(--cv2-text);
}

.chat-v2-offer-sub{
    font-size:.77rem;
    color:var(--cv2-muted);
    margin-top:2px;
}

.chat-v2-offer-message{
    font-size:.82rem;
    color:var(--cv2-muted);
    margin-top:4px;
    line-height:1.42;
}

.chat-v2-offer-side{
    display:flex;
    flex-direction:column;
    align-items:flex-end;
    gap:6px;
    min-width:130px;
    text-align:right;
}

.chat-v2-offer-price{
    font-size:1rem;
    font-weight:900;
    color:var(--cv2-success);
}

.chat-v2-offer-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:5px 9px;
    border-radius:999px;
    font-size:.74rem;
    font-weight:800;
    color:#9a6700;
    background:var(--cv2-warning-soft);
    border:1px solid #fde7b2;
}

.chat-v2-offer-badge.expired{
    color:#b42318;
    background:var(--cv2-danger-soft);
    border-color:#fecaca;
}

.chat-v2-offer-actions{
    display:flex;
    flex-wrap:wrap;
    justify-content:flex-end;
    gap:6px;
}

.chat-v2-thread-shell{
    min-height:0;
    overflow:hidden;
    border:1px solid rgba(230,235,242,.95);
    border-radius:32px;
    background:
        radial-gradient(circle at top right, rgba(37,99,235,.035), transparent 20%),
        linear-gradient(180deg, rgba(255,255,255,.9) 0%, rgba(247,250,252,.96) 100%);
    box-shadow:var(--cv2-shadow);
}

.chat-v2-thread{
    height:100%;
    overflow-y:auto;
    padding:18px 14px 20px;
    scroll-behavior:smooth;
    -webkit-overflow-scrolling:touch;
}

.chat-v2-thread::-webkit-scrollbar{
    width:6px;
}
.chat-v2-thread::-webkit-scrollbar-thumb{
    background:#d6deea;
    border-radius:999px;
}

.chat-v2-row{
    display:flex;
    margin-bottom:12px;
}

.chat-v2-row.mine{
    justify-content:flex-end;
}

.chat-v2-row.theirs{
    justify-content:flex-start;
}

.chat-v2-bubble{
    max-width:min(78%, 470px);
    padding:11px 13px 8px;
    border-radius:24px;
    word-break:break-word;
    box-shadow:0 8px 18px rgba(15,23,42,.05);
}

.chat-v2-bubble.mine{
    background:linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    color:#fff;
    border-bottom-right-radius:8px;
}

.chat-v2-bubble.theirs{
    background:#fff;
    color:var(--cv2-text);
    border:1px solid var(--cv2-border);
    border-bottom-left-radius:8px;
}

.chat-v2-text{
    font-size:.95rem;
    line-height:1.45;
    white-space:pre-wrap;
}

.chat-v2-attachments{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:8px;
}

.chat-v2-image{
    width:185px;
    max-width:100%;
    border-radius:18px;
    object-fit:cover;
    cursor:zoom-in;
    display:block;
    border:1px solid rgba(255,255,255,.15);
}

.chat-v2-file-link{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 12px;
    border-radius:14px;
    text-decoration:none;
    font-size:.84rem;
    background:rgba(255,255,255,.12);
    color:inherit;
    border:1px solid rgba(255,255,255,.18);
}

.chat-v2-bubble.theirs .chat-v2-file-link{
    background:#f8fafc;
    color:var(--cv2-text);
    border-color:var(--cv2-border);
}

.chat-v2-meta{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:6px;
    margin-top:6px;
    font-size:.72rem;
    opacity:.82;
}

.chat-v2-typing{
    min-height:24px;
    padding:0 16px 8px;
    color:var(--cv2-muted);
    font-size:.82rem;
}

.chat-v2-composer-shell{
    background:rgba(255,255,255,.88);
    backdrop-filter:blur(18px);
    border:1px solid rgba(230,235,242,.95);
    border-radius:28px;
    box-shadow:var(--cv2-shadow);
    padding:10px;
}

.chat-v2-preview{
    background:#f8fafc;
    border:1px solid var(--cv2-border);
    border-radius:18px;
    padding:10px;
    margin-bottom:8px;
}

.chat-v2-preview-list{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}

.chat-v2-composer{
    display:grid;
    grid-template-columns:auto 1fr auto;
    gap:10px;
    align-items:end;
    background:#fff;
    border:1px solid var(--cv2-border);
    border-radius:24px;
    padding:8px;
}

.chat-v2-circle-btn{
    width:44px;
    height:44px;
    border-radius:50%;
    border:0;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.chat-v2-attach{
    background:#f8fafc;
    color:var(--cv2-muted);
    cursor:pointer;
    border:1px solid var(--cv2-border);
}

.chat-v2-send{
    background:linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    color:#fff;
    box-shadow:0 10px 16px rgba(37,99,235,.22);
}

.chat-v2-input{
    border:0;
    outline:0;
    resize:none;
    background:transparent;
    font-size:.96rem;
    line-height:1.42;
    max-height:120px;
    min-height:44px;
    padding:10px 2px 8px;
    overflow-y:auto;
}

@media (max-width: 768px){
    .chat-v2-shell{
        height:calc(100dvh - 6px);
        padding:8px 8px calc(env(safe-area-inset-bottom, 0px) + 8px);
        gap:8px;
    }

    .chat-v2-business-zone{
        max-height:170px;
    }

    .chat-v2-bubble{
        max-width:88%;
    }

    .chat-v2-image{
        width:150px;
    }

    .chat-v2-offer-item{
        flex-direction:column;
    }

    .chat-v2-offer-side{
        align-items:flex-start;
        text-align:left;
        min-width:0;
    }

    .chat-v2-offer-actions{
        justify-content:flex-start;
    }

    .chat-v2-actions-stack{
        flex-direction:column;
    }

    .chat-v2-actions-stack .btn{
        width:100%;
    }

    .chat-v2-input{
        font-size:16px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatMessages = document.getElementById('chatMessages');
    const currentUserId = <?php echo e(auth()->id()); ?>;
    let lastFetchedMessageId = <?php echo e($messages->last() ? $messages->last()->id : '0'); ?>;

    const chatForm = document.getElementById('chatForm');
    const msgInput = document.getElementById('messageContent');
    const attachInput = document.getElementById('attachmentInput');
    const filePreview = document.getElementById('filePreview');
    const filePreviewList = document.getElementById('filePreviewList');
    const removeFile = document.getElementById('removeFile');
    const sendBtn = document.getElementById('sendBtn');

    const galleryModalEl = document.getElementById('imageGalleryModal');
    const galleryModal = galleryModalEl ? new bootstrap.Modal(galleryModalEl) : null;
    const galleryImage = document.getElementById('galleryImage');
    const galleryPrev = document.getElementById('galleryPrev');
    const galleryNext = document.getElementById('galleryNext');

    let currentGallery = [];
    let currentGalleryIndex = 0;

    function scrollChatToBottom(force = false) {
        if (!chatMessages) return;

        const nearBottom =
            chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight < 140;

        if (force || nearBottom) {
            requestAnimationFrame(() => {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });
        }
    }

    function autoResizeTextarea() {
        if (!msgInput) return;
        msgInput.style.height = 'auto';
        msgInput.style.height = Math.min(msgInput.scrollHeight, 120) + 'px';
    }

    function showAlert(message, type = 'success') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} position-fixed top-0 start-50 translate-middle-x shadow mt-3`;
        alertDiv.style.zIndex = '2000';
        alertDiv.style.minWidth = '280px';
        alertDiv.textContent = message;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), type === 'success' ? 3000 : 5000);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function renderPreviewFiles() {
        if (!filePreview || !filePreviewList || !attachInput) return;

        filePreviewList.innerHTML = '';
        const files = Array.from(attachInput.files || []);

        if (!files.length) {
            filePreview.classList.add('d-none');
            return;
        }

        filePreview.classList.remove('d-none');

        files.forEach(file => {
            const ext = file.name.split('.').pop()?.toLowerCase() || '';
            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);

            if (isImage) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    filePreviewList.insertAdjacentHTML('beforeend', `
                        <div class="border rounded overflow-hidden bg-light" style="width:70px;height:70px;">
                            <img src="${e.target.result}" class="w-100 h-100" style="object-fit:cover;">
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            } else {
                filePreviewList.insertAdjacentHTML('beforeend', `
                    <div class="small border rounded px-2 py-1 bg-light">
                        <i class="bi bi-file-earmark me-1"></i>${escapeHtml(file.name)}
                    </div>
                `);
            }
        });
    }

    function buildAttachmentHtml(attachmentUrls, messageId) {
        if (!Array.isArray(attachmentUrls) || !attachmentUrls.length) return '';

        return `
            <div class="chat-v2-attachments">
                ${attachmentUrls.map((url, index) => {
                    const ext = url.split('.').pop().toLowerCase();
                    const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);

                    if (isImage) {
                        return `
                            <img src="${url}"
                                 alt="Image"
                                 class="chat-v2-image zoomable-image"
                                 data-gallery="msg-${messageId}"
                                 data-index="${index}"
                                 data-image="${url}">
                        `;
                    }

                    return `
                        <a href="${url}" target="_blank" class="chat-v2-file-link">
                            <i class="bi bi-paperclip"></i> Fichier joint
                        </a>
                    `;
                }).join('')}
            </div>
        `;
    }

    function appendMessage(message) {
        if (document.querySelector(`[data-message-id="${message.id}"]`)) return;
        if (!chatMessages) return;

        const isSender = message.sender.id === currentUserId;
        const checkIcon = message.read
            ? '<i class="bi bi-check2-all text-info"></i>'
            : '<i class="bi bi-check2"></i>';

        const html = `
            <div class="chat-v2-row ${isSender ? 'mine' : 'theirs'}" data-message-id="${message.id}">
                <div class="chat-v2-bubble ${isSender ? 'mine' : 'theirs'}">
                    ${message.content ? `<div class="chat-v2-text">${escapeHtml(message.content)}</div>` : ''}
                    ${buildAttachmentHtml(message.attachment_urls || [], message.id)}
                    <div class="chat-v2-meta ${isSender ? 'mine' : 'theirs'}">
                        <span>${message.created_at_formatted || "À l'instant"}</span>
                        ${isSender ? checkIcon : ''}
                    </div>
                </div>
            </div>
        `;

        chatMessages.insertAdjacentHTML('beforeend', html);
    }

    if (msgInput) {
        autoResizeTextarea();

        msgInput.addEventListener('input', autoResizeTextarea);

        msgInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                chatForm?.requestSubmit();
            }
        });
    }

    if (chatForm) {
        chatForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            const content = msgInput.value.trim();
            const hasFiles = attachInput.files.length > 0;

            if (!content && !hasFiles) {
                showAlert('Ajoutez un message ou un fichier.', 'danger');
                return;
            }

            if (attachInput.files.length > 5) {
                showAlert('Maximum 5 fichiers.', 'danger');
                return;
            }

            sendBtn.disabled = true;

            try {
                const response = await fetch(chatForm.action, {
                    method: 'POST',
                    body: new FormData(chatForm),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                if (!response.ok) throw new Error(data.error || 'Erreur lors de l’envoi');

                appendMessage(data.message);
                chatForm.reset();
                if (msgInput) msgInput.style.height = '44px';
                filePreview.classList.add('d-none');
                filePreviewList.innerHTML = '';
                scrollChatToBottom(true);
            } catch (err) {
                showAlert(err.message, 'danger');
            } finally {
                sendBtn.disabled = false;
            }
        });
    }

    attachInput?.addEventListener('change', function () {
        if (this.files.length > 5) {
            showAlert('Maximum 5 fichiers.', 'danger');
            this.value = '';
        }
        renderPreviewFiles();
    });

    removeFile?.addEventListener('click', function () {
        attachInput.value = '';
        renderPreviewFiles();
    });

    document.addEventListener('click', function (e) {
        const img = e.target.closest('.zoomable-image');
        if (!img || !galleryModal) return;

        const galleryName = img.dataset.gallery;
        const groupImages = Array.from(document.querySelectorAll(`.zoomable-image[data-gallery="${galleryName}"]`));

        currentGallery = groupImages.map(el => el.dataset.image);
        currentGalleryIndex = parseInt(img.dataset.index, 10) || 0;

        galleryImage.src = currentGallery[currentGalleryIndex];
        galleryModal.show();
    });

    galleryPrev?.addEventListener('click', function () {
        if (!currentGallery.length) return;
        currentGalleryIndex = (currentGalleryIndex - 1 + currentGallery.length) % currentGallery.length;
        galleryImage.src = currentGallery[currentGalleryIndex];
    });

    galleryNext?.addEventListener('click', function () {
        if (!currentGallery.length) return;
        currentGalleryIndex = (currentGalleryIndex + 1) % currentGallery.length;
        galleryImage.src = currentGallery[currentGalleryIndex];
    });

    setInterval(() => {
        const recipId = document.querySelector('input[name="recipient_id"]')?.value;
        const artId = document.querySelector('input[name="article_id"]')?.value;
        if (!recipId || !artId) return;

        fetch(`/messages/article/${artId}/latest?interlocutor_id=${recipId}&last_message_id=${lastFetchedMessageId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.read_ids) {
                data.read_ids.forEach(id => {
                    const icon = document.querySelector(`[data-message-id="${id}"] .bi-check2`);
                    if (icon) {
                        icon.classList.replace('bi-check2', 'bi-check2-all');
                        icon.classList.add('text-info');
                    }
                });
            }

            if (data.messages?.length > 0) {
                data.messages.forEach(msg => {
                    if (msg.sender.id !== currentUserId) appendMessage(msg);
                });
                lastFetchedMessageId = data.last_message_id;
                scrollChatToBottom();
            }
        });
    }, 5000);

    scrollChatToBottom(true);

    const acceptOfferModal = document.getElementById('acceptOfferModal');
    if (acceptOfferModal) {
        acceptOfferModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const offerId = button.getAttribute('data-offer-id');
            const buyerName = button.getAttribute('data-buyer-name');
            const amount = button.getAttribute('data-amount');

            const form = document.getElementById('acceptForm');
            if (form) form.action = `/offers/${offerId}/accept`;

            const hidden = document.getElementById('accept_offer_id');
            if (hidden) hidden.value = offerId;

            const buyerSpan = document.getElementById('accept_buyer_name');
            if (buyerSpan) buyerSpan.textContent = buyerName;

            const amountDisplay = document.getElementById('accept_amount_display');
            if (amountDisplay) amountDisplay.textContent = amount + ' €';
        });
    }

    const rejectOfferModal = document.getElementById('rejectOfferModal');
    if (rejectOfferModal) {
        rejectOfferModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const offerId = button.getAttribute('data-offer-id');
            const buyerName = button.getAttribute('data-buyer-name');

            const form = document.getElementById('rejectForm');
            if (form) form.action = `/offers/${offerId}/reject`;

            const hidden = document.getElementById('reject_offer_id');
            if (hidden) hidden.value = offerId;

            const buyerSpan = document.getElementById('reject_buyer_name');
            if (buyerSpan) buyerSpan.textContent = buyerName;
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app5', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/show.blade.php ENDPATH**/ ?>