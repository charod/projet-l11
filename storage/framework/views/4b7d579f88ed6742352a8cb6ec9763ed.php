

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

<div class="min-vh-100 d-flex flex-column bg-light">

    
    <header class="bg-white shadow-sm border-bottom">
        <div class="container py-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="<?php echo e(route('messages.index', ['tab' => 'echange'])); ?>" class="text-dark">
                    <i class="bi bi-chevron-left fs-3"></i>
                </a>
                <h1 class="h5 mb-0 fw-bold text-primary"><?php echo e($interlocutor->name); ?></h1>
                <div style="width: 40px;"></div>
            </div>
            <div class="text-center">
                <a href="<?php echo e(route('donations.show', $item->id)); ?>">
                    <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                        class="rounded-circle border border-5 border-white shadow-lg"
                        style="width: 90px; height: 90px; object-fit: cover;">
                </a>
                <h5 class="mt-3 mb-1 text-success fw-bold">
                    <i class="bi bi-gift-fill me-2"></i><?php echo e($item->name); ?>

                </h5>
                <small class="text-muted">
                    <?php if($interlocutor->is_online): ?>
                        <span class="text-success"><i class="bi bi-circle-fill me-1"></i>En ligne</span>
                    <?php else: ?>
                        <span class="text-secondary"><i class="bi bi-clock me-1"></i><?php echo e($interlocutor->last_seen?->diffForHumans() ?? 'Hors ligne'); ?></span>
                    <?php endif; ?>
                </small>
            </div>
        </div>
    </header>

    
    <main class="flex-grow-1 overflow-auto p-3 bg-light" id="messageContainer">
        <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <div class="d-flex <?php echo e($message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start'); ?> mb-3" data-message-id="<?php echo e($message->id); ?>">
                <div class="p-3 rounded-4 <?php echo e($message->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-white border'); ?> shadow-sm" style="max-width: 82%;">
                    <?php echo nl2br(e($message->content)); ?>

                    <div class="d-flex justify-content-end align-items-center mt-2 gap-1">
                        <small class="opacity-75" style="font-size: 0.7rem;">
                            <?php echo e(Carbon::parse($message->created_at)->format('H:i')); ?>

                        </small>
                        <?php if($message->sender_id === auth()->id()): ?>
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

<div class="fixed-bottom-chat-bar bg-white border-top shadow-lg" style="z-index: 1030;">
    <div class="container py-2 border-bottom">
        <div class="text-center">
            <?php if(auth()->guard()->check()): ?>
                <?php if(!$isOwner): ?>
                    
                    
                    
                    <?php if($donationStatus === 'given'): ?>
                        <div class="bg-success text-white p-3 rounded-4 shadow">
                            <i class="bi bi-gift-fill fs-4"></i>
                            <p class="fw-bold mb-0">Don donné !</p>
                            <small class="d-block opacity-75">Cet article a été transmis avec succès.</small>
                        </div>

                    
                    <?php elseif($donationStatus === 'available' || $requestStatus === 'rejected'): ?>
                        <button class="btn btn-success btn-lg px-5 rounded-pill shadow-lg fw-bold" data-bs-toggle="modal" data-bs-target="#requestReservationModal">
                            Demander la réservation
                        </button>

                    
                    <?php elseif($requestStatus === 'pending'): ?>
                        <div class="bg-info text-white p-3 rounded-4 shadow">
                            <i class="bi bi-hourglass-split fs-4"></i>
                            <p class="fw-bold mb-0">En attente de validation</p>
                            <?php if(isset($requestExpiresAt) && $requestExpiresAt): ?>
                                <small class="d-block opacity-75">Expire dans <span id="countdownRequestDisplay">...</span></small>
                            <?php endif; ?>
                        </div>

                    
                    <?php elseif($requestStatus === 'accepted'): ?>
                        <div class="bg-success text-white p-3 rounded-4 shadow">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                            <p class="fw-bold mb-0">Réservé !</p>
                            <?php if($reservationExpiresAt): ?>
                                <small class="d-block opacity-75">Retrait avant <span id="countdownReservationDisplay">...</span></small>
                            <?php endif; ?>
                        </div>

                    
                    <?php else: ?>
                        <div class="bg-secondary text-white p-3 rounded-4 shadow">
                            <i class="bi bi-slash-circle fs-4"></i>
                            <p class="fw-bold mb-0">Indisponible</p>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    
                    <?php if($donationStatus === 'pending' && $pendingRequests->isNotEmpty()): ?>
                        <div class="bg-warning text-dark p-3 rounded-4 shadow mb-2">
                            <i class="bi bi-list-stars fs-4"></i>
                            <p class="fw-bold mb-0"><?php echo e($pendingRequests->count()); ?> demande(s) en attente</p>
                        </div>
                        <div class="d-grid gap-2">
                            <?php $__currentLoopData = $pendingRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-light p-2 rounded shadow-sm d-flex justify-content-between align-items-center">
                                    <div class="text-start">
                                        <strong class="d-block"><?php echo e($req->user->name); ?></strong>
                                        <small class="text-muted">
                                            <i class="bi bi-clock-fill text-warning"></i>
                                            <span id="countdown-owner-<?php echo e($req->id); ?>" data-requested-at="<?php echo e($req->requested_at->toDateTimeString()); ?>">...</span>
                                        </small>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#confirmModal"
                                                    data-url="<?php echo e(route('reservation-requests.accept', $req)); ?>"
                                                    data-title="Accepter" data-body="Accepter <?php echo e($req->user->name); ?> ?">
                                            Accepter
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#confirmModal"
                                                    data-url="<?php echo e(route('reservation-requests.reject', $req)); ?>"
                                                    data-title="Refuser" data-body="Refuser <?php echo e($req->user->name); ?> ?">
                                            Refuser
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                    <?php elseif($donationStatus === 'reserved' && $reserver): ?>
                        <div class="bg-info text-white p-3 rounded-4 shadow mb-2">
                            <i class="bi bi-person-check-fill fs-4"></i>
                            <p class="fw-bold mb-0">Réservé par <?php echo e($reserver->name); ?></p>
                        </div>
                        <button class="btn btn-success btn-lg px-5 rounded-pill shadow"
                                    data-bs-toggle="modal" data-bs-target="#confirmModal"
                                    data-url="<?php echo e(route('donations.mark_given', $item->id)); ?>"
                                    data-title="Marquer comme donné"
                                    data-body="Confirmer le don à <?php echo e($reserver->name); ?> ?">
                            Marquer comme donné
                        </button>

                    <?php elseif($donationStatus === 'available'): ?>
                        <div class="bg-light p-3 rounded-4 border">
                            <i class="bi bi-hourglass-split fs-4 text-muted"></i>
                            <p class="text-muted fw-bold mb-0">En attente d’une demande</p>
                        </div>

                    <?php else: ?>
                        
                        <div class="bg-success text-white p-3 rounded-4 shadow">
                            <i class="bi bi-gift fs-4"></i>
                            <p class="fw-bold mb-0">Don donné</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>

            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary btn-lg px-5 rounded-pill shadow">
                    Se connecter
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="p-3 bg-white border-top shadow-lg" style="padding-bottom: calc(1rem + env(safe-area-inset-bottom, 0px));">
    <form id="donationChatForm" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="recipient_id" value="<?php echo e($interlocutor->id); ?>">
        <div class="input-group shadow-sm rounded-pill overflow-hidden">
            <button type="button" class="btn btn-outline-secondary border-0 rounded-start-pill" onclick="document.getElementById('attachment_files').click()">
                <i class="bi bi-paperclip fs-5"></i>
            </button>
            <input type="file" name="attachment_files[]" id="attachment_files" multiple class="d-none">
            <input type="text" name="content" id="messageInput" class="form-control border-0" placeholder="Votre message..." autocomplete="off">
            <button type="submit" class="btn btn-primary rounded-end-pill border-0" id="sendBtn">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </form>
</div>

<div class="modal fade" id="requestReservationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content overflow-hidden border-0 shadow-2xl rounded-4">
            <div class="modal-header text-white text-center py-5 position-relative" 
                style="background: linear-gradient(135deg, #28a745, #20c997);">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                <i class="bi bi-gift-fill fs-1 mb-3"></i>
                <h4 class="fw-bold mb-0">Réserver ce don</h4>
            </div>
            <form id="reserveForm" action="<?php echo e(route('donations.request_reservation', $item->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body text-center py-5 bg-light">
                    <img src="<?php echo e($item->photos->first()?->url ?? asset('images/default.png')); ?>"
                        class="img-fluid rounded-4 shadow-lg mb-4"
                        style="width: 180px; height: 180px; object-fit: cover; border: 8px solid white;">
                    <h5 class="fw-bold text-dark"><?php echo e($item->name); ?></h5>
                    <p class="lead text-muted mb-4">Offert par <strong class="text-success"><?php echo e($item->user->name); ?></strong></p>
                    <div class="alert alert-success d-inline-block px-5 py-3 rounded-pill shadow-sm">
                        Gratuit • Retrait en main propre
                    </div>
                </div>
                <div class="modal-footer bg-white pt-4 pb-5 border-0">
                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-lg py-4 rounded-pill">
                        Oui, je réserve ce don !
                    </button>
                    <button type="button" class="btn btn-link text-muted w-100" data-bs-dismiss="modal">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-2xl border-0">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title fw-bold" id="confirmModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-3"></i>
                <p id="confirmModalBody" class="lead"></p>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="confirmForm" method="POST">
                    <?php echo csrf_field(); ?>
                    
                    <button type="submit" class="btn btn-success" id="confirmSubmitBtn">Confirmer</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root { --bs-primary: #4361ee; --bs-success: #28a745; --bs-info: #0dcaf0; }
    .bg-gradient-info { background: linear-gradient(135deg, #17a2b8, #0dcaf0) !important; }
    .bg-gradient-success { background: linear-gradient(135deg, #28a745, #20c997) !important; }
    .bg-gradient-warning { background: linear-gradient(135deg, #ffc107, #fd7e14) !important; } 
    .bg-gradient-secondary { background: linear-gradient(135deg, #6c757d, #495057) !important; }
    .shadow-lg { box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important; }
    .shadow-2xl { box-shadow: 0 25px 20px rgba(0,0,0,0.25) !important; }
    .fixed-bottom { backdrop-filter: blur(10px); }
    main { 
        /* Correction : Assurez-vous que l'espace est suffisant pour les deux footers */
        padding-bottom: 200px !important; 
    }
    .fixed-bottom {
        padding-bottom: env(safe-area-inset-bottom, 20px); /* Pour iPhone notch */
    }
    body {
        /* Correction : Assurez-vous que le body ne crée pas de scroll inattendu */
        min-height: 100vh;
    }
#messageContainer {
    height: 600px; /* OU height: 70vh; */
    overflow-y: auto !important;
    display: flex;
    flex-direction: column;
}

/* On s'assure que le dernier élément pousse vers le bas */
#messageContainer > div:last-child {
    margin-bottom: 10px;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    
document.addEventListener('DOMContentLoaded', function () {
    const currentUserId = <?php echo e(auth()->id() ?? 'null'); ?>;
    const messageContainer = document.getElementById('messageContainer');

    // SCROLL FIABLE AMÉLIORÉ: Multiples tentatives à différents délais
    function scrollToBottom() {
       if (!messageContainer) return;
  window.requestAnimationFrame(() => {
        messageContainer.scrollTo({
            top: messageContainer.scrollHeight,
            behavior: 'instant' // 'smooth' peut parfois échouer si le contenu s'ajoute encore
        });
        
        // Sécurité supplémentaire : forcer une nouvelle fois après un micro-délai
        setTimeout(() => {
            messageContainer.scrollTop = messageContainer.scrollHeight;
        }, 100);
    });
    }

    // TOAST (Non modifié)
    function showToast(msg, type = 'success') {
        const bg = type === 'success' ? 'bg-success' : 'bg-danger';
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-x-octagon-fill';
        const toast = `<div class="toast align-items-center ${bg} text-white border-0 shadow-lg" role="alert" data-bs-delay="4000">
            <div class="d-flex"><div class="toast-body fw-bold"><i class="bi ${icon} me-2"></i>${msg}</div>
            <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast"></button></div></div>`;
        const c = document.querySelector('.toast-container');
        c.insertAdjacentHTML('beforeend', toast);
        new bootstrap.Toast(c.lastElementChild).show();
    }
function appendMessage(msg, isSent) {
        if (!msg.id || messageContainer.querySelector(`[data-message-id="${msg.id}"]`)) return;

        // PRIORITÉ : Si le serveur envoie une date formatée, on l'utilise. 
        // SINON, on affiche "À l'instant".
        let timeDisplay = msg.created_at_formatted || "À l'instant";

        const div = document.createElement('div');
        div.className = `d-flex ${isSent ? 'justify-content-end' : 'justify-content-start'} mb-3`;
        div.dataset.messageId = msg.id;

        const checkIcon = isSent
            ? (msg.read ? '<i class="bi bi-check2-all text-info small"></i>' : '<i class="bi bi-check2 text-white-50 small"></i>')
            : '';
        
        const contentHtml = msg.content ? msg.content.replace(/\n/g, '<br>') : '';

        div.innerHTML = `
            <div class="p-3 rounded-4 ${isSent ? 'bg-primary text-white' : 'bg-white border'} shadow-sm" style="max-width: 82%;">
                ${contentHtml}
                <div class="d-flex justify-content-end align-items-center mt-2 gap-1">
                    <small class="opacity-75" style="font-size: 0.7rem;">${timeDisplay}</small>
                    ${checkIcon}
                </div>
            </div>
        `;

        messageContainer.appendChild(div);
    }
    // --- FONCTION GÉNÉRIQUE CHRONOMÈTRE --- (Non modifiée)
    function startCountdown(expiryTimeMs, displayElementId, expiredCallback) {
        const countdownDisplay = document.getElementById(displayElementId);
        if (!expiryTimeMs || !countdownDisplay) return;

        const interval = setInterval(() => {
            const nowMs = new Date().getTime();
            const distance = expiryTimeMs - nowMs;

            if (distance < 0) {
                clearInterval(interval);
                expiredCallback();
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            const h = String(hours).padStart(2, '0');
            const m = String(minutes).padStart(2, '0');
            const s = String(seconds).padStart(2, '0');

            countdownDisplay.innerHTML = `<i class="bi bi-clock-fill me-1"></i> ${h}h ${m}m ${s}s`;
        }, 1000);
    }

    // Chronomètres (Non modifiés)
    const requestExpiresAt = <?php echo e($requestExpiresAt ?? 'null'); ?>;
    startCountdown(requestExpiresAt, 'countdownRequestDisplay', () => {
        const display = document.getElementById('countdownRequestDisplay');
        if(display) {
            display.parentElement.innerHTML = '<div class="alert alert-danger mb-0 fw-bold"><i class="bi bi-x-circle-fill me-1"></i> Demande expirée (24h écoulées)</div>';
        }
        showToast("Votre demande de réservation a expiré après 24h sans réponse.", 'danger');
        setTimeout(() => location.reload(), 2000);
    });

    const reservationExpiresAt = <?php echo e($reservationExpiresAt ?? 'null'); ?>;
    startCountdown(reservationExpiresAt, 'countdownReservationDisplay', () => {
        const display = document.getElementById('countdownReservationDisplay');
        if(display) {
            display.parentElement.innerHTML = '<div class="alert alert-danger mb-0 fw-bold"><i class="bi bi-x-circle-fill me-1"></i> Réservation expirée (Délai de retrait dépassé)</div>';
        }
        showToast("Le délai de retrait (24h) est dépassé. La réservation a été annulée.", 'danger');
        setTimeout(() => location.reload(), 2000);
    });

    document.querySelectorAll('[id^="countdown-owner-"]').forEach(el => {
        const requestedAt = el.dataset.requestedAt;

        if (!requestedAt) {
            el.innerHTML = '<span class="text-muted">Date inconnue</span>';
            return;
        }

        const expiryTimeMs = new Date(requestedAt).getTime() + (24 * 60 * 60 * 1000); 

        const update = () => {
            const diff = expiryTimeMs - Date.now();
            if (diff <= 0) {
                el.innerHTML = '<span class="text-danger fw-bold">Expirée !</span>';
                return;
            }

            const h = Math.floor(diff / (3600000)).toString().padStart(2, '0');
            const m = Math.floor((diff % 3600000) / 60000).toString().padStart(2, '0');
            const s = Math.floor((diff % 60000) / 1000).toString().padStart(2, '0');

            el.innerHTML = `${h}:${m}:${s}`;
        };

        update(); 
        setInterval(update, 1000);
    });

    // 1. ENVOI MESSAGE (AJAX) - CORRIGÉ POUR UNE MEILLEURE GESTION DES ERREURS
    document.getElementById('donationChatForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const fd = new FormData(this);
        const btn = this.querySelector('#sendBtn');
        const orig = btn.innerHTML;
        const messageInput = document.getElementById('messageInput');
        
        if (messageInput.value.trim() === '') return;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch("<?php echo e(route('messages.donation_store', $item->id)); ?>", {
            method: 'POST', body: fd,
        })
        .then(r => {
            if (!r.ok) {
                // Tente de récupérer les 100 premiers caractères de la réponse pour le débogage
                return r.text().then(text => { 
                    console.error(`Erreur HTTP: ${r.status}. Réponse: ${text.substring(0, 100)}...`);
                    // Lance une erreur pour passer au catch
                    throw new Error('Échec de la requête d\'envoi du message.'); 
                });
            }
            return r.json();
        })
     .then(d => {
    if (d.success) {
     if (!d.message.created_at || isNaN(new Date(d.message.created_at).getTime())) {
            // Utilise la date courante du client pour l'affichage immédiat (format ISO standard)
            d.message.created_at = new Date().toISOString(); 
        }
        // --- FIN DE CORRECTION ---
        
        appendMessage(d.message, true); 
        scrollToBottom(); 
        this.reset();
        messageInput.focus();
    } else {
        showToast(d.error || 'Erreur lors de l\'envoi du message.', 'danger');
    }
        })
        .catch(error => {
             console.error('Erreur lors de l\'envoi du message:', error);
             showToast('Erreur réseau/serveur lors de l\'envoi du message. (Code CSRF expiré ?)', 'danger');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = orig;
        });
    });

    // 2. RÉSERVATION (AJAX) - Non modifié
    document.getElementById('reserveForm')?.addEventListener('submit', function (e) {
        // ... (logique de réservation AJAX) ...
        e.preventDefault();
        const btn = this.querySelector('button[type="submit"]');
        const orig = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Envoi...';

        fetch(this.action, { method: 'POST', body: new FormData(this),
            headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' }
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                bootstrap.Modal.getInstance(document.getElementById('requestReservationModal'))?.hide();
                showToast('Demande envoyée avec succès !', 'success');
                setTimeout(() => location.reload(), 800);
            } else showToast(d.error || 'Erreur lors de la réservation.', 'danger');
        })
        .catch(error => showToast('Erreur réseau lors de la réservation.', 'danger'))
        .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
    });

    // 3. CONFIRMATION MODAL (Actions Propriétaire) - Non modifié
    const confirmModal = document.getElementById('confirmModal');
    if (confirmModal) {
        // ... (logique modale) ...
        // Chargement des données
        confirmModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget;
            const url = btn.dataset.url;
            const title = btn.dataset.title;
            const body = btn.dataset.body;

            confirmModal.querySelector('#confirmModalTitle').textContent = title;
            confirmModal.querySelector('#confirmModalBody').innerHTML = body;
            confirmModal.querySelector('#confirmForm').action = url;
            
            // Mise à jour du texte du bouton de confirmation
            confirmModal.querySelector('#confirmSubmitBtn').textContent = title;
        });
        
        // Soumission AJAX du formulaire de confirmation
        document.getElementById('confirmForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('#confirmSubmitBtn');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Traitement...';

            const currentModal = bootstrap.Modal.getInstance(confirmModal);

            fetch(this.action, { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' } 
            })
            .then(r => r.json())
            .then(d => {
                currentModal?.hide();
                if (d.success) {
                    showToast(d.message || 'Action effectuée !', 'success');
                    setTimeout(() => location.reload(), 800); // Rechargement pour l'état
                } else showToast(d.error || 'L\'action a échoué.', 'danger');
            })
            .catch(error => {
                 currentModal?.hide();
                 showToast('Erreur réseau/serveur lors de l\'action.', 'danger');
            })
            .finally(() => { btn.disabled = false; btn.innerHTML = orig; });
        });
    }

// 4. MESSAGES EN TEMPS RÉEL (Polling) - CORRECTION DOUBLE ACCOLADE
function loadLatest() {
    // ... (Détermination de lastId et isScrolledToBottom inchangée) ...
    const last = messageContainer.querySelector('.d-flex[data-message-id]:last-child')?.dataset?.messageId || 0;
    const isScrolledToBottom = (messageContainer.scrollTop + messageContainer.clientHeight) >= messageContainer.scrollHeight - 50;
    
    fetch(`<?php echo e(route('messages.donation_latest', $item->id)); ?>?last_id=${last}`)
        .then(r => r.json())
        .then(d => {
            // 🥇 PARTIE 1 : Mettre à jour le statut de lecture des messages déjà affichés
            if (Array.isArray(d.read_ids) && d.read_ids.length > 0) {
    d.read_ids.forEach(messageId => {
        const messageDiv = messageContainer.querySelector(`[data-message-id="${messageId}"]`);
        if (messageDiv) {
            // On cherche l'élément qui contient l'icône de statut
            const statusContainer = messageDiv.querySelector('.gap-1');
            // On cherche si c'est une coche simple (bi-check2)
            const singleCheck = messageDiv.querySelector('.bi-check2');
            
            if (singleCheck) {
                singleCheck.remove();
                const readIconHtml = '<i class="bi bi-check2-all text-info small"></i>';
                statusContainer.insertAdjacentHTML('beforeend', readIconHtml);
            }
        }
    });
            }
            
            // PARTIE 2 : Ajouter les nouveaux messages (reçus)
            if (Array.isArray(d.messages) && d.messages.length > 0) {
                d.messages.forEach(m => appendMessage(m, m.sender_id === currentUserId));
                
                // Si de nouveaux messages sont arrivés ET que l'utilisateur était en bas, on scroll.
                if (isScrolledToBottom) {
                    scrollToBottom();
                } 
            }
        })
        .catch(error => console.error('Erreur lors du chargement des derniers messages:', error));
}
    // DÉFILEMENT INITIAL GARANTI
    scrollToBottom(); 
    // Tentative après le chargement complet de la fenêtre (y compris images)
    window.addEventListener('load', scrollToBottom);
    
    // Polling des messages (Rafraîchissement automatique)
    setInterval(loadLatest, 3000);
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app5', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/show_donation.blade.php ENDPATH**/ ?>