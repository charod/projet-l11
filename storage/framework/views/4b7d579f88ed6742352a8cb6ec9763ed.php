<?php $__env->startSection('content'); ?>
<?php
    use Carbon\Carbon;
    $donationStatus = is_object($item->status) ? $item->status->value : $item->status;
    $isOwner = auth()->id() === $item->user_id;

    $userRequest = null;
    $requestStatus = 'none';
    $reservationExpiresAt = null; // Expiration d'une demande ACCEPTÉE (24h pour le retrait)
    $requestExpiresAt = null;     // Expiration d'une demande PENDING (24h pour l'acceptation)
    
    // Logique pour l'utilisateur demandeur (non propriétaire)
    if (!$isOwner && auth()->check()) {
        $userRequest = $item->donationReservationsRequests()
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'accepted'])
            ->latest('requested_at')
            ->first();
        $requestStatus = $userRequest?->status ?? 'none';
        
        // 1. CHRONOMÈTRE POUR UNE DEMANDE EN ATTENTE (PENDING)
        if ($requestStatus === 'pending' && $userRequest->requested_at) {
            $requestExpiresAt = Carbon::parse($userRequest->requested_at)->addHours(24)->timestamp * 1000;
        }
        
        // 2. CHRONOMÈTRE POUR UNE DEMANDE ACCEPTÉE (RESERVED)
        if ($requestStatus === 'accepted' && $userRequest->accepted_at) {
            $reservationExpiresAt = Carbon::parse($userRequest->accepted_at)->addHours(24)->timestamp * 1000;
        }
    }

    $pendingRequests = $isOwner 
        ? $item->donationReservationsRequests()->where('status', 'pending')->get() 
        : collect();
    $acceptedRequest = $isOwner 
        ? $item->donationReservationsRequests()->where('status', 'accepted')->first() 
        : null;
    $reserver = $acceptedRequest?->user ?? $item->reservedUser ?? null;
?>


<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100"></div>

<div class="chat-page min-vh-100 d-flex flex-column bg-light">

     
   <div class="chat-header">
    <div class="chat-header-row">

        <a href="<?php echo e(route('donations.show', $item->id)); ?>"
           class="d-flex align-items-center gap-2 text-decoration-none flex-grow-1 min-w-0">

            <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                 alt="<?php echo e($item->name); ?>"
                 class="chat-header-img">

            <div class="chat-header-info">
                <p class="chat-header-title">
                    <?php echo e(Str::limit($item->name, 15)); ?>

                </p>
           
            </div>

            <span class="chat-header-badge ms-auto">
                <i class="bi bi-gift-fill me-1"></i>Don
            </span>

        </a>
    </div>
</div>

    
   <main class="chat-messages tech-grid flex-grow-1 overflow-auto p-3 bg-light" id="messageContainer">
    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $isSent = $message->sender_id === auth()->id();
            $attachments = $message->attachment_path ? json_decode($message->attachment_path, true) : [];
        ?>

        <div class="d-flex message-row <?php echo e($isSent ? 'justify-content-end sent' : 'justify-content-start received'); ?> mb-3"
             data-message-id="<?php echo e($message->id); ?>">

            <div class="p-3 rounded-4 message-bubble <?php echo e($isSent ? 'sent bg-primary text-white' : 'received bg-white border'); ?> shadow-sm"
                 style="max-width: 82%;">

                <?php if(!empty(trim((string) $message->content))): ?>
                    <div><?php echo nl2br(e($message->content)); ?></div>
                <?php endif; ?>

                <?php if(!empty($attachments)): ?>
                    <?php $__currentLoopData = $attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                            $url = asset('storage/' . ltrim($path, '/'));
                        ?>

                        <?php if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                            <div class="mt-2">
                                <img src="<?php echo e($url); ?>"
                                     alt="Pièce jointe"
                                     class="img-fluid rounded-3 border message-zoom-img"
                                     style="max-width: 220px; max-height: 220px; object-fit: cover; cursor: zoom-in;"
                                     data-image="<?php echo e($url); ?>">
                            </div>
                        <?php else: ?>
                            <div class="mt-2">
                                <a href="<?php echo e($url); ?>" target="_blank" class="btn btn-sm btn-light border">
                                    <i class="bi bi-paperclip me-1"></i> Voir le fichier
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>

                <div class="d-flex justify-content-end align-items-center mt-2 gap-1">
                    <small class="opacity-75" style="font-size: 0.7rem;">
                        <?php echo e($message->created_at->format('H:i')); ?>

                    </small>

                    <?php if($isSent): ?>
                        <?php if($message->read): ?>
                            <i class="bi bi-check2-all text-info small"></i>
                        <?php else: ?>
                            <i class="bi bi-check2 text-white-50 small"></i>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</main>
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="modal-body text-center p-0 position-relative">
                <button type="button"
                        class="btn btn-light position-absolute top-0 end-0 m-3 rounded-circle"
                        data-bs-dismiss="modal"
                        aria-label="Fermer"
                        style="z-index: 10; width: 42px; height: 42px;">
                    <i class="bi bi-x-lg"></i>
                </button>

                <img id="modalPreviewImage"
                     src=""
                     alt="Aperçu"
                     class="img-fluid rounded-4 shadow"
                     style="max-height: 90vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<div class="fixed-bottom-chat-bar chat-status-bar glass-panel bg-white border-top shadow-lg" style="z-index: 1030;">
    <div class="container py-2 border-bottom">
        <div class="text-center">
            <?php if(auth()->guard()->check()): ?>
              <?php if(!$isOwner): ?>

            
            <?php if($donationStatus === 'given'): ?>
                <div class="status-card given">
                    <div class="status-icon"><i class="bi bi-gift-fill"></i></div>
                    <div>
                        <div>Don transmis avec succès</div>
                        <div style="font-size:.78rem;opacity:.7;font-weight:400;">Cet article a trouvé preneur.</div>
                    </div>
                </div>
                <?php if($avisAlreadyLeft): ?>
                    <div class="support-team-cta mt-2">
                        <div class="status-card support">
                            <div class="status-icon"><i class="bi bi-heart-fill"></i></div>
                            <div>Vous êtes satisfait ?</div>
                        </div>
                        <a href="<?php echo e(route('support.coffee')); ?>" class="btn-action-primary">
                            <i class="bi bi-cup-hot-fill me-2"></i>Soutenir l'équipe
                        </a>
                        <p class="support-team-cta-text mb-0">
                            Un petit soutien nous aide à continuer d'améliorer la plateforme pour toute la communauté.
                        </p>
                    </div>
                <?php endif; ?>

            
            <?php elseif($donationStatus === 'available' || $requestStatus === 'rejected'): ?>
                <?php if($requestStatus === 'rejected'): ?>
                    <div class="status-card unavail mb-2">
                        <div class="status-icon"><i class="bi bi-x-circle"></i></div>
                        <div style="font-size:.85rem;">Votre demande a été refusée. Vous pouvez en faire une nouvelle.</div>
                    </div>
                <?php endif; ?>
                <button class="btn-action-primary" data-bs-toggle="modal" data-bs-target="#requestReservationModal">
                    <i class="bi bi-hand-thumbs-up me-2"></i>Je veux ce don !
                </button>

            
            <?php elseif($requestStatus === 'pending'): ?>
                <div class="status-card pending">
                    <div class="status-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div class="flex-grow-1">
                        <div>Demande envoyée</div>
                        <?php if($requestExpiresAt): ?>
                            <div style="font-size:.78rem;opacity:.7;font-weight:400;">
                                Expire dans <span id="countdownRequestDisplay" class="countdown-chip">…</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            
            <?php elseif($requestStatus === 'accepted'): ?>
                <div class="status-card reserved">
                    <div class="status-icon"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="flex-grow-1">
                        <div>Réservé pour vous !</div>
                        <?php if($reservationExpiresAt): ?>
                            <div style="font-size:.78rem;opacity:.7;font-weight:400;">
                                Retrait avant <span id="countdownReservationDisplay" class="countdown-chip">…</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            
            <?php else: ?>
                <div class="status-card unavail">
                    <div class="status-icon"><i class="bi bi-slash-circle"></i></div>
                    <div>Indisponible pour le moment</div>
                </div>
            <?php endif; ?>

        <?php else: ?>
                    
            <?php if($donationStatus === 'pending' && $pendingRequests->isNotEmpty()): ?>
                <div class="status-card pending mb-2">
                    <div class="status-icon"><i class="bi bi-inbox-fill"></i></div>
                    <div class="fw-700"><?php echo e($pendingRequests->count()); ?> demande(s) en attente</div>
                </div>
                <?php $__currentLoopData = $pendingRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="request-item">
                        <div class="request-avatar"><?php echo e(strtoupper(substr($req->user->name,0,1))); ?></div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="request-name"><?php echo e($req->user->name); ?></div>
                            <div class="request-timer">
                                <i class="bi bi-clock me-1"></i>
                                <span id="countdown-owner-<?php echo e($req->id); ?>"
                                      data-requested-at="<?php echo e($req->requested_at->toDateTimeString()); ?>">…</span>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn-action-outline"
                                    data-bs-toggle="modal" data-bs-target="#confirmModal"
                                    data-url="<?php echo e(route('reservation-requests.accept', $req)); ?>"
                                    data-title="Accepter la demande"
                                    data-body="Accepter la demande de <strong><?php echo e($req->user->name); ?></strong> ?">
                                <i class="bi bi-check-lg"></i>Accepter
                            </button>
                            <button class="btn-action-outline danger"
                                    data-bs-toggle="modal" data-bs-target="#confirmModal"
                                    data-url="<?php echo e(route('reservation-requests.reject', $req)); ?>"
                                    data-title="Refuser la demande"
                                    data-body="Refuser la demande de <strong><?php echo e($req->user->name); ?></strong> ?">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php elseif($donationStatus === 'reserved' && $reserver): ?>
                <div class="status-card reserved mb-2">
                    <div class="status-icon"><i class="bi bi-person-check-fill"></i></div>
                    <div class="flex-grow-1">
                        <div>Réservé par <strong><?php echo e($reserver->name); ?></strong></div>
                        <div style="font-size:.78rem;opacity:.7;font-weight:400;">Confirmez une fois le don remis.</div>
                    </div>
                </div>
                <button class="btn-action-primary"
                        data-bs-toggle="modal" data-bs-target="#confirmModal"
                        data-url="<?php echo e(route('donations.mark_given', $item->id)); ?>"
                        data-title="Marquer comme donné"
                        data-body="Confirmer que le don a été remis à <strong><?php echo e($reserver->name); ?></strong> ?">
                    <i class="bi bi-gift-fill me-2"></i>Don remis — Confirmer
                </button>

            <?php elseif($donationStatus === 'given'): ?>
                <div class="status-card given">
                    <div class="status-icon"><i class="bi bi-gift-fill"></i></div>
                    <div>Don transmis avec succès</div>
                </div>
                <?php if($avisAlreadyLeft): ?>
                    <div class="support-team-cta mt-2">
                        <div class="status-card support">
                            <div class="status-icon"><i class="bi bi-heart-fill"></i></div>
                            <div>Vous êtes satisfait ?</div>
                        </div>
                        <a href="<?php echo e(route('support.coffee')); ?>" class="btn-action-primary">
                            <i class="bi bi-cup-hot-fill me-2"></i>Soutenir l'équipe
                        </a>
                        <p class="support-team-cta-text mb-0">
                            Un petit soutien nous aide à continuer d'améliorer la plateforme pour toute la communauté.
                        </p>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="status-card unavail">
                    <div class="status-icon"><i class="bi bi-hourglass-split"></i></div>
                    <div>En attente d'une demande</div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
    <?php endif; ?>

            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary btn-lg px-5 rounded-pill shadow">
                    Se connecter
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="p-3 chat-input-bar glass-panel bg-white border-top shadow-lg" style="padding-bottom: calc(1rem + env(safe-area-inset-bottom, 0px));">
    <form id="donationChatForm" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="recipient_id" value="<?php echo e($interlocutor->id); ?>">

        <div class="input-group shadow-sm rounded-pill overflow-hidden">
            <button type="button"
                    class="btn btn-outline-secondary border-0 rounded-start-pill"
                    onclick="document.getElementById('attachment_files').click()">
                <i class="bi bi-paperclip fs-5"></i>
            </button>

            <input type="file"
                   name="attachment_files[]"
                   id="attachment_files"
                   multiple
                   class="d-none"
                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

            <input type="text"
                   name="content"
                   id="messageInput"
                   class="form-control border-0"
                   placeholder="Votre message..."
                   autocomplete="off">

            <button type="submit" class="btn btn-primary rounded-end-pill border-0" id="sendBtn">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>

        
        <div id="attachmentPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
    </form>
</div>



<div class="modal fade" id="requestReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,var(--emerald),#34d399);">
                <h5 class="modal-title text-white fw-700">
                    <i class="bi bi-gift-fill me-2"></i>Réserver ce don
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="reserveForm" action="<?php echo e(route('donations.request_reservation', $item->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body text-center">
                    <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                         class="rounded-3 shadow mb-3"
                         style="width:140px;height:140px;object-fit:cover;border:4px solid var(--emerald-soft);">
                    <h5 class="fw-800 mb-1"><?php echo e($item->name); ?></h5>
                    <p class="text-muted small mb-3">
                        Offert par <strong class="text-success"><?php echo e($item->user->name); ?></strong>
                    </p>
                    <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill mb-3"
                         style="background:var(--emerald-soft);color:var(--emerald);font-weight:700;font-size:.85rem;">
                        <i class="bi bi-gift"></i>Gratuit • Retrait en main propre
                    </div>
                    <textarea name="message" class="form-control rounded-3 mt-2" rows="2"
                              placeholder="Message optionnel pour le donneur…"></textarea>
                </div>
                <div class="modal-footer flex-column gap-2">
                    <button type="submit" class="btn-action-primary">
                        <i class="bi bi-hand-thumbs-up me-2"></i>Oui, je veux ce don !
                    </button>
                    <button type="button" class="btn btn-link text-muted w-100" data-bs-dismiss="modal">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-700" id="confirmModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-3">
                <p id="confirmModalBody" class="mb-0"></p>
            </div>
            <div class="modal-footer justify-content-center gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <form id="confirmForm" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-700" id="confirmSubmitBtn">
                        Confirmer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* =============================================
   CHAT DON 2026 — Design System
   ============================================= */
:root {
    --indigo:      #4f46e5;
    --indigo-dark: #1e1b4b;
    --indigo-soft: #eef2ff;
    --emerald:     #10b981;
    --emerald-dark:#059669;
    --emerald-soft:#ecfdf5;
    --gray:        #64748b;
    --light:       #f8fafc;
}

/* Layout plein écran */
.chat-page {
    display: flex;
    flex-direction: column;
    height: 100dvh;
    background: var(--light);
    overflow: hidden;
}

/* ── HEADER ── */
.chat-header {
    flex-shrink: 0;
    background: white;
    border-bottom: 1px solid #f1f5f9;
    box-shadow: 0 2px 12px rgba(0,0,0,.05);
    z-index: 10;
    padding: .875rem 1rem;
}

.chat-back-btn {
    width: 38px; height: 38px;
    border-radius: 50%;
    border: none; background: var(--emerald-soft);
    color: var(--emerald);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; flex-shrink: 0;
    cursor: pointer; transition: background .2s;
    text-decoration: none;
}
.chat-back-btn:hover { background: #d1fae5; color: var(--emerald); }

.chat-header-row {
    display: flex; align-items: center; gap: .875rem;
}

.chat-header-img {
    width: 46px; height: 46px;
    border-radius: .75rem;
    object-fit: cover; flex-shrink: 0;
    border: 2.5px solid var(--emerald-soft);
}

.chat-header-info { flex: 1; min-width: 0; }
.chat-header-title {
    font-weight: 700; color: var(--indigo-dark);
    font-size: .95rem;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin: 0;
}
.chat-header-sub {
    font-size: .74rem; color: var(--gray);
    display: flex; align-items: center; gap: .35rem;
    margin: 0;
}

.online-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.online-dot.online  { background: var(--emerald); }
.online-dot.offline { background: #94a3b8; }

.chat-header-badge {
    flex-shrink: 0; padding: 4px 10px;
    border-radius: 50px; font-size: .68rem; font-weight: 700;
    background: var(--emerald-soft); color: var(--emerald);
    text-transform: uppercase; letter-spacing: .3px;
}

/* ── ZONE MESSAGES ── */
.chat-messages {
    flex: 1; overflow-y: auto; overflow-x: hidden;
    padding: 1rem; display: flex; flex-direction: column;
    gap: .375rem; scroll-behavior: smooth;
}
.chat-messages::-webkit-scrollbar { width: 5px; }
.chat-messages::-webkit-scrollbar-thumb {
    background: rgba(16,185,129,.15); border-radius: 3px;
}

/* Bulle */
.msg-row {
    display: flex; align-items: flex-end; gap: .5rem;
    animation: msgIn .2s ease-out both;
}
.msg-row.sent     { flex-direction: row-reverse; }
.msg-row.received { flex-direction: row; }

@keyframes msgIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.msg-bubble {
    max-width: min(75%, 420px);
    padding: .625rem .875rem;
    border-radius: 1.125rem;
    font-size: .9rem; line-height: 1.5;
    word-wrap: break-word;
}
.msg-row.sent     .msg-bubble {
    background: var(--emerald);
    color: white;
    border-bottom-right-radius: .25rem;
    box-shadow: 0 4px 12px rgba(16,185,129,.3);
}
.msg-row.received .msg-bubble {
    background: white; color: #1e293b;
    border-bottom-left-radius: .25rem;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
    border: 1px solid #f1f5f9;
}

.msg-meta {
    display: flex; align-items: center; gap: .3rem;
    font-size: .65rem; margin-top: .3rem;
    justify-content: flex-end;
}
.msg-row.sent     .msg-meta { color: rgba(255,255,255,.65); }
.msg-row.received .msg-meta { color: var(--gray); }

/* Pièce jointe */
.msg-attachment { margin-top: .5rem; border-radius: .625rem; overflow: hidden; max-width: 200px; }
.msg-attachment img { width: 100%; display: block; }

/* Indicateur frappe */
.typing-dots { display: flex; gap: 3px; }
.typing-dots span {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--gray);
    animation: typingDot 1.4s infinite;
}
.typing-dots span:nth-child(2) { animation-delay: .2s; }
.typing-dots span:nth-child(3) { animation-delay: .4s; }
@keyframes typingDot {
    0%,60%,100% { transform: translateY(0); opacity: .4; }
    30%          { transform: translateY(-4px); opacity: 1; }
}

/* ── BARRE STATUT ── */
.chat-status-bar {
    flex-shrink: 0;
    background: white;
    border-top: 1px solid #f1f5f9;
    padding: .75rem 1rem;
}

/* Carte statut */
.status-card {
    border-radius: .875rem;
    padding: .875rem 1rem;
    display: flex; align-items: center; gap: .875rem;
    font-weight: 600;
}
.status-card.given    { background: var(--emerald-soft); color: var(--emerald-dark); border: 1px solid #a7f3d0; }
.status-card.pending  { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.status-card.reserved { background: var(--indigo-soft); color: var(--indigo); border: 1px solid #c7d2fe; }
.status-card.unavail  { background: #f1f5f9; color: var(--gray); border: 1px solid #e2e8f0; }
.status-card.support  { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }

.status-icon {
    width: 42px; height: 42px;
    border-radius: .625rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; flex-shrink: 0;
}
.given    .status-icon { background: #a7f3d0; color: var(--emerald-dark); }
.pending  .status-icon { background: #fde68a; color: #92400e; }
.reserved .status-icon { background: #c7d2fe; color: var(--indigo); }
.unavail  .status-icon { background: #e2e8f0; color: var(--gray); }
.support  .status-icon { background: #fecdd3; color: #be123c; }
.support-team-cta {
    display: flex;
    flex-direction: column;
    gap: .5rem;
}
.support-team-cta-text {
    font-size: .78rem;
    color: var(--gray);
    font-weight: 500;
}

/* Compteur */
.countdown-chip {
    display: inline-flex; align-items: center; gap: .3rem;
    background: rgba(0,0,0,.07); border-radius: 50px;
    padding: 2px 10px; font-size: .75rem; font-weight: 700;
    font-variant-numeric: tabular-nums;
}
.countdown-chip.critical {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}

/* Boutons action */
.btn-action-primary {
    width: 100%; padding: 13px;
    border-radius: 50px; border: none;
    background: var(--emerald); color: white;
    font-weight: 700; font-size: .95rem;
    cursor: pointer; transition: all .2s;
    box-shadow: 0 4px 14px rgba(16,185,129,.3);
}
.btn-action-primary:hover { background: var(--emerald-dark); transform: translateY(-1px); }

.btn-action-outline {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: 7px 16px; border-radius: 50px;
    border: 1.5px solid #e2e8f0; background: white;
    color: var(--indigo-dark); font-size: .82rem; font-weight: 600;
    cursor: pointer; transition: all .2s;
}
.btn-action-outline:hover { border-color: var(--emerald); color: var(--emerald); }
.btn-action-outline.danger:hover { border-color: #e11d48; color: #e11d48; }

/* Demande en attente (propriétaire) */
.request-item {
    display: flex; align-items: center; gap: .75rem;
    background: var(--light); border-radius: .75rem;
    padding: .75rem; border: 1px solid #e2e8f0;
    margin-bottom: .5rem;
}
.request-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: var(--emerald-soft); color: var(--emerald);
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 1rem; flex-shrink: 0;
}
.request-name { font-weight: 700; color: var(--indigo-dark); font-size: .875rem; }
.request-timer { font-size: .72rem; color: var(--gray); }

/* ── SAISIE ── */
.chat-input-bar {
    flex-shrink: 0;
    background: white;
    border-top: 1px solid #f1f5f9;
    padding: .625rem .875rem;
    padding-bottom: calc(.625rem + env(safe-area-inset-bottom, 0px));
}

.chat-input-row {
    display: flex; align-items: flex-end; gap: .5rem;
}

.chat-input-wrap {
    flex: 1; display: flex; align-items: flex-end;
    background: var(--light); border: 1.5px solid #e2e8f0;
    border-radius: 1.25rem;
    padding: .375rem .375rem .375rem .875rem;
    transition: border-color .2s;
}
.chat-input-wrap:focus-within { border-color: var(--emerald); }

#messageInput {
    flex: 1; border: none; background: none; outline: none;
    resize: none; font-size: .9rem; line-height: 1.5;
    max-height: 120px; padding: .25rem 0;
    color: var(--indigo-dark); scrollbar-width: none;
}
#messageInput::placeholder { color: #94a3b8; }

.btn-attach {
    width: 34px; height: 34px;
    border: none; background: none; color: var(--gray);
    font-size: 1.1rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; border-radius: .5rem; transition: all .2s;
}
.btn-attach:hover { color: var(--emerald); background: var(--emerald-soft); }

.btn-send {
    width: 42px; height: 42px; border-radius: 50%;
    border: none; background: var(--emerald); color: white;
    font-size: 1rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0;
    transition: all .2s;
    box-shadow: 0 4px 12px rgba(16,185,129,.3);
}
.btn-send:hover   { background: var(--emerald-dark); transform: scale(1.05); }
.btn-send:disabled{ background: #94a3b8; box-shadow: none; transform: none; cursor: not-allowed; }

/* Preview fichier */
.file-chip {
    display: inline-flex; align-items: center; gap: .5rem;
    background: var(--emerald-soft); color: var(--emerald);
    border-radius: 50px; padding: 4px 12px;
    font-size: .78rem; font-weight: 600;
    border: 1px solid #a7f3d0; margin-bottom: .5rem;
}
.file-chip button { background: none; border: none; color: #e11d48; padding: 0; line-height: 1; cursor: pointer; }

/* Modals */
.modal-content   { border: none; border-radius: 1.25rem; }
.modal-header    { border: none; padding: 1.25rem 1.5rem .75rem; }
.modal-footer    { border: none; padding: .75rem 1.5rem 1.25rem; }
.modal-body      { padding: 1rem 1.5rem; }

/* Toast */
.toast-container { z-index: 1100; }

/* =============================================
   HIGH-TECH 2026 OVERLAY
   ============================================= */
:root {
    --tech-bg-1: #f8fafc;
    --tech-bg-2: #eef2f7;
    --tech-cyan: #06b6d4;
    --tech-violet: #6366f1;
    --tech-lime: #10b981;
    --tech-glass: rgba(255, 255, 255, 0.78);
    --tech-border: rgba(148, 163, 184, 0.30);
}

.chat-page {
    background:
        radial-gradient(900px 320px at -10% -25%, rgba(6, 182, 212, 0.10), transparent 60%),
        radial-gradient(760px 280px at 105% -15%, rgba(99, 102, 241, 0.10), transparent 62%),
        linear-gradient(160deg, var(--tech-bg-1), var(--tech-bg-2));
}

.chat-header,
.chat-status-bar,
.chat-input-bar {
    position: relative;
    z-index: 2;
    background: var(--tech-glass) !important;
    backdrop-filter: blur(18px);
    border-color: var(--tech-border) !important;
}

.chat-header {
    box-shadow: 0 10px 30px rgba(2, 6, 23, 0.35);
}

.chat-header-title {
    color: #1e293b;
    letter-spacing: 0.2px;
}

.chat-header-badge {
    background: rgba(16, 185, 129, 0.14);
    color: #047857;
    border: 1px solid rgba(16, 185, 129, 0.30);
}

.chat-messages {
    position: relative;
    z-index: 1;
    background: transparent !important;
}

.message-bubble {
    border: 1px solid rgba(148, 163, 184, 0.20);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.10);
}

.message-bubble.sent {
    background: linear-gradient(140deg, #06b6d4, #6366f1) !important;
    border-color: rgba(99, 102, 241, 0.28);
    box-shadow: 0 10px 26px rgba(79, 70, 229, 0.20);
}

.message-bubble.received {
    background: rgba(255, 255, 255, 0.86) !important;
    color: #1e293b !important;
    border-color: rgba(148, 163, 184, 0.24) !important;
}

.message-bubble.received .text-muted,
.message-bubble.received small {
    color: #64748b !important;
}

.message-row.sent {
    animation: techSlideInRight 240ms ease-out both;
}

.message-row.received {
    animation: techSlideInLeft 240ms ease-out both;
}

@keyframes techSlideInRight {
    from { opacity: 0; transform: translate3d(10px, 6px, 0) scale(0.995); }
    to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
}

@keyframes techSlideInLeft {
    from { opacity: 0; transform: translate3d(-10px, 6px, 0) scale(0.995); }
    to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
}

.btn-action-primary,
.btn-send {
    background: linear-gradient(135deg, #06b6d4, #6366f1);
    border: 1px solid rgba(103, 232, 249, 0.35);
    box-shadow: 0 10px 22px rgba(6, 182, 212, 0.3);
}

.btn-action-primary:hover,
.btn-send:hover {
    filter: brightness(1.07);
    box-shadow: 0 14px 30px rgba(99, 102, 241, 0.34);
}

.btn-send {
    animation: sendPulse 3.8s ease-in-out infinite;
}

@keyframes sendPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.00), 0 6px 14px rgba(6, 182, 212, 0.22); }
    50%      { box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.04), 0 8px 16px rgba(6, 182, 212, 0.26); }
}

.status-card {
    background: rgba(255, 255, 255, 0.88) !important;
    color: #1e293b !important;
    border-color: rgba(148, 163, 184, 0.26) !important;
}

.status-icon {
    box-shadow: inset 0 0 0 1px rgba(226, 232, 240, 0.14);
}

.support-team-cta-text {
    color: #64748b;
}

#messageInput {
    color: #1e293b;
}

#messageInput::placeholder {
    color: #94a3b8;
}

.input-group,
.chat-input-wrap {
    background: rgba(255, 255, 255, 0.90) !important;
    border-color: rgba(148, 163, 184, 0.32) !important;
}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =============================================
    // 1. ÉLÉMENTS & CONSTANTES
    // =============================================
    const currentUserId    = <?php echo e(auth()->id() ?? 'null'); ?>;
    const messageContainer = document.getElementById('messageContainer');
    const chatForm         = document.getElementById('donationChatForm');
    const messageInput     = document.getElementById('messageInput');
    const attachmentInput  = document.getElementById('attachment_files');
    const attachmentPreview= document.getElementById('attachmentPreview');
    const imagePreviewModalEl = document.getElementById('imagePreviewModal');
    const modalPreviewImage   = document.getElementById('modalPreviewImage');
    const imagePreviewModal   = imagePreviewModalEl ? new bootstrap.Modal(imagePreviewModalEl) : null;
    const confirmModalEl = document.getElementById('confirmModal');
    const confirmForm = document.getElementById('confirmForm');
    const confirmModalTitle = document.getElementById('confirmModalTitle');
    const confirmModalBody = document.getElementById('confirmModalBody');

    // Injecte correctement l'action POST dans la modale de confirmation
    // pour éviter un submit vers l'URL courante (/messages/{conversation}/donation).
    if (confirmModalEl && confirmForm) {
        confirmModalEl.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const actionUrl = trigger.getAttribute('data-url');
            const title = trigger.getAttribute('data-title') || 'Confirmation';
            const body = trigger.getAttribute('data-body') || 'Confirmez-vous cette action ?';

            if (actionUrl) confirmForm.action = actionUrl;
            if (confirmModalTitle) confirmModalTitle.textContent = title;
            if (confirmModalBody) confirmModalBody.innerHTML = body;
        });
    }

    // =============================================
    // 2. UTILITAIRES
    // =============================================
    
    // Fonction de scroll robuste
    function scrollToBottom() {
        if (!messageContainer) return;
        
        // Tentative 1 : Scroll instantané
        messageContainer.scrollTop = messageContainer.scrollHeight;

        // Tentative 2 : Utilisation de scrollIntoView sur le dernier message
        const lastMessage = messageContainer.lastElementChild;
        if (lastMessage) {
            lastMessage.scrollIntoView({ behavior: 'instant', block: 'end' });
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function showToast(msg, type = 'success') {
        const bg   = type === 'success' ? 'bg-success' : 'bg-danger';
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-x-octagon-fill';
        const html = `
            <div class="toast align-items-center ${bg} text-white border-0 shadow-lg"
                 role="alert" data-bs-delay="4000">
                <div class="d-flex">
                    <div class="toast-body fw-bold">
                        <i class="bi ${icon} me-2"></i>${msg}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-3 m-auto"
                            data-bs-dismiss="toast"></button>
                </div>
            </div>`;
        const container = document.querySelector('.toast-container');
        if (!container) return;
        container.insertAdjacentHTML('beforeend', html);
        new bootstrap.Toast(container.lastElementChild).show();
    }

    // =============================================
    // 3. RENDU PIÈCES JOINTES (MESSAGES)
    // =============================================
    function renderAttachments(attachments) {
        if (!Array.isArray(attachments) || attachments.length === 0) return '';

        return attachments.map(path => {
            const clean = String(path).replace(/^\/+/, '');
            const url   = clean.startsWith('storage/') ? `/${clean}` : `/storage/${clean}`;
            const ext   = (clean.split('.').pop() || '').toLowerCase();

            if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
                return `
                    <div class="mt-2">
                        <img src="${url}" alt="Image"
                             class="img-fluid rounded-3 border message-zoom-img"
                             style="max-width:220px;max-height:220px;object-fit:cover;cursor:zoom-in;"
                             data-image="${url}">
                    </div>`;
            }

            return `
                <div class="mt-2">
                    <a href="${url}" target="_blank" class="btn btn-sm btn-light border">
                        <i class="bi bi-paperclip me-1"></i>Voir le fichier
                    </a>
                </div>`;
        }).join('');
    }

    // =============================================
    // 4. AFFICHER UN MESSAGE DANS LE DOM
    // =============================================
    function appendMessage(msg, isSent) {
        if (!msg?.id || !messageContainer) return;
        if (messageContainer.querySelector(`[data-message-id="${msg.id}"]`)) return;

        const timeDisplay   = msg.created_at_formatted || "À l'instant";
        const hasContent    = msg.content && msg.content.trim() !== '';
        const contentHtml   = hasContent
            ? `<div>${escapeHtml(msg.content).replace(/\n/g, '<br>')}</div>`
            : '';
        const attachHtml    = renderAttachments(msg.attachment_urls || []);
        const checkIcon     = isSent
            ? (msg.read
                ? '<i class="bi bi-check2-all text-info small"></i>'
                : '<i class="bi bi-check2 text-white-50 small"></i>')
            : '';
        const bubbleClass   = isSent ? 'bg-primary text-white' : 'bg-white border';

        const div = document.createElement('div');
        div.className       = `d-flex ${isSent ? 'justify-content-end' : 'justify-content-start'} mb-3`;
        div.dataset.messageId = msg.id;
        div.innerHTML = `
            <div class="p-3 rounded-4 ${bubbleClass} shadow-sm" style="max-width:82%;">
                ${contentHtml}
                ${attachHtml}
                <div class="d-flex justify-content-end align-items-center mt-2 gap-1">
                    <small class="opacity-75" style="font-size:.7rem;">${timeDisplay}</small>
                    ${checkIcon}
                </div>
            </div>`;

        messageContainer.appendChild(div);
    }

    // =============================================
    // 5. ENVOI DE MESSAGE
    // =============================================
    chatForm?.addEventListener('submit', function (e) {
        e.preventDefault();

        const hasText = messageInput.value.trim() !== '';
        const hasFile = attachmentInput?.files?.length > 0;
        if (!hasText && !hasFile) {
            showToast('Ajoutez un message ou une pièce jointe.', 'danger');
            return;
        }

        const btn  = chatForm.querySelector('#sendBtn');
        const orig = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch("<?php echo e(route('messages.donation_store', $item->id)); ?>", {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' },
            body:    new FormData(chatForm),
        })
        .then(async r => {
            const data = await r.json();
            if (!r.ok) throw new Error(data.error || "Erreur lors de l'envoi.");
            return data;
        })
        .then(data => {
            if (!data.success) return;
            data.message.created_at_formatted = "À l'instant";
            appendMessage(data.message, true);
            scrollToBottom();
            chatForm.reset();
            if (attachmentPreview) attachmentPreview.innerHTML = '';
            messageInput.focus();
        })
        .catch(err => showToast(err.message, 'danger'))
        .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
    });

    // =============================================
    // 6. POLLING — NOUVEAUX MESSAGES
    // =============================================
    function loadLatest() {
        if (!messageContainer) return;

        const lastId = messageContainer
            .querySelector('.d-flex[data-message-id]:last-child')
            ?.dataset?.messageId || 0;

        const atBottom = (messageContainer.scrollTop + messageContainer.clientHeight)
                       >= (messageContainer.scrollHeight - 50);

        fetch(`<?php echo e(route('messages.donation_latest', $item->id)); ?>?last_id=${lastId}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(d => {
            // Mise à jour des coches "lu"
            d.read_ids?.forEach(id => {
                const check = messageContainer.querySelector(`[data-message-id="${id}"] .bi-check2`);
                if (check) check.className = 'bi bi-check2-all text-info small';
            });

            // Nouveaux messages
            if (d.messages?.length) {
                d.messages.forEach(m => appendMessage(m, m.sender_id === currentUserId));
                if (atBottom) scrollToBottom();
            }
        })
        .catch(() => {});
    }

    // =============================================
    // 7. PRÉVISUALISATION FICHIERS SÉLECTIONNÉS
    // =============================================
    function renderSelectedFiles() {
        if (!attachmentPreview) return;
        attachmentPreview.innerHTML = '';

        Array.from(attachmentInput.files).forEach((file, index) => {
            const div = document.createElement('div');
            div.className = 'position-relative me-2 mb-2';

            const removeBadge = `
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill
                              bg-danger border border-light" style="cursor:pointer; z-index:10;"
                      onclick="removeSelectedFile(${index})">
                    <i class="bi bi-x"></i>
                </span>`;

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => {
                    div.innerHTML = `
                        <img src="${e.target.result}"
                             class="rounded border shadow-sm"
                             style="width:60px;height:60px;object-fit:cover;">
                        ${removeBadge}`;
                };
                reader.readAsDataURL(file);
            } else {
                div.innerHTML = `
                    <div class="rounded border bg-light d-flex align-items-center
                                justify-content-center shadow-sm"
                         style="width:60px;height:60px;">
                        <i class="bi bi-file-earmark-text fs-4 text-secondary"></i>
                    </div>
                    ${removeBadge}`;
            }
            attachmentPreview.appendChild(div);
        });
    }

    window.removeSelectedFile = function (index) {
        const dt = new DataTransfer();
        Array.from(attachmentInput.files).forEach((f, i) => {
            if (i !== index) dt.items.add(f);
        });
        attachmentInput.files = dt.files;
        renderSelectedFiles();
    };

    attachmentInput?.addEventListener('change', () => {
        if (attachmentInput.files.length > 0) {
            renderSelectedFiles();
            showToast(`${attachmentInput.files.length} fichier(s) prêt(s).`);
        } else {
            if (attachmentPreview) attachmentPreview.innerHTML = '';
        }
    });

    // =============================================
    // 8. ZOOM IMAGE (Délégué)
    // =============================================
    document.addEventListener('click', function (e) {
        const img = e.target.closest('.message-zoom-img');
        if (!img || !modalPreviewImage || !imagePreviewModal) return;
        e.preventDefault();
        modalPreviewImage.src = img.dataset.image;
        imagePreviewModal.show();
    });

    imagePreviewModalEl?.addEventListener('hidden.bs.modal', () => {
        if (modalPreviewImage) modalPreviewImage.src = '';
    });

    // =============================================
    // 9. INITIALISATION DU SCROLL
    // =============================================
    
    // 1. Scroll immédiat au chargement du script
    scrollToBottom();
    
    // 2. Scroll après un court délai (laisse le temps au navigateur de rendre le CSS)
    setTimeout(scrollToBottom, 200);

    // 3. Scroll quand toutes les images de la page sont chargées
    window.addEventListener('load', scrollToBottom);

    // =============================================
    // 10. COUNTDOWNS DEMANDES / RESERVATIONS (24H)
    // =============================================
    const requestExpiryTs = <?php echo e($requestExpiresAt ?? 'null'); ?>;
    const reservationExpiryTs = <?php echo e($reservationExpiresAt ?? 'null'); ?>;
    const requestCountdownEl = document.getElementById('countdownRequestDisplay');
    const reservationCountdownEl = document.getElementById('countdownReservationDisplay');

    const TWELVE_HOURS_MS = 12 * 60 * 60 * 1000;

    const formatRemaining = (ms) => {
        if (ms <= 0) return 'Expiré';
        const totalSeconds = Math.floor(ms / 1000);
        const hours = Math.floor(totalSeconds / 3600).toString().padStart(2, '0');
        const minutes = Math.floor((totalSeconds % 3600) / 60).toString().padStart(2, '0');
        const seconds = Math.floor(totalSeconds % 60).toString().padStart(2, '0');
        return `${hours}:${minutes}:${seconds}`;
    };

    const updateMainCountdowns = () => {
        if (requestCountdownEl && requestExpiryTs) {
            const remaining = requestExpiryTs - Date.now();
            requestCountdownEl.textContent = formatRemaining(remaining);
            requestCountdownEl.classList.toggle('critical', remaining > 0 && remaining <= TWELVE_HOURS_MS);
        }
        if (reservationCountdownEl && reservationExpiryTs) {
            const remaining = reservationExpiryTs - Date.now();
            reservationCountdownEl.textContent = formatRemaining(remaining);
            reservationCountdownEl.classList.toggle('critical', remaining > 0 && remaining <= TWELVE_HOURS_MS);
        }
    };

    const ownerCountdownEls = document.querySelectorAll('[id^="countdown-owner-"][data-requested-at]');
    const updateOwnerCountdowns = () => {
        ownerCountdownEls.forEach((el) => {
            const requestedAt = Date.parse(el.dataset.requestedAt || '');
            if (Number.isNaN(requestedAt)) {
                el.textContent = '--:--:--';
                return;
            }
            const expiresAt = requestedAt + (24 * 60 * 60 * 1000);
            const remaining = expiresAt - Date.now();
            el.textContent = formatRemaining(remaining);
            el.classList.toggle('text-danger', remaining > 0 && remaining <= TWELVE_HOURS_MS);
            el.classList.toggle('fw-bold', remaining > 0 && remaining <= TWELVE_HOURS_MS);
        });
    };

    updateMainCountdowns();
    updateOwnerCountdowns();
    setInterval(() => {
        updateMainCountdowns();
        updateOwnerCountdowns();
    }, 1000);

    // Lancement du polling
    setInterval(loadLatest, 3000);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app5', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/show_donation.blade.php ENDPATH**/ ?>