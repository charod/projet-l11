

<?php $__env->startSection('content'); ?>
<div class="py-4">
<div class="chat-shell">

  
  <div class="chat-header">
    

    <?php
      $itemPhotoUrl = $item->photos->first()->url ?? asset('images/default.png');
      if ($itemType === 'echange') {
          $itemRoute = route('echanges.show', $item->id);
          $itemIcon  = 'bi-arrow-left-right';
          $itemColor = 'warning';
          $itemLabel = 'Échange';
      } elseif ($itemType === 'donation') {
          $itemRoute = route('donations.show', $item->id);
          $itemIcon  = 'bi-gift-fill';
          $itemColor = 'danger';
          $itemLabel = 'Don';
      } else {
          $itemRoute = '#'; $itemIcon = ''; $itemColor = 'secondary'; $itemLabel = '';
      }
    ?>

    <a href="<?php echo e($itemRoute); ?>" class="chat-header-item">
      <div class="chat-header-avatar">
        <img src="<?php echo e($itemPhotoUrl); ?>" alt="">
        <span class="status-dot <?php echo e($interlocutor->is_online ? 'online' : 'offline'); ?>"></span>
      </div>
      <div class="chat-header-info">
        <span class="chat-header-name"><?php echo e($item->name); ?></span>
        <span class="chat-header-sub">
          <i class="bi <?php echo e($itemIcon); ?> text-<?php echo e($itemColor); ?>" style="font-size:10px"></i>
          <?php echo e($itemLabel); ?> · 
          <?php if($interlocutor->is_online): ?>
            <span class="text-success">En ligne</span>
          <?php else: ?>
            <?php echo e($interlocutor->last_seen?->diffForHumans(null, true) ?? 'Hors-ligne'); ?>

          <?php endif; ?>
        </span>
      </div>
    </a>

    <div class="chat-header-actions">
      <a href="<?php echo e($itemRoute); ?>" class="chat-icon-btn" title="Voir l'annonce">
        <i class="bi bi-box-arrow-up-right"></i>
      </a>
    </div>
  </div>

  
  <div class="chat-messages" id="chatBox">
    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="msg-wrapper" 
           data-id="<?php echo e($msg->id); ?>"
           data-created-at="<?php echo e($msg->created_at->toIso8601String()); ?>">

        <?php if($msg instanceof \App\Models\Message): ?>
          <?php $isMine = $msg->sender_id === auth()->id(); ?>
          <div class="msg-row <?php echo e($isMine ? 'mine' : 'theirs'); ?>">
            <div class="msg-bubble <?php echo e($isMine ? 'bubble-sent' : 'bubble-recv'); ?>">
              <?php if($msg->content): ?>
                <div class="msg-text"><?php echo nl2br(e($msg->content)); ?></div>
              <?php endif; ?>
              <?php if($msg->attachment_path): ?>
                <?php $ext = strtolower(pathinfo($msg->attachment_path, PATHINFO_EXTENSION)); ?>
                <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
<img src="<?php echo e(Storage::url($msg->attachment_path)); ?>"
     class="msg-img zoomable-chat-image"
     alt="pièce jointe"
     data-image="<?php echo e(Storage::url($msg->attachment_path)); ?>"
     style="cursor: zoom-in;">
                <?php else: ?>
                  <a href="<?php echo e(Storage::url($msg->attachment_path)); ?>" target="_blank" class="msg-file">
                    <i class="bi bi-file-earmark"></i> <?php echo e(basename($msg->attachment_path)); ?>

                  </a>
                <?php endif; ?>
              <?php endif; ?>
              <div class="msg-meta">
                <span><?php echo e($msg->created_at->format('H:i')); ?></span>
                <?php if($isMine): ?>
                  <?php if($msg->read): ?>
                    <i class="bi bi-check2-all read"></i>
                  <?php else: ?>
                    <i class="bi bi-check2"></i>
                  <?php endif; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>

        <?php elseif($msg instanceof \App\Models\OffreEchange && $itemType === 'echange'): ?>
          <?php
            $isMine = $msg->proposeur_id === auth()->id();
            $userHasConfirmed = \App\Models\ReservationConfirmation::where('offre_echange_id', $msg->id)
                                  ->where('user_id', Auth::id())->exists();
          ?>
          <div class="msg-row <?php echo e($isMine ? 'mine' : 'theirs'); ?>">
            <div class="offer-card <?php echo e($isMine ? 'offer-sent' : 'offer-recv'); ?>">
              <div class="offer-header">
                <i class="bi bi-arrow-left-right"></i>
                <?php echo e($isMine ? 'Proposition envoyée' : 'Proposition reçue'); ?>

              </div>
              <div class="offer-body">
                <?php echo $__env->make('messages.partials.offre_details', ['offre' => $msg, 'for_sender' => $isMine], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if($msg->message): ?>
                  <p class="offer-msg"><?php echo e($msg->message); ?></p>
                <?php endif; ?>
                <div class="offer-actions">
                  <?php if($msg->status->value === \App\Enums\OffreEchangeStatus::ACCEPTED->value): ?>
                    <span class="status-badge accepted"><i class="bi bi-check-circle"></i> Acceptée</span>
                    <?php if(!$userHasConfirmed): ?>
                      <form action="<?php echo e(route('echanges.confirm', $msg->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?> <button class="offer-btn confirm">Confirmer l'échange</button>
                      </form>
                    <?php else: ?>
                      <span class="status-badge confirmed"><i class="bi bi-check2-all"></i> Vous avez confirmé</span>
                    <?php endif; ?>
                  <?php elseif($msg->status->value === \App\Enums\OffreEchangeStatus::REJECTED->value): ?>
                    <span class="status-badge rejected"><i class="bi bi-x-circle"></i> Refusée</span>
                  <?php elseif($msg->status->value === \App\Enums\OffreEchangeStatus::PENDING->value): ?>
                    <?php if($isMine): ?>
                      <span class="status-badge pending"><i class="bi bi-hourglass-split"></i> En attente</span>
                    <?php else: ?>
                      <form action="<?php echo e(route('offres-echange.accept', $msg->id)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?> <button class="offer-btn accept">Accepter</button>
                      </form>
                      <form action="<?php echo e(route('offres-echange.reject', $msg->id)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?> <button class="offer-btn reject">Refuser</button>
                      </form>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </div>
              <div class="msg-meta" style="padding: 4px 12px 8px;">
                <span><?php echo e($msg->created_at->format('H:i')); ?></span>
              </div>
            </div>
          </div>
        <?php endif; ?>

      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div id="typingIndicator" class="typing-indicator d-none">
      <span></span><span></span><span></span>
    </div>
  </div>
<div class="modal fade" id="chatImageZoomModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content shadow-none">
      <div class="modal-body position-relative text-center">

        <button type="button"
                class="btn-close-modern"
                data-bs-dismiss="modal"
                aria-label="Fermer">
          <i class="bi bi-x-lg"></i>
        </button>

        <img id="chatZoomedImage"
             src=""
             alt="Aperçu">
      </div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('chatImageZoomModal');
    const zoomedImage = document.getElementById('chatZoomedImage');
    const zoomModal = modalElement ? new bootstrap.Modal(modalElement) : null;

    document.addEventListener('click', function (e) {
        const image = e.target.closest('.zoomable-chat-image');
        if (!image || !zoomModal || !zoomedImage) return;

        e.preventDefault();
        zoomedImage.src = image.dataset.image;
        zoomModal.show();
    });

    if (modalElement) {
        modalElement.addEventListener('hidden.bs.modal', function () {
            zoomedImage.src = '';
        });
    }
});
</script>
  
<?php if(auth()->guard()->check()): ?>
<?php
    $isTransactionFinished = in_array($echange->status->value, [
        \App\Enums\EchangeStatus::SOLD->value,
        \App\Enums\EchangeStatus::EXCHANGED->value,
        \App\Enums\EchangeStatus::COMPLETED->value,
    ], true);

    $isOccupied = $isEchangeReservedOrExchanged
        || $echange->status->value === \App\Enums\EchangeStatus::COMPLETED->value;

    $reservationStatuses = [
        \App\Enums\ReservationStatus::ACTIVE->value,
        \App\Enums\ReservationStatus::PENDING_CONFIRMATION_OWNER->value,
        \App\Enums\ReservationStatus::PENDING_CONFIRMATION_REQUESTER->value,
    ];
?>

<div class="action-bar">

    <?php if(Auth::id() === $echange->user_id): ?>

        
        <?php if($isOccupied): ?>
           

            <?php if($isTransactionFinished && $showLeaveAvisButton && $userToRate): ?>
                <a href="<?php echo e(route('avis.create', ['echange_id' => $echange->id, 'user_id' => $userToRate->id])); ?>"
                   class="action-pill primary">
                    <i class="bi bi-star"></i> Noter <?php echo e($userToRate->name); ?>

                </a>
            <?php elseif($isTransactionFinished && $avisAlreadyLeft): ?>
                <span class="action-pill muted">
                    <i class="bi bi-check2"></i> Avis déjà laissé
                </span>
            <?php endif; ?>

            <?php
                $activeReservation = $echange->reservations()
                    ->whereIn('status', $reservationStatuses)
                    ->first();

                $ownerConfirmed = $activeReservation?->owner_confirmed_at !== null;
                $requesterConfirmed = $activeReservation?->requester_confirmed_at !== null;
            ?>

            <?php if($echange->status->value !== \App\Enums\EchangeStatus::COMPLETED->value): ?>
                <?php if($activeReservation && !$ownerConfirmed): ?>
                    <span class="action-pill warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        En attente de votre confirmation d'échange final
                    </span>

                    <form action="<?php echo e(route('reservation.confirm_transaction', $activeReservation->id)); ?>"
                          method="POST"
                          class="d-inline position-relative"
                          style="z-index:30;">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                                class="action-pill success"
                                style="border:0; cursor:pointer;">
                            <i class="bi bi-check2"></i> Confirmer
                        </button>
                    </form>

                    <form action="<?php echo e(route('reservation.cancel_transaction', $activeReservation->id)); ?>"
                          method="POST"
                          class="d-inline position-relative"
                          style="z-index:30;">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                                class="action-pill danger"
                                style="border:0; cursor:pointer;"
                                onclick="return confirm('Annuler ?')">
                            <i class="bi bi-x"></i> Annuler
                        </button>
                    </form>

                <?php elseif($activeReservation && $ownerConfirmed && !$requesterConfirmed): ?>
                    <span class="action-pill success">
                        <i class="bi bi-check-circle"></i>
                        Confirmé · En attente du demandeur
                    </span>
                <?php endif; ?>
            <?php endif; ?>

        <?php elseif($offresRecuesEnAttente->isNotEmpty() || $reservationRequestsRecuesEnAttente->isNotEmpty()): ?>
            <button type="button"
                    class="action-pill warning"
                    data-bs-toggle="modal"
                    data-bs-target="#reviewOffersAndReservationsModal">
                <i class="bi bi-bell"></i>
                <?php echo e($offresRecuesEnAttente->count() + $reservationRequestsRecuesEnAttente->count()); ?> proposition(s) à examiner
            </button>
        <?php else: ?>
            <span class="action-pill muted">
                <i class="bi bi-person-check"></i> Votre article
            </span>
        <?php endif; ?>

    <?php else: ?>

        
        <?php if($isOccupied): ?>
            <span class="action-pill info">
                <i class="bi bi-info-circle"></i> <?php echo e($echange->status->label()); ?>

            </span>

            <?php if($isTransactionFinished && $showLeaveAvisButton && $userToRate): ?>
                <a href="<?php echo e(route('avis.create', ['echange_id' => $echange->id, 'user_id' => $userToRate->id])); ?>"
                   class="action-pill primary">
                    <i class="bi bi-star"></i> Noter <?php echo e($userToRate->name); ?>

                </a>
            <?php elseif($isTransactionFinished && $avisAlreadyLeft): ?>
                <span class="action-pill muted">
                    <i class="bi bi-check2"></i> Avis déjà laissé
                </span>
            <?php endif; ?>

            <?php
                $activeResReq = $echange->reservations()
                    ->where('user_id', Auth::id())
                    ->whereIn('status', $reservationStatuses)
                    ->first();

                $reqConfirmed = $activeResReq?->requester_confirmed_at !== null;
                $ownConfirmed = $activeResReq?->owner_confirmed_at !== null;
            ?>

            <?php if($echange->status->value !== \App\Enums\EchangeStatus::COMPLETED->value): ?>
                <?php if($activeResReq && !$reqConfirmed): ?>
                    <span class="action-pill warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        En attente de votre confirmation de réservation
                    </span>

                    <form action="<?php echo e(route('reservation.confirm_transaction', $activeResReq->id)); ?>"
                          method="POST"
                          class="d-inline position-relative"
                          style="z-index:30;">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                                class="action-pill success"
                                style="border:0; cursor:pointer;">
                            <i class="bi bi-check2"></i> Confirmer
                        </button>
                    </form>

                <?php elseif($activeResReq && $reqConfirmed && !$ownConfirmed): ?>
                    <span class="action-pill success">
                        <i class="bi bi-check-circle"></i>
                        Confirmé · En attente du propriétaire
                    </span>
                <?php endif; ?>
            <?php endif; ?>

        <?php else: ?>
            <?php if($userHasPendingOffer): ?>
                <span class="action-pill warning">
                    <i class="bi bi-hourglass-split"></i> Offre envoyée, en attente...
                </span>
            <?php else: ?>
                <button type="button"
                        class="action-pill primary"
                        data-bs-toggle="modal"
                        data-bs-target="#proposeExchangeModal">
                    <i class="bi bi-arrow-left-right"></i> Proposer un échange
                </button>

                <button type="button"
                        class="action-pill success"
                        data-bs-toggle="modal"
                        data-bs-target="#requestReservationModal">
                    <i class="bi bi-calendar-check"></i> Réserver
                </button>
            <?php endif; ?>
        <?php endif; ?>

    <?php endif; ?>

    <?php if($isTransactionFinished && $avisAlreadyLeft): ?>
        <div class="support-team-cta">
            <span class="action-pill muted">
                <i class="bi bi-heart-fill text-danger"></i> Vous êtes satisfait ?
            </span>
            <a href="<?php echo e(route('support.coffee')); ?>" class="action-pill primary">
                <i class="bi bi-cup-hot-fill"></i> Soutenir l'équipe
            </a>
            <span class="support-team-cta-text">
                Votre soutien nous aide à garder la plateforme active, humaine et utile pour tous.
            </span>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

  
  <div class="chat-input-zone">
    <div id="filePreview" class="file-preview d-none">
      <i class="bi bi-file-earmark"></i>
      <span id="fileName"></span>
      <button type="button" id="removeFile"><i class="bi bi-x"></i></button>
    </div>
    <form id="chatForm" action="<?php echo e(route('messages.exchange_store')); ?>" method="POST" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="recipient_id" value="<?php echo e($interlocutor->id); ?>">
      <input type="hidden" name="echange_id" value="<?php echo e($echange->id); ?>">
      <input type="hidden" name="item_type" value="echange">
      <div class="input-row">
        <label class="attach-btn" title="Joindre un fichier">
          <i class="bi bi-paperclip"></i>
          <input type="file" name="attachment_path" id="attachmentInput" class="d-none"
                 accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
        </label>
        <textarea name="content" id="messageContent" class="msg-input"
                  rows="1" placeholder="Votre message…"></textarea>
        <button type="submit" class="send-btn" id="sendBtn">
          <i class="bi bi-send-fill"></i>
        </button>
      </div>
    </form>
  </div>

</div>





<div class="modal fade" id="proposeExchangeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('offre_echanges.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-arrow-left-right me-2 text-info"></i>
                        Proposer un échange : <span class="text-info"><?php echo e($echange->name); ?></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    
                    <div class="mb-4">
                        <label class="form-label fw-600 mb-2">
                            Article que vous souhaitez obtenir (celui de <?php echo e($echange->user->name ?? 'cet utilisateur'); ?>) :
                        </label>
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <img src="<?php echo e($echange->getMainPhotoUrlAttribute()); ?>" 
                                 alt="<?php echo e($echange->name); ?>" 
                                 class="rounded-3 me-3" 
                                 style="width: 70px; height: 70px; object-fit: cover;">
                            <div>
                                <h6 class="mb-1 fw-700"><?php echo e($echange->name); ?></h6>
                                <p class="small text-muted mb-0"><?php echo e(Str::limit($echange->description, 50)); ?></p>
                            </div>
                        </div>
                        <input type="hidden" name="echange_cible_id" value="<?php echo e($echange->id); ?>">
                        <input type="hidden" name="receveur_id" value="<?php echo e($echange->user_id); ?>">
                    </div>

                    <hr class="my-4">

                    
                    <div class="mb-3">
                        <label for="propose_type" class="form-label fw-600">Votre proposition d'échange :</label>
                        <select class="form-select border-2 bg-light shadow-none" id="propose_type" name="propose_type" required>
                            <option value="">Sélectionnez une option</option>
                            <option value="my_listed_item">Un de mes articles listés</option>
                            <option value="new_item">Un article non listé / à décrire</option>
                        </select>
                    </div>

                    
                    <div id="my_listed_item_section" style="display: none;">
    <div class="mb-3">
        <label for="echange_propose_id" class="form-label fw-600">Choisissez un de vos articles :</label>
        <select class="form-select border-2 bg-light shadow-none" id="echange_propose_id" name="echange_propose_id">
            <option value="" data-image="">-- Sélectionnez un article --</option>
            <?php $__currentLoopData = Auth::user()->echanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $myEchange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
                <option value="<?php echo e($myEchange->id); ?>" data-image="<?php echo e($myEchange->getMainPhotoUrlAttribute()); ?>">
                    <?php echo e($myEchange->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        
        
        <div id="selected_item_preview" class="mt-3 p-2 border rounded-3 bg-white d-none animate__animated animate__fadeIn">
            <div class="d-flex align-items-center">
                <img src="" id="preview_img" class="rounded-2 me-3" style="width: 60px; height: 60px; object-fit: cover;">
                <div>
                    <span class="fw-bold d-block" id="preview_name"></span>
                    <span class="text-muted small">Article sélectionné pour l'échange</span>
                </div>
            </div>
        </div>

        <?php $__errorArgs = ['echange_propose_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>
                    
                    <div id="new_item_section" style="display: none;">
                        <div class="mb-3">
                            <label for="description_propose_hors_bdd" class="form-label fw-600">Décrivez l'article que vous proposez :</label>
                            <textarea class="form-control border-2 bg-light shadow-none" 
                                      id="description_propose_hors_bdd" 
                                      name="description_propose_hors_bdd" 
                                      rows="3"
                                      placeholder="Décrivez votre article en détail…"></textarea>
                            <?php $__errorArgs = ['description_propose_hors_bdd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label for="photos_propose_hors_bdd" class="form-label fw-600">Photos de votre article (max 3) :</label>
                            <div class="input-group">
                                <label class="input-group-text bg-white border-2 border-end-0">
                                    <i class="bi bi-image text-muted"></i>
                                </label>
                                <input type="file" 
                                       class="form-control border-2 border-start-0 bg-white shadow-none" 
                                       id="photos_propose_hors_bdd" 
                                       name="photos_propose_hors_bdd[]" 
                                       multiple 
                                       accept="image/*">
                            </div>
                            <?php $__errorArgs = ['photos_propose_hors_bdd.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    
                    <div class="mb-3">
                        <label for="message" class="form-label fw-600">Message d'accompagnement (facultatif) :</label>
                        <textarea class="form-control border-2 bg-light shadow-none" 
                                  id="message" 
                                  name="message" 
                                  rows="3"
                                  placeholder="Ajoutez un message personnalisé…"></textarea>
                    </div>

                    <div id="propose-error-message" class="alert alert-danger d-none mt-3 rounded-3 border-0"></div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;">
                        <i class="bi bi-send-fill me-2"></i>Envoyer la proposition
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="requestReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?php echo e(route('reservation.request', $echange->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="modal-header border-0 py-3 px-4" style="background:#1e1b4b;">
                    <h5 class="modal-title fw-700 text-white fs-6">
                        <i class="bi bi-bookmark-check-fill me-2 text-info"></i>
                        Demander une réservation
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    
                    <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-4">
                        <img src="<?php echo e($echange->getMainPhotoUrlAttribute()); ?>" 
                             alt="<?php echo e($echange->name); ?>" 
                             class="rounded-3 me-3" 
                             style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <h6 class="mb-1 fw-700"><?php echo e($echange->name); ?></h6>
                            <p class="small text-muted mb-0">Propriétaire : <?php echo e($echange->user->name ?? 'Inconnu'); ?></p>
                        </div>
                    </div>

                    <p class="text-muted mb-3">
                        Le propriétaire recevra votre demande et pourra l'accepter ou la refuser. Si elle est acceptée, une réservation sera confirmée.
                    </p>

                    <div class="mb-3">
                        <label for="reservation_message" class="form-label fw-600">Message au propriétaire (facultatif) :</label>
                        <textarea class="form-control border-2 bg-light shadow-none" 
                                  id="reservation_message" 
                                  name="message" 
                                  rows="3" 
                                  placeholder="Ex: Je suis très intéressé par cet article, je peux venir le récupérer demain."></textarea>
                    </div>

                    <div id="reservation-error-message" class="alert alert-danger d-none mt-3 rounded-3 border-0"></div>
                </div>

                <div class="modal-footer border-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn-cta-outline" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn-cta-primary" style="width:auto;padding:10px 24px;">
                        <i class="bi bi-send-fill me-2"></i>Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="reviewOffersAndReservationsModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Propositions reçues pour "<?php echo e($echange->name); ?>"</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if($offresRecuesEnAttente->isNotEmpty()): ?>
          <h6 class="mb-3"><i class="bi bi-arrow-left-right me-1"></i>Offres d'échange (<?php echo e($offresRecuesEnAttente->count()); ?>)</h6>
          <?php $__currentLoopData = $offresRecuesEnAttente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card mb-3 border-warning">
              <div class="card-body d-flex align-items-center gap-3">
                <?php
                  $op = $offre->echangePropose;
                  $opUrl  = $op ? $op->getMainPhotoUrlAttribute() : asset('images/default.png');
                  $opName = $op ? $op->name : 'Article décrit';
                  $opDesc = $op ? $op->description : ($offre->description_propose_hors_bdd ?? '');
                  if (!$op && !empty($offre->photos_propose_hors_bdd))
                    $opUrl = Storage::url($offre->photos_propose_hors_bdd[0]);
                ?>
                <img src="<?php echo e($opUrl); ?>" class="rounded" style="width:72px;height:72px;object-fit:cover">
                <div class="flex-grow-1">
                  <div class="fw-medium"><?php echo e($offre->proposeur->name); ?> propose : <?php echo e($opName); ?></div>
                  <div class="small text-muted"><?php echo e(Str::limit($opDesc, 80)); ?></div>
                  <?php if($offre->message): ?><p class="small fst-italic mt-1 mb-0">"<?php echo e(Str::limit($offre->message, 100)); ?>"</p><?php endif; ?>
                  <small class="text-muted"><?php echo e($offre->created_at->format('d/m/Y H:i')); ?></small>
                </div>
                <div class="d-flex flex-column gap-2">
                  <form action="<?php echo e(route('offres-echange.accept', $offre->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?> <button class="btn btn-success btn-sm">Accepter</button>
                  </form>
                  <form action="<?php echo e(route('offres-echange.reject', $offre->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?> <button class="btn btn-outline-danger btn-sm">Refuser</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          <?php if($reservationRequestsRecuesEnAttente->isNotEmpty()): ?><hr><?php endif; ?>
        <?php endif; ?>

        <?php if($reservationRequestsRecuesEnAttente->isNotEmpty()): ?>
          <h6 class="mb-3"><i class="bi bi-calendar-check me-1"></i>Demandes de réservation (<?php echo e($reservationRequestsRecuesEnAttente->count()); ?>)</h6>
          <?php $__currentLoopData = $reservationRequestsRecuesEnAttente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card mb-3 border-success">
              <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width:48px;height:48px;flex-shrink:0">
                  <?php echo e(strtoupper(substr($res->requester->name, 0, 1))); ?>

                </div>
                <div class="flex-grow-1">
                  <div class="fw-medium"><?php echo e($res->requester->name); ?></div>
                  <?php if($res->message): ?><p class="small fst-italic mt-1 mb-0">"<?php echo e(Str::limit($res->message,100)); ?>"</p><?php endif; ?>
                  <small class="text-muted"><?php echo e($res->created_at->format('d/m/Y H:i')); ?></small>
                </div>
                <div class="d-flex flex-column gap-2">
                  <form action="<?php echo e(route('reservation.accept', $res->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?> <button class="btn btn-success btn-sm">Accepter</button>
                  </form>
                  <form action="<?php echo e(route('reservation.reject', $res->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?> <button class="btn btn-outline-danger btn-sm">Refuser</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php if($offresRecuesEnAttente->isEmpty() && $reservationRequestsRecuesEnAttente->isEmpty()): ?>
          <p class="text-center text-muted py-4">Aucune proposition en attente.</p>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* ══════════════════════════════════════════
   SHELL — structure fixe plein écran
══════════════════════════════════════════ */
.chat-shell {
  display: flex;
  flex-direction: column;
  height: 100dvh;          /* dynamic viewport height, parfait mobile */
  max-width: 780px;
  margin: 0 auto;
  background: var(--color-background-primary, #fff);
  overflow: hidden;        /* ← empêche tout débordement hors du shell */
}
/* Bouton fermer personnalisé */
.btn-close-custom {
    border: none;
    background: #f1f5f9;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-size: 0.8rem;
    transition: all 0.2s;
}
.btn-close-custom:hover { background: #e2e8f0; }
/* Barre de drag */
.drag-handle-container {
    padding: 12px 0;
    display: flex;
    justify-content: center;
}
.drag-handle {
    width: 45px;
    height: 5px;
    background: #e2e8f0;
    border-radius: 10px;
}

/* ══════════════════════════════════════════
   HEADER
══════════════════════════════════════════ */
.chat-header {
  flex-shrink: 0;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-bottom: 0.5px solid rgba(0,0,0,0.08);
  background: var(--color-background-primary, #fff);
  z-index: 10;
}
.chat-back {
  width: 34px; height: 34px;
  border-radius: 10px;
  background: rgba(0,0,0,0.04);
  display: flex; align-items: center; justify-content: center;
  color: inherit; text-decoration: none; font-size: 16px;
  flex-shrink: 0;
}
.zoomable-chat-image {
    max-width: 220px;
    max-height: 260px;
    object-fit: cover;
    border-radius: 16px;
    cursor: zoom-in;
    display: block;
    transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
}

.zoomable-chat-image:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
    opacity: 0.96;
}

#chatImageZoomModal .modal-dialog {
    max-width: 95vw;
}

#chatImageZoomModal .modal-content {
    background: rgba(15, 15, 20, 0.55);
    backdrop-filter: blur(10px);
    border: 0;
    border-radius: 24px;
}

#chatImageZoomModal .modal-body {
    padding: 1rem;
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

#chatZoomedImage {
    max-width: 100%;
    max-height: 88vh;
    object-fit: contain;
    border-radius: 22px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
    animation: zoomFadeIn 0.2s ease;
}

#chatImageZoomModal .btn-close-modern {
    position: absolute;
    top: 16px;
    right: 16px;
    z-index: 20;
    width: 46px;
    height: 46px;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
    transition: transform 0.2s ease, background 0.2s ease;
}

#chatImageZoomModal .btn-close-modern:hover {
    transform: scale(1.06);
    background: #fff;
}

@keyframes zoomFadeIn {
    from {
        opacity: 0;
        transform: scale(0.96);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.chat-header-item {
  flex: 1; display: flex; align-items: center;
  gap: 10px; text-decoration: none; color: inherit; min-width: 0;
}
.chat-header-avatar {
  position: relative; flex-shrink: 0;
}
.chat-header-avatar img {
  width: 40px; height: 40px;
  border-radius: 50%; object-fit: cover;
  border: 0.5px solid rgba(0,0,0,0.1);
}
.status-dot {
  position: absolute; bottom: 1px; right: 1px;
  width: 10px; height: 10px; border-radius: 50%;
  border: 2px solid var(--color-background-primary, #fff);
}
.status-dot.online  { background: #1d9e75; }
.status-dot.offline { background: #aaa; }
.chat-header-info {
  min-width: 0; display: flex; flex-direction: column; gap: 1px;
}
.chat-header-name {
  font-size: 14px; font-weight: 500;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  color: var(--color-text-primary, #111);
}
.chat-header-sub {
  font-size: 11px; color: var(--color-text-secondary, #888);
}
.chat-header-actions { display: flex; gap: 6px; flex-shrink: 0; }
.chat-icon-btn {
  width: 34px; height: 34px; border-radius: 50%;
  background: rgba(0,0,0,0.04);
  display: flex; align-items: center; justify-content: center;
  color: inherit; text-decoration: none; font-size: 14px;
}

/* ══════════════════════════════════════════
   MESSAGES ZONE — flex-grow + scroll interne
══════════════════════════════════════════ */
.chat-messages {
  flex: 1 1 0;             /* ← prend tout l'espace dispo entre header et action bar */
  overflow-y: auto;
  padding: 16px 14px;
  display: flex;
  flex-direction: column;
  gap: 2px;
  background: #f0f2f5;
  scroll-behavior: smooth;
}
    .site-footer a:hover {
        color: #007782 !important; /* Couleur type Vinted */
        text-decoration: underline !important;
    }
.chat-messages::-webkit-scrollbar { width: 4px; }
.chat-messages::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); border-radius: 2px; }

/* ── Rows ── */
.msg-wrapper { width: 100%; }
.msg-row {
  display: flex;
  margin-bottom: 6px;
}
.msg-row.mine   { justify-content: flex-end; }
.msg-row.theirs { justify-content: flex-start; }
/* --- Boutons CTA Modernes --- */

/* Bouton Envoyer (Principal) */
.btn-cta-primary {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 12px rgba(30, 27, 75, 0.2);
    cursor: pointer;
}

.btn-cta-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(30, 27, 75, 0.3);
    background: linear-gradient(135deg, #312e81 0%, #4338ca 100%);
    color: #ffffff;
}

.btn-cta-primary:active {
    transform: translateY(0);
}

/* Bouton Annuler (Contour) */
.btn-cta-outline {
    background: transparent;
    color: #64748b; /* Couleur ardoise douce */
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    cursor: pointer;
}

.btn-cta-outline:hover {
    background-color: #f1f5f9;
    border-color: #cbd5e1;
    color: #1e293b;
}

/* Optionnel : Style du message d'erreur pour rester dans le thème */
#reservation-error-message {
    font-size: 0.85rem;
    font-weight: 500;
    background-color: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fee2e2 !important;
}

/* Style spécifique pour les icônes dans les boutons */
.btn-cta-primary i {
    transition: transform 0.3s ease;
}

.btn-cta-primary:hover i {
    transform: translateX(3px) rotate(-10deg);
}
/* ── Bubbles ── */
.msg-bubble {
  max-width: 72%;
  padding: 8px 12px;
  border-radius: 18px;
  position: relative;
  word-break: break-word;
  animation: fadeUp 0.2s ease;
}
.bubble-sent {
  background: #4f46e5;
  color: #fff;
  border-bottom-right-radius: 4px;
}
.bubble-recv {
  background: #fff;
  color: #111;
  border-bottom-left-radius: 4px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.08);
}
.msg-text { font-size: 14px; line-height: 1.5; }
.msg-img {
  max-width: 220px; border-radius: 10px;
  display: block; margin-top: 6px;
}
.msg-file {
  display: inline-flex; align-items: center; gap: 4px;
  margin-top: 4px; font-size: 12px;
  background: rgba(255,255,255,0.2);
  padding: 4px 8px; border-radius: 8px;
  text-decoration: none; color: inherit;
}
.bubble-recv .msg-file { background: rgba(0,0,0,0.05); }
.msg-meta {
  display: flex; align-items: center; justify-content: flex-end;
  gap: 3px; margin-top: 3px;
  font-size: 10px; opacity: 0.65;
}
.msg-meta .bi-check2-all.read { color: #7dd3fc; opacity: 1; }

/* ── Offer cards ── */
.offer-card {
  max-width: 80%;
  border-radius: 16px;
  overflow: hidden;
  animation: fadeUp 0.2s ease;
}
.offer-sent { background: #4f46e5; }
.offer-recv { background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
.offer-header {
  padding: 8px 14px;
  font-size: 12px; font-weight: 500;
  display: flex; align-items: center; gap: 6px;
}
.offer-sent .offer-header { color: rgba(255,255,255,0.8); }
.offer-recv .offer-header { color: #888; border-bottom: 0.5px solid rgba(0,0,0,0.06); }
.offer-body {
  background: #fff;
  padding: 10px 14px;
  border-radius: 0 0 16px 16px;
}
.offer-msg { font-size: 13px; color: #555; margin-bottom: 8px; }
.offer-actions { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
.offer-btn {
  padding: 5px 14px; border-radius: 20px;
  font-size: 12px; font-weight: 500; border: none; cursor: pointer;
  transition: opacity 0.15s;
}
.offer-btn:hover { opacity: 0.85; }
.offer-btn.accept  { background: #1d9e75; color: #fff; }
.offer-btn.reject  { background: #e24b4a; color: #fff; }
.offer-btn.confirm { background: #4f46e5; color: #fff; }
.status-badge {
  display: inline-flex; align-items: center; gap: 4px;
  padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 500;
}
.status-badge.accepted  { background: #d1fae5; color: #065f46; }
.status-badge.rejected  { background: #fee2e2; color: #991b1b; }
.status-badge.pending   { background: #fef3c7; color: #92400e; }
.status-badge.confirmed { background: #dbeafe; color: #1e40af; }

/* ══════════════════════════════════════════
   ACTION BAR — maintenant en bas avant l'input
══════════════════════════════════════════ */
.action-bar {
  flex-shrink: 0;
  display: flex; flex-wrap: wrap; align-items: center; gap: 8px;
  padding: 10px 14px;
  background: var(--color-background-secondary, #f8f8f6);
  border-top: 0.5px solid rgba(0,0,0,0.06);
  border-bottom: none;
}
.action-pill {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 5px 12px; border-radius: 20px;
  font-size: 12px; font-weight: 500;
  border: none; cursor: pointer; text-decoration: none;
  transition: opacity 0.15s;
  white-space: nowrap;
}
.action-pill:hover { opacity: 0.85; }
.action-pill.primary  { background: #4f46e5; color: #fff; }
.action-pill.success  { background: #1d9e75; color: #fff; }
.action-pill.warning  { background: #f59e0b; color: #fff; }
.action-pill.danger   { background: #e24b4a; color: #fff; }
.action-pill.info     { background: #0ea5e9; color: #fff; }
.action-pill.muted    { background: rgba(0,0,0,0.06); color: var(--color-text-secondary,#666); }
.action-pill.confirmed{ background: #d1fae5; color: #065f46; }
.support-team-cta {
  display: inline-flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
}
.support-team-cta-text {
  font-size: 12px;
  color: var(--color-text-secondary, #666);
}

/* ══════════════════════════════════════════
   INPUT ZONE — toujours en bas, ne déborde JAMAIS
══════════════════════════════════════════ */
.chat-input-zone {
  flex-shrink: 0;             /* ← ne rétrécit pas */
  padding: 10px 14px 12px;
  background: var(--color-background-primary, #fff);
  border-top: 0.5px solid rgba(0,0,0,0.08);
}
.file-preview {
  display: flex; align-items: center; gap: 6px;
  padding: 6px 10px; margin-bottom: 8px;
  background: rgba(79,70,229,0.06);
  border-radius: 10px; font-size: 12px;
}
.file-preview button {
  border: none; background: none;
  color: #e24b4a; cursor: pointer; padding: 0; line-height: 1;
}
.input-row {
  display: flex; align-items: flex-end; gap: 8px;
}
.attach-btn {
  flex-shrink: 0; cursor: pointer;
  width: 38px; height: 38px; border-radius: 50%;
  background: rgba(0,0,0,0.04);
  display: flex; align-items: center; justify-content: center;
  font-size: 16px; color: #666;
  transition: background 0.15s;
}
.attach-btn:hover { background: rgba(0,0,0,0.09); }
.msg-input {
  flex: 1;
  min-height: 38px; max-height: 120px;
  padding: 8px 14px;
  border: 0.5px solid rgba(0,0,0,0.12);
  border-radius: 20px;
  resize: none; overflow-y: auto;
  font-size: 14px; line-height: 1.5;
  background: var(--color-background-secondary, #f8f8f6);
  color: var(--color-text-primary, #111);
  outline: none;
  transition: border-color 0.15s;
}
.msg-input:focus { border-color: #4f46e5; }
.send-btn {
  flex-shrink: 0;
  width: 38px; height: 38px; border-radius: 50%;
  background: #4f46e5; color: #fff; border: none;
  display: flex; align-items: center; justify-content: center;
  font-size: 15px; cursor: pointer;
  transition: background 0.15s, transform 0.1s;
}
.send-btn:hover  { background: #3730a3; }
.send-btn:active { transform: scale(0.92); }
.send-btn:disabled { background: #a5b4fc; cursor: not-allowed; }

/* ══════════════════════════════════════════
   TYPING INDICATOR
══════════════════════════════════════════ */
.typing-indicator {
  display: flex; align-items: center; gap: 4px;
  padding: 8px 14px;
  background: #fff; border-radius: 18px;
  width: fit-content;
  box-shadow: 0 1px 2px rgba(0,0,0,0.08);
}
.typing-indicator span {
  width: 7px; height: 7px; border-radius: 50%;
  background: #aaa;
  animation: typing 1.2s infinite;
}
.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
@keyframes typing { 0%,60%,100% { transform: translateY(0); } 30% { transform: translateY(-5px); } }

@keyframes fadeUp {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* Mobile */
@media (max-width: 576px) {
  .msg-bubble, .offer-card { max-width: 85%; }
  .chat-header-name { font-size: 13px; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ── Refs ──
  const chatBox     = document.getElementById('chatBox');
  const chatForm    = document.getElementById('chatForm');
  const msgInput    = document.getElementById('messageContent');
  const attachInput = document.getElementById('attachmentInput');
  const filePreview = document.getElementById('filePreview');
  const fileNameEl  = document.getElementById('fileName');
  const removeFile  = document.getElementById('removeFile');
  const sendBtn     = document.getElementById('sendBtn');
  const typingEl    = document.getElementById('typingIndicator');

  // ── State injecté par Blade ──
  const currentUserId  = <?php echo e(auth()->id() ?? 'null'); ?>;
  const conversationId = <?php echo e($conversation->id ?? 'null'); ?>;
  const echangeId      = <?php echo e($echange->id ?? 'null'); ?>;
  const recipientId    = <?php echo e($interlocutor->id ?? 'null'); ?>;

  // ✅ Curseur basé sur timestamp (plus d'ambiguïté inter-tables)
  let lastTimestamp = (() => {
    const wrappers = document.querySelectorAll('.msg-wrapper[data-created-at]');
    if (!wrappers.length) return '1970-01-01T00:00:00Z';
    return wrappers[wrappers.length - 1].dataset.createdAt;
  })();

  // ── Scroll ──
  function scrollToBottom(smooth = true) {
    chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: smooth ? 'smooth' : 'instant' });
  }
  scrollToBottom(false);

  // ── Auto-resize textarea ──
  msgInput.addEventListener('input', function () {
    this.style.height = 'auto';
    this.style.height = Math.min(this.scrollHeight, 120) + 'px';
  });

  // ── Entrée pour envoyer (Shift+Enter = saut de ligne) ──
  msgInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      chatForm.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
    }
  });

  // ── Helpers ──
  function escapeHtml(t) {
    if (!t) return '';
    const d = document.createElement('div');
    d.textContent = t;
    return d.innerHTML;
  }
  function formatHM(iso) {
    try {
      const d = new Date(iso);
      return d.getHours().toString().padStart(2,'0') + ':' + d.getMinutes().toString().padStart(2,'0');
    } catch { return ''; }
  }
  function alreadyRendered(id) {
    return !!document.querySelector(`.msg-wrapper[data-id="${id}"]`);
  }

  // ── Insérer une bulle de message ──
  function appendMessage(msg) {
    if (alreadyRendered(msg.id)) return;
    const isMine = msg.sender_id === currentUserId;
    const time   = msg.created_at_formatted || "À l'instant";
    const check  = msg.read
      ? '<i class="bi bi-check2-all read"></i>'
      : '<i class="bi bi-check2"></i>';

    let attachHtml = '';
    if (msg.attachment_url) {
      const ext = msg.attachment_url.split('.').pop().toLowerCase();
      if (['jpg','jpeg','png','gif','webp'].includes(ext)) {
        attachHtml = `<img src="${msg.attachment_url}" class="msg-img" alt="">`;
      } else {
        attachHtml = `<a href="${msg.attachment_url}" target="_blank" class="msg-file"><i class="bi bi-file-earmark"></i> Fichier joint</a>`;
      }
    }

    chatBox.insertAdjacentHTML('beforeend', `
      <div class="msg-wrapper" data-id="${msg.id}" data-created-at="${msg.created_at || ''}">
        <div class="msg-row ${isMine ? 'mine' : 'theirs'}">
          <div class="msg-bubble ${isMine ? 'bubble-sent' : 'bubble-recv'}">
            ${msg.content ? `<div class="msg-text">${escapeHtml(msg.content)}</div>` : ''}
            ${attachHtml}
            <div class="msg-meta">
              <span>${time}</span>
              ${isMine ? check : ''}
            </div>
          </div>
        </div>
      </div>
    `);

    if (msg.created_at && msg.created_at > lastTimestamp) lastTimestamp = msg.created_at;
    scrollToBottom();
  }

  // ── Insérer une carte d'offre ──
  function appendOffer(offer) {
    if (alreadyRendered('offre_' + offer.id)) return;
    const isMine  = offer.sender_id === currentUserId;
    const time    = offer.created_at_formatted || formatHM(offer.created_at);
    let statusHtml = '';
    if (offer.status === 'accepted') statusHtml = '<span class="status-badge accepted"><i class="bi bi-check-circle"></i> Acceptée</span>';
    else if (offer.status === 'rejected') statusHtml = '<span class="status-badge rejected"><i class="bi bi-x-circle"></i> Refusée</span>';
    else if (isMine) statusHtml = '<span class="status-badge pending"><i class="bi bi-hourglass-split"></i> En attente</span>';
    else statusHtml = `
      <button class="offer-btn accept" onclick="acceptOffer(${offer.id})">Accepter</button>
      <button class="offer-btn reject" onclick="declineOffer(${offer.id})">Refuser</button>`;

    chatBox.insertAdjacentHTML('beforeend', `
      <div class="msg-wrapper" data-id="offre_${offer.id}" data-created-at="${offer.created_at || ''}">
        <div class="msg-row ${isMine ? 'mine' : 'theirs'}">
          <div class="offer-card ${isMine ? 'offer-sent' : 'offer-recv'}">
            <div class="offer-header">
              <i class="bi bi-arrow-left-right"></i>
              ${isMine ? 'Proposition envoyée' : 'Proposition reçue'}
            </div>
            <div class="offer-body">
              ${offer.content ? `<p class="offer-msg">${escapeHtml(offer.content)}</p>` : ''}
              <div class="offer-actions">${statusHtml}</div>
            </div>
            <div class="msg-meta" style="padding:4px 14px 8px;">
              <span>${time}</span>
            </div>
          </div>
        </div>
      </div>
    `);

    if (offer.created_at && offer.created_at > lastTimestamp) lastTimestamp = offer.created_at;
    scrollToBottom();
  }

  // ── Optimistic bubble (temporaire) ──
  function appendOptimistic(content, hasFile) {
    const tempId = 'temp_' + Date.now();
    const now    = new Date();
    const time   = now.getHours().toString().padStart(2,'0') + ':' + now.getMinutes().toString().padStart(2,'0');
    chatBox.insertAdjacentHTML('beforeend', `
      <div class="msg-wrapper" data-id="${tempId}" data-temp="true">
        <div class="msg-row mine">
          <div class="msg-bubble bubble-sent" style="opacity:.7">
            ${content ? `<div class="msg-text">${escapeHtml(content)}</div>` : ''}
            ${hasFile ? '<div class="msg-file"><i class="bi bi-paperclip"></i> Envoi…</div>' : ''}
            <div class="msg-meta"><span>${time}</span><i class="bi bi-clock"></i></div>
          </div>
        </div>
      </div>
    `);
    scrollToBottom();
    return tempId;
  }

  function removeOptimistic(tempId) {
    document.querySelector(`[data-id="${tempId}"]`)?.remove();
  }

  // ── Envoi ──
  chatForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const content = msgInput.value.trim();
    const hasFile = attachInput.files.length > 0;
    if (!content && !hasFile) return;

    const tempId = appendOptimistic(content, hasFile);

    sendBtn.disabled = true;
    sendBtn.innerHTML = '<i class="bi bi-hourglass-split"></i>';

    axios.post(this.action, new FormData(this), {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => {
      if (res.data.success) {
        msgInput.value = '';
        msgInput.style.height = 'auto';
        attachInput.value = '';
        filePreview.classList.add('d-none');
        // Supprimer l'optimistic, laisser le polling ramener le vrai message
        setTimeout(() => removeOptimistic(tempId), 800);
        // Forcer un poll immédiat
        fetchNew();
      } else {
        removeOptimistic(tempId);
        alert(res.data.error || 'Erreur lors de l\'envoi');
      }
    })
    .catch(err => {
      removeOptimistic(tempId);
      alert(err.response?.data?.error || 'Erreur réseau');
    })
    .finally(() => {
      sendBtn.disabled = false;
      sendBtn.innerHTML = '<i class="bi bi-send-fill"></i>';
    });
  });

  // ── Polling ──
  function fetchNew() {
    if (!echangeId || !recipientId) return;
    const url = `/messages/echange/${echangeId}/latest?interlocutor_id=${recipientId}&last_timestamp=${encodeURIComponent(lastTimestamp)}`;
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
      .then(r => r.json())
      .then(data => {
        if (!data.success || !data.items?.length) return;
        // ✅ Trier par created_at avant d'insérer (ordre chronologique garanti)
        const sorted = [...data.items].sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
        sorted.forEach(item => {
          if (item.type === 'message') appendMessage(item);
          else if (item.type === 'offre') appendOffer(item);
        });
        if (data.last_timestamp) lastTimestamp = data.last_timestamp;
      })
      .catch(() => {});
  }

  const pollingInterval = setInterval(fetchNew, 3000);
  window.addEventListener('beforeunload', () => clearInterval(pollingInterval));

  // ── Pusher (temps réel) ──
  const pusherKey = '<?php echo e(config("broadcasting.connections.pusher.key")); ?>';
  if (pusherKey && conversationId) {
    try {
      const pusher  = new Pusher(pusherKey, {
        cluster: '<?php echo e(config("broadcasting.connections.pusher.options.cluster")); ?>',
        forceTLS: true
      });
      const channel = pusher.subscribe(`conversation.${conversationId}`);
      channel.bind('NewMessage', d => { if (d.message?.sender_id !== currentUserId) appendMessage(d.message); });
      channel.bind('NewOffer',   d => { if (d.offer?.proposeur_id !== currentUserId) appendOffer(d.offer); });
      channel.bind('TypingEvent', d => {
        if (d.userId !== currentUserId) {
          typingEl.classList.remove('d-none');
          clearTimeout(window._typingTimer);
          window._typingTimer = setTimeout(() => typingEl.classList.add('d-none'), 3000);
        }
      });
    } catch(e) { console.warn('Pusher:', e); }
  }

  // ── Fichier joint ──
  attachInput.addEventListener('change', function () {
    if (!this.files[0]) return;
    if (this.files[0].size > 5 * 1024 * 1024) {
      alert('Fichier trop volumineux (max 5 Mo)');
      this.value = '';
      return;
    }
    fileNameEl.textContent = this.files[0].name;
    filePreview.classList.remove('d-none');
  });
  removeFile.addEventListener('click', () => {
    attachInput.value = '';
    filePreview.classList.add('d-none');
  });

  // ── Typing indicator ──
  let typingTimeout;
  msgInput.addEventListener('input', () => {
    clearTimeout(typingTimeout);
    if (!conversationId) return;
    axios.post('/messages/typing', {
      conversation_id: conversationId,
      recipient_id: recipientId
    }).catch(() => {});
    typingTimeout = setTimeout(() => {}, 1000);
  });

  // ── Toggle sections modale échange ──
  document.getElementById('propose_type')?.addEventListener('change', function () {
    document.getElementById('my_listed_item_section').classList.toggle('d-none', this.value !== 'my_listed_item');
    document.getElementById('new_item_section').classList.toggle('d-none', this.value !== 'new_item');
  });
});

// Globales pour les boutons dans les offres insérées dynamiquement
function acceptOffer(id) {
  axios.post(`/offres-echange/${id}/accept`)
    .then(r => r.data.success ? location.reload() : alert(r.data.error));
}
function declineOffer(id) {
  axios.post(`/offres-echange/${id}/reject`)
    .then(r => r.data.success ? location.reload() : alert(r.data.error));
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toutes les alertes Bootstrap (success, danger, info, etc.)
    document.querySelectorAll('.alert').forEach(function (alert) {
        // Ne pas fermer les alertes avec bouton close manuel
        if (alert.querySelector('.btn-close')) return;

        // Ajoute le bouton close si pas déjà présent
        if (!alert.querySelector('.btn-close')) {
            alert.classList.add('position-relative', 'pe-5');
            alert.insertAdjacentHTML('beforeend', `
                <button type="button" class="btn-close position-absolute top-50 end-0 translate-middle-y me-3" 
                        data-bs-dismiss="alert" aria-label="Fermer"></button>
            `);
        }

        // Fermeture automatique après 8 secondes (8000 ms)
        setTimeout(function () {
            if (alert && alert.parentNode) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 8000);
    });
});
setTimeout(function () {
    alert.style.transition = 'opacity 0.5s';
    alert.style.opacity = '0';
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(alert).close(), 500);
}, 7500);
document.addEventListener('DOMContentLoaded', function() {
    const selectElement = document.getElementById('echange_propose_id');
    const previewContainer = document.getElementById('selected_item_preview');
    const previewImg = document.getElementById('preview_img');
    const previewName = document.getElementById('preview_name');

    selectElement.addEventListener('change', function() {
        // Récupérer l'option sélectionnée
        const selectedOption = this.options[this.selectedIndex];
        const imageUrl = selectedOption.getAttribute('data-image');
        const itemName = selectedOption.text;

        if (imageUrl && imageUrl !== "") {
            // Mettre à jour l'image et le texte
            previewImg.src = imageUrl;
            previewName.textContent = itemName;
            
            // Afficher le conteneur
            previewContainer.classList.remove('d-none');
        } else {
            // Cacher si aucune sélection valide
            previewContainer.classList.add('d-none');
        }
    });

    // Gestion de l'affichage des sections (déjà existante normalement, à adapter si besoin)
    const proposeType = document.getElementById('propose_type');
    const listedSection = document.getElementById('my_listed_item_section');
    const newSection = document.getElementById('new_item_section');

    proposeType.addEventListener('change', function() {
        if (this.value === 'my_listed_item') {
            listedSection.style.display = 'block';
            newSection.style.display = 'none';
        } else if (this.value === 'new_item') {
            listedSection.style.display = 'none';
            newSection.style.display = 'block';
            previewContainer.classList.add('d-none'); // Cacher l'aperçu si on change de type
        } else {
            listedSection.style.display = 'none';
            newSection.style.display = 'none';
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app5', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/showexchange.blade.php ENDPATH**/ ?>