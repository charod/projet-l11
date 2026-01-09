

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="alert alert-danger">
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>

<div class="card-header bg-white border-bottom d-flex align-items-center p-3">
    <?php
        // Déterminer la route et le texte de l'item en fonction du type
        if ($itemType === 'echange') {
            $itemRoute = route('echanges.show', $item->id);
            $itemName = $item->name;
            $itemIcon = '<i class="bi bi-arrow-left-right me-1"></i> Échange';
        } elseif ($itemType === 'donation') {
            $itemRoute = route('donations.show', $item->id); // Assurez-vous que cette route existe
            $itemName = $item->name;
            $itemIcon = '<i class="bi bi-gift-fill me-1"></i> Don Gratuit';
        } else {
            $itemRoute = '#';
            $itemName = 'Annonce inconnue';
            $itemIcon = '';
        }
        
        $itemPhotoUrl = $item->photos->first()->url ?? asset('images/default.png');
    ?>

    <div class="d-flex align-items-center flex-grow-1 justify-content-center">
        <a href="<?php echo e($itemRoute); ?>" class="d-flex align-items-center text-decoration-none">
            <img src="<?php echo e($itemPhotoUrl); ?>"
                    class="rounded-circle me-2" alt="Photo de l'annonce" width="40" height="40" style="object-fit: cover;">
            <div>
                <h5 class="mb-0 text-dark"><?php echo e($itemName); ?></h5>
                <small class="text-muted d-block mb-1">
                    <?php echo $itemIcon; ?>

                </small>
                
                <small class="text-muted">
                    <?php if($interlocutor->is_online): ?>
                        <span class="text-success"><i class="bi bi-circle-fill" style="font-size: 0.7em;"></i> En ligne</span>
                    <?php else: ?>
                        <?php if($interlocutor->last_seen): ?>
                            Il y a <?php echo e($interlocutor->last_seen->diffForHumans(null, true)); ?>

                        <?php else: ?>
                            Jamais vu
                        <?php endif; ?>
                    <?php endif; ?>
                </small>
                
            </div>
        </a>
    </div>
</div>


<div class="chat-box p-3 rounded mb-4" style="max-height: 60vh; overflow-y: auto;">
    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="message-wrapper" data-id="<?php echo e($item->id); ?>"></div>
        <?php if($item instanceof \App\Models\Message): ?>
            
            <?php if($item->sender_id === auth()->id()): ?>
                
                <div class="d-flex justify-content-end mb-3">
                    <div class="bg-primary text-white p-2 rounded chat-message chat-sent">
                        <?php echo nl2br(e($item->content)); ?> 
                        
                        <?php if($item->attachment_path): ?>
                            <?php $ext = pathinfo($item->attachment_path, PATHINFO_EXTENSION); ?>
                            <?php if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e(Storage::url($item->attachment_path)); ?>" alt="Pièce jointe" class="img-fluid rounded" style="max-width: 200px;">
                                </div>
                            <?php else: ?>
                                <div class="mt-2">
                                    <a href="<?php echo e(Storage::url($item->attachment_path)); ?>" target="_blank" class="ms-2 text-decoration-none text-white">
                                        <i class="bi bi-paperclip"></i> <?php echo e(basename($item->attachment_path)); ?> (<?php echo e(strtoupper($ext)); ?>)
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <div class="small text-end mt-1 text-white-50">
                            <span class="me-1"><?php echo e($item->created_at->format('H:i')); ?></span>
                            <?php if($item->read): ?>
                                <i class="bi bi-check2-all text-info"></i>
                            <?php else: ?>
                                <i class="bi bi-check2 text-white-50"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                
                <div class="d-flex justify-content-start mb-3">
                    <div class="bg-light p-2 rounded chat-message chat-received">
                        <?php echo nl2br(e($item->content)); ?>

                        
                        <?php if($item->attachment_path): ?>
                            <?php $ext = pathinfo($item->attachment_path, PATHINFO_EXTENSION); $filename = basename($item->attachment_path); ?>
                            <?php if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])): ?>
                                <div class="mt-2">
                                    <img src="<?php echo e(Storage::url($item->attachment_path)); ?>" class="img-fluid rounded" style="max-width:200px;">
                                </div>
                            <?php else: ?>
                                <div class="mt-2">
                                    <a href="<?php echo e(Storage::url($item->attachment_path)); ?>" target="_blank" class="ms-2 text-decoration-none">
                                        <i class="bi bi-paperclip"></i> <?php echo e($filename); ?> (<?php echo e(strtoupper($ext)); ?>)
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <div class="small text-start mt-1 text-muted">
                            <span class="me-1"><?php echo e($item->created_at->format('H:i')); ?></span>
                            <?php if($item->read): ?>
                                <i class="bi bi-check2-all text-info"></i>
                            <?php else: ?>
                                <i class="bi bi-check2 text-muted"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            

        <?php elseif($item instanceof \App\Models\OffreEchange): ?>
            
            <?php if($itemType === 'echange'): ?>
                <?php
                    // Assurez-vous que ReservationConfirmation est importé dans ce fichier si nécessaire, ou utilisez le FQCN
                    $userHasConfirmed = App\Models\ReservationConfirmation::where('offre_echange_id', $item->id)
                                         ->where('user_id', Auth::id())
                                         ->exists();
                ?>
                
                <?php if($item->proposeur_id === auth()->id()): ?>
                    
                    <div class="d-flex justify-content-end mb-3">
                        <div class="bg-primary text-white p-2 rounded chat-message chat-sent">
                            <div class="card bg-white text-dark mb-2">
                                <div class="card-body">
                                    <h6 class="card-title mb-1">Proposition d'échange envoyée</h6>
                                    <p class="card-text small mb-2"><?php echo e($item->message); ?></p>
                                    <?php echo $__env->make('messages.partials.offre_details', ['offre' => $item, 'for_sender' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                                    <div class="mt-3">
                                        <?php if($item->status->value === \App\Enums\OffreEchangeStatus::ACCEPTED->value): ?>
                                            <span class="badge bg-success">Offre acceptée</span>
                                            <p class="small text-muted mt-2 mb-1">Articles réservés. Veuillez confirmer l'échange une fois effectué.</p>
                                            <?php if(!$userHasConfirmed): ?>
                                                <form action="<?php echo e(route('echanges.confirm', $item->id)); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-success btn-sm w-100">Confirmer l'échange</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="badge bg-primary">Vous avez confirmé cet échange.</span>
                                            <?php endif; ?>
                                        <?php elseif($item->status->value === \App\Enums\OffreEchangeStatus::REJECTED->value): ?>
                                            <span class="badge bg-danger">Offre refusée</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Offre en attente</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="small text-end mt-1 text-white-50">
                                <span class="me-1"><?php echo e($item->created_at->format('H:i')); ?></span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    
                    <div class="d-flex justify-content-start mb-3">
                        <div class="bg-light p-2 rounded chat-message chat-received">
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h6 class="card-title mb-1">Proposition d'échange reçue</h6>
                                    <p class="card-text small mb-2"><?php echo e($item->message); ?></p>

                                    <?php echo $__env->make('messages.partials.offre_details', ['offre' => $item, 'for_sender' => false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                                    <?php if($item->status->value === \App\Enums\OffreEchangeStatus::PENDING->value): ?>
                                        <div class="mt-3 d-flex flex-column gap-2">
                                            <form action="<?php echo e(route('offres-echange.accept', $item->id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-success btn-sm w-100">Accepter</button>
                                            </form>
                                            <form action="<?php echo e(route('offres-echange.reject', $item->id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-danger btn-sm w-100">Refuser</button>
                                            </form>
                                        </div>
                                    <?php elseif($item->status->value === \App\Enums\OffreEchangeStatus::ACCEPTED->value): ?>
                                        <div class="mt-3">
                                            <span class="badge bg-success">Offre acceptée</span>
                                            <p class="small text-muted mt-2 mb-1">Articles réservés. Veuillez confirmer l'échange une fois effectué.</p>
                                            <?php if(!$userHasConfirmed): ?>
                                                <form action="<?php echo e(route('echanges.confirm', $item->id)); ?>" method="POST">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-success btn-sm w-100">Confirmer l'échange</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="badge bg-primary">Vous avez confirmé cet échange.</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif($item->status->value === \App\Enums\OffreEchangeStatus::REJECTED->value): ?>
                                        <div class="mt-3">
                                            <span class="badge bg-danger">Offre refusée</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="small text-start mt-1 text-muted">
                                <span class="me-1"><?php echo e($item->created_at->format('H:i')); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
</div>
<div id="typingIndicator" class="small text-muted mb-2 d-none">
</div>


<form id="chatForm" action="<?php echo e(route('messages.exchange_store')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="recipient_id" value="<?php echo e($interlocutor->id); ?>">
  <input type="hidden" name="echange_id" class="item-id-input" value="<?php echo e($echange->id); ?>">
<input type="hidden" name="item_type" id="itemType" value="echange">
    <div class="input-group">
        <textarea name="content" id="messageContent" class="form-control" rows="1" placeholder="Votre message…" required></textarea>

        <label class="btn btn-outline-secondary mb-0">
            <i class="bi bi-paperclip"></i>
            <input type="file" name="attachment_path" id="attachmentInput" class="d-none"
                        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
        </label>

        <button class="btn btn-primary" type="submit">
            <i class="bi bi-send"></i>
        </button>
    </div>

    <div id="filePreview" class="mt-2 small text-muted d-none">
        <i class="bi bi-file-earmark"></i> <span id="fileName"></span>
        <button type="button" class="btn btn-sm btn-link text-danger" id="removeFile">
            <i class="bi bi-x"></i>
        </button>
    </div>
</form>

<hr class="my-4">

<div class="d-flex gap-2 mb-4">
    <?php if(auth()->guard()->check()): ?>
        <?php
            // On définit ici les statuts considérés comme "terminés" pour simplifier la vue
            $isTransactionFinished = in_array($echange->status->value, [
                \App\Enums\EchangeStatus::SOLD->value,
                \App\Enums\EchangeStatus::EXCHANGED->value,
                \App\Enums\EchangeStatus::COMPLETED->value
            ]);
            
            // On considère qu'un article est "occupé" s'il est réservé OU terminé
            $isOccupied = $isEchangeReservedOrExchanged || $echange->status->value === \App\Enums\EchangeStatus::COMPLETED->value;
        ?>

        
        <?php if(Auth::id() === $echange->user_id): ?>
            <?php if($isOccupied): ?>
                <span class="text-info fst-italic">
                    <i class="bi bi-info-circle me-2"></i>
                    Cet article est <?php echo e($echange->status->label()); ?>

                </span>

                
                <?php if($isTransactionFinished): ?>
                    <?php if($showLeaveAvisButton && $userToRate): ?>
                        <a href="<?php echo e(route('avis.create', ['echange_id' => $echange->id, 'user_id' => $userToRate->id])); ?>" class="btn btn-primary btn-lg">
                            <i class="bi bi-star me-2"></i> Laisser un avis sur <?php echo e($userToRate->name); ?>

                        </a>
                    <?php elseif($avisAlreadyLeft): ?>
                        <span class="text-muted fst-italic">
                            <i class="bi bi-info-circle me-2"></i> Vous avez déjà laissé un avis pour cette transaction.
                        </span>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php
                    $activeReservation = $echange->reservations()
                                                ->whereIn('status', [
                                                    \App\Enums\ReservationStatus::ACTIVE,
                                                    \App\Enums\ReservationStatus::PENDING_CONFIRMATION_OWNER,
                                                    \App\Enums\ReservationStatus::PENDING_CONFIRMATION_REQUESTER
                                                ])->first();

                    $ownerHasConfirmedReservation = $activeReservation && $activeReservation->owner_confirmed_at !== null;
                    $requesterHasConfirmedReservation = $activeReservation && $activeReservation->requester_confirmed_at !== null;
                    $isConfirmedByBothParties = $ownerHasConfirmedReservation && $requesterHasConfirmedReservation;
                    $isReservationFromOffer = $activeReservation && !is_null($activeReservation->offre_echange_id);
                ?>

                
                <?php if($echange->status->value !== \App\Enums\EchangeStatus::COMPLETED->value): ?>
                    <?php if($activeReservation && !$ownerHasConfirmedReservation): ?>
                        <div class="d-flex flex-column align-items-start gap-2">
                            <span class="text-warning fst-italic">
                                <i class="bi bi-exclamation-triangle me-2"></i> En attente de votre confirmation (Propriétaire).
                            </span>
                            <div class="d-flex gap-2">
                                <?php if(!$isReservationFromOffer): ?>
                                    <form action="<?php echo e(route('reservation.confirm_transaction', $activeReservation->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success btn-lg">Confirmer la transaction</button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?php echo e(route('reservation.cancel_transaction', $activeReservation->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-danger btn-lg" onclick="return confirm('Annuler la réservation ?');">Annuler</button>
                                </form>
                            </div>
                        </div>
                    <?php elseif($activeReservation && $ownerHasConfirmedReservation && !$requesterHasConfirmedReservation): ?>
                        <span class="text-success fst-italic">
                            <i class="bi bi-check-circle me-2"></i> Confirmé de votre côté. En attente du demandeur.
                        </span>
                    <?php endif; ?>
                <?php endif; ?>

            <?php elseif($offresRecuesEnAttente->isNotEmpty() || $reservationRequestsRecuesEnAttente->isNotEmpty()): ?>
                <button type="button" class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#reviewOffersAndReservationsModal">
                    <i class="bi bi-gift me-2"></i> Examiner les propositions (<?php echo e($offresRecuesEnAttente->count() + $reservationRequestsRecuesEnAttente->count()); ?>)
                </button>
            <?php else: ?>
                <span class="text-muted fst-italic">Cet article est le vôtre.</span>
            <?php endif; ?>

        
        <?php else: ?>
            <?php if($isOccupied): ?>
                <span class="text-info fst-italic">
                    <i class="bi bi-info-circle me-2"></i>
                    Cet article est <?php echo e($echange->status->label()); ?>

                </span>

                <?php if($isTransactionFinished): ?>
                    <?php if($showLeaveAvisButton && $userToRate): ?>
                        <a href="<?php echo e(route('avis.create', ['echange_id' => $echange->id, 'user_id' => $userToRate->id])); ?>" class="btn btn-primary btn-lg">
                            <i class="bi bi-star me-2"></i> Laisser un avis sur <?php echo e($userToRate->name); ?>

                        </a>
                    <?php elseif($avisAlreadyLeft): ?>
                        <span class="text-muted fst-italic">
                            <i class="bi bi-info-circle me-2"></i> Vous avez déjà laissé un avis.
                        </span>
                    <?php endif; ?>
                <?php endif; ?>

                <?php
                    $activeReservationAsRequester = $echange->reservations()
                        ->where('user_id', Auth::id())
                        ->whereIn('status', [
                            \App\Enums\ReservationStatus::ACTIVE,
                            \App\Enums\ReservationStatus::PENDING_CONFIRMATION_OWNER,
                            \App\Enums\ReservationStatus::PENDING_CONFIRMATION_REQUESTER
                        ])->first();

                    $requesterHasConfirmedReservation = $activeReservationAsRequester && $activeReservationAsRequester->requester_confirmed_at !== null;
                    $ownerHasConfirmedReservation = $activeReservationAsRequester && $activeReservationAsRequester->owner_confirmed_at !== null;
                ?>

                <?php if($echange->status->value !== \App\Enums\EchangeStatus::COMPLETED->value): ?>
                    <?php if($activeReservationAsRequester && !$requesterHasConfirmedReservation): ?>
                        <div class="d-flex flex-column align-items-start gap-2">
                            <span class="text-warning fst-italic">Réservation active ! En attente de votre confirmation.</span>
                            <form action="<?php echo e(route('reservation.confirm_transaction', $activeReservationAsRequester->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-success btn-lg">Confirmer la transaction</button>
                            </form>
                        </div>
                    <?php elseif($activeReservationAsRequester && $requesterHasConfirmedReservation && !$ownerHasConfirmedReservation): ?>
                        <span class="text-success fst-italic">Confirmé. En attente du propriétaire.</span>
                    <?php endif; ?>
                <?php endif; ?>
            
            <?php else: ?>
                
                <?php if($userHasPendingOffer): ?>
                    <span class="text-info fst-italic"><i class="bi bi-hourglass-split"></i> Offre en attente...</span>
                <?php else: ?>
                    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#proposeExchangeModal">Proposer un échange</button>
                    <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#requestReservationModal">Réserver</button>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
    
    <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg">Connectez-vous pour échanger</a>
    <?php endif; ?>
</div>

<div class="modal fade" id="proposeExchangeModal" tabindex="-1" aria-labelledby="proposeExchangeModalLabel" aria-hidden="true">
    
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="proposeExchangeModalLabel">Proposer un échange pour "<?php echo e($echange->name); ?>"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('offre_echanges.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Article que vous souhaitez obtenir (celui de <?php echo e($echange->user->name ?? 'cet utilisateur'); ?>):</label>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo e($echange->getMainPhotoUrlAttribute()); ?>" alt="<?php echo e($echange->name); ?>" class="img-thumbnail me-3" style="width: 80px; height: 80px; object-fit: cover;">
                            <div>
                                <h6 class="mb-0"><?php echo e($echange->name); ?></h6>
                                <p class="small text-muted mb-0"><?php echo e(Str::limit($echange->description, 50)); ?></p>
                            </div>
                        </div>
                        <input type="hidden" name="echange_cible_id" value="<?php echo e($echange->id); ?>">
                        <input type="hidden" name="receveur_id" value="<?php echo e($echange->user_id); ?>">
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label for="propose_type" class="form-label fw-bold">Votre proposition d'échange:</label>
                        <select class="form-select" id="propose_type" name="propose_type" required>
                            <option value="">Sélectionnez une option</option>
                            <option value="my_listed_item">Un de mes articles listés</option>
                            <option value="new_item">Un article non listé / à décrire</option>
                        </select>
                    </div>

                    <div id="my_listed_item_section" style="display: none;">
                        <div class="mb-3">
                            <label for="echange_propose_id" class="form-label">Choisissez un de vos articles:</label>
                            <select class="form-select" id="echange_propose_id" name="echange_propose_id">
                                <option value="">-- Sélectionnez un article --</option>
                                <?php $__currentLoopData = Auth::user()->echanges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $myEchange): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($myEchange->id); ?>"><?php echo e($myEchange->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['echange_propose_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div id="new_item_section" style="display: none;">
                        <div class="mb-3">
                            <label for="description_propose_hors_bdd" class="form-label">Décrivez l'article que vous proposez:</label>
                            <textarea class="form-control" id="description_propose_hors_bdd" name="description_propose_hors_bdd" rows="3"></textarea>
                            <?php $__errorArgs = ['description_propose_hors_bdd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="mb-3">
                            <label for="photos_propose_hors_bdd" class="form-label">Ajoutez des photos de votre article (max 3):</label>
                            <input type="file" class="form-control" id="photos_propose_hors_bdd" name="photos_propose_hors_bdd[]" multiple accept="image/*">
                            <?php $__errorArgs = ['photos_propose_hors_bdd.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message d'accompagnement (facultatif):</label>
                        <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer la proposition</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="requestReservationModal" tabindex="-1" aria-labelledby="requestReservationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="requestReservationModalLabel">Demander la réservation de "<?php echo e($echange->name); ?>"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="<?php echo e(route('reservation.request', ['echange' => $echange->id])); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <p class="mb-3">Vous êtes sur le point de demander la réservation de l'article **"<?php echo e($echange->name); ?>"** de **<?php echo e($echange->user->name ?? 'cet utilisateur'); ?>**.</p>
                    <div class="mb-3">
                        <label for="reservationMessage" class="form-label">Message d'accompagnement (facultatif):</label>
                        <textarea class="form-control" id="reservationMessage" name="message" rows="3" placeholder="Ex: Bonjour, j'aimerais réserver cet article pour le récupérer demain."></textarea>
                    </div>
                    <input type="hidden" name="echange_id" value="<?php echo e($echange->id); ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Confirmer la demande de réservation</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="reviewOffersAndReservationsModal" tabindex="-1" aria-labelledby="reviewOffersAndReservationsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl"> 
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewOffersAndReservationsModalLabel">Propositions et demandes reçues pour "<?php echo e($echange->name); ?>"</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <?php if($offresRecuesEnAttente->isNotEmpty()): ?>
                    <h5 class="mb-3"><i class="bi bi-arrow-left-right me-2"></i>Offres d'échange en attente (<?php echo e($offresRecuesEnAttente->count()); ?>)</h5>
                    <?php $__currentLoopData = $offresRecuesEnAttente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card mb-3 border-warning"> 
                            <div class="card-body d-flex align-items-center">
                                <?php
                                    $offerPhotoUrl = asset('images/default.png');
                                    $offerName = 'Article non listé';
                                    $offerDescription = $offre->description_propose_hors_bdd ?? '';

                                    if ($offre->echangePropose) {
                                        $offerPhotoUrl = $offre->echangePropose->getMainPhotoUrlAttribute();
                                        $offerName = $offre->echangePropose->name;
                                        $offerDescription = $offre->echangePropose->description;
                                    } elseif (!empty($offre->photos_propose_hors_bdd) && count($offre->photos_propose_hors_bdd) > 0) {
                                        $offerPhotoUrl = Storage::url($offre->photos_propose_hors_bdd[0]);
                                    }
                                ?>
                                <img src="<?php echo e($offerPhotoUrl); ?>"
                                     alt="<?php echo e($offerName); ?>"
                                     class="img-thumbnail me-3"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Offre de <?php echo e($offre->proposeur->name); ?> : <span class="fw-bold"><?php echo e($offerName); ?></span></h6>
                                    <p class="small text-muted mb-1"><?php echo e(Str::limit($offerDescription, 80)); ?></p>
                                    <?php if($offre->message): ?>
                                        <p class="small fst-italic mb-0">"<?php echo e(Str::limit($offre->message, 100)); ?>"</p>
                                    <?php endif; ?>
                                    <small class="text-muted d-block mt-1">Proposée le <?php echo e($offre->created_at->format('d/m/Y H:i')); ?></small>
                                </div>
                                <div class="d-flex flex-column ms-3">
                                    <?php if($offre->status->value === \App\Enums\OffreEchangeStatus::PENDING->value): ?>
                                        <form action="<?php echo e(route('offres-echange.accept', $offre->id)); ?>" method="POST" class="mb-2">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-success btn-sm w-100">Accepter</button>
                                        </form>
                                        <form action="<?php echo e(route('offres-echange.reject', $offre->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Refuser</button>
                                        </form>
                                    <?php else: ?>
                                        <?php if($offre->status->value === \App\Enums\OffreEchangeStatus::ACCEPTED->value): ?>
                                            <span class="badge bg-success">Acceptée</span>
                                        <?php elseif($offre->status->value === \App\Enums\OffreEchangeStatus::REJECTED->value): ?>
                                            <span class="badge bg-danger">Refusée</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <hr class="my-4">
                <?php endif; ?>

                
                <?php if($reservationRequestsRecuesEnAttente->isNotEmpty()): ?>
                    <h5 class="mb-3"><i class="bi bi-calendar-check me-2"></i>Demandes de réservation en attente (<?php echo e($reservationRequestsRecuesEnAttente->count()); ?>)</h5>
                    <?php $__currentLoopData = $reservationRequestsRecuesEnAttente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card mb-3 border-success"> 
                            <div class="card-body d-flex align-items-center">
                                <i class="bi bi-person-circle fs-2 me-3 text-muted"></i> 
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">Demande de <?php echo e($reservation->requester->name); ?> pour : <span class="fw-bold"><?php echo e($echange->name); ?></span></h6>
                                    <?php if($reservation->message): ?>
                                        <p class="small fst-italic mb-0">"<?php echo e(Str::limit($reservation->message, 100)); ?>"</p>
                                    <?php endif; ?>
                                    <small class="text-muted d-block mt-1">Demandée le <?php echo e($reservation->created_at->format('d/m/Y H:i')); ?></small>
                                </div>
                                <div class="d-flex flex-column ms-3">
                                    <?php if($reservation->status->value === \App\Enums\ReservationRequestStatus::PENDING->value): ?>
                                        <form action="<?php echo e(route('reservation.accept', $reservation->id)); ?>" method="POST" class="mb-2">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-success btn-sm w-100">Accepter</button>
                                        </form>
                                        <form action="<?php echo e(route('reservation.reject', $reservation->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-danger btn-sm w-100">Refuser</button>
                                        </form>
                                    <?php else: ?>
                                        <?php if($reservation->status->value === \App\Enums\ReservationRequestStatus::ACCEPTED->value): ?>
                                            <span class="badge bg-success">Acceptée</span>
                                        <?php elseif($reservation->status->value === \App\Enums\ReservationRequestStatus::REJECTED->value): ?>
                                            <span class="badge bg-danger">Refusée</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>

                <?php if($offresRecuesEnAttente->isEmpty() && $reservationRequestsRecuesEnAttente->isEmpty()): ?>
                    <p class="text-center text-muted">Aucune proposition ou demande en attente pour cet article.</p>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Votre CSS existant */
    .chat-message {
        max-width: 70%;
        word-wrap: break-word;
        padding: 0.75rem 1rem;
        border-radius: 1rem;
        position: relative;
        animation: fadeIn 0.3s ease;
    }
    .chat-sent {
        background-color: #0d6efd;
        color: white;
    }
    .chat-received {
        background-color: #e0e0e0;
        color: #333;
    }
    .chat-meta {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    .chat-bubble {
        display: flex;
        flex-direction: column;
        margin-bottom: 1rem;
    }
    .chat-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    #filePreview {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 5px 10px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    #removeFile {
        padding: 0;
        line-height: 1;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .chat-box::-webkit-scrollbar { width: 6px; }
    .chat-box::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 3px; }

    /* NOUVEAU CSS ET MODIFICATIONS */
    .chat-box {
        background-color: #f0f0f0 !important;
        border: 1px solid #dcdcdc;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px;
    }

    /* Override Bootstrap's justify-content-between on d-flex align-items-center mb-4 */
    .d-flex.align-items-center.mb-4 > .flex-grow-1 {
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    /* Styles pour décaler les messages à gauche et à droite tout en les centrant */
    /* Sent messages (right-aligned) */
    .d-flex.justify-content-end {
        width: 100%;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Received messages (left-aligned) */
    .d-flex.justify-content-start {
        width: 100%;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Couleur de la coche pour les messages reçus non lus */
    .chat-received .bi-check2 {
        color: #a0a0a0 !important;
    }
</style>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- 1. VARIABLES GLOBALES & INITIALISATION ---
        const chatBox = document.querySelector('.chat-box');
        const chatForm = document.getElementById('chatForm');
        const messageContentInput = document.getElementById('messageContent');
        const attachmentInput = document.getElementById('attachmentInput');
        const filePreview = document.getElementById('filePreview');
        const fileNameSpan = document.getElementById('fileName');
        const removeFileButton = document.getElementById('removeFile');
        const typingIndicator = document.getElementById('typingIndicator');

        // Variables injectées par Blade (avec protection par défaut)
        const currentUserId = <?php echo e(auth()->id() ?? 'null'); ?>;
        const conversationId = <?php echo e($conversation->id ?? 'null'); ?>;
        let lastFetchedMessageId = <?php echo e($messages->last() ? $messages->last()->id : 0); ?>;

        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // --- 2. GESTION DES SECTIONS DE FORMULAIRE (TYPE D'OFFRE) ---
        const proposeTypeSelect = document.getElementById('propose_type');
        const myListedItemSection = document.getElementById('my_listed_item_section');
        const newItemSection = document.getElementById('new_item_section');
        const echangeProposeIdSelect = document.getElementById('echange_propose_id');
        const descriptionProposeHorsBddTextarea = document.getElementById('description_propose_hors_bdd');
        const photosProposeHorsBddInput = document.getElementById('photos_propose_hors_bdd');

        function toggleProposeSections() {
            if (!proposeTypeSelect || !myListedItemSection || !newItemSection) return;

            if (proposeTypeSelect.value === 'my_listed_item') {
                myListedItemSection.style.display = 'block';
                newItemSection.style.display = 'none';
                if(echangeProposeIdSelect) echangeProposeIdSelect.setAttribute('required', 'required');
                if(descriptionProposeHorsBddTextarea) descriptionProposeHorsBddTextarea.removeAttribute('required');
            } else if (proposeTypeSelect.value === 'new_item') {
                myListedItemSection.style.display = 'none';
                newItemSection.style.display = 'block';
                if(echangeProposeIdSelect) echangeProposeIdSelect.removeAttribute('required');
                if(descriptionProposeHorsBddTextarea) descriptionProposeHorsBddTextarea.setAttribute('required', 'required');
            } else {
                myListedItemSection.style.display = 'none';
                newItemSection.style.display = 'none';
            }
        }

        if (proposeTypeSelect) {
            proposeTypeSelect.addEventListener('change', toggleProposeSections);
            toggleProposeSections(); // État initial
        }

        // --- 3. FONCTION D'AFFICHAGE DES MESSAGES ---
     function appendMessage(message, type = null) {
    if (!chatBox) return;
    
    // On vérifie avec data-id (plus générique pour messages ET offres)
    if (document.querySelector(`[data-id="${message.id}"]`)) return;

    if (!type) {
        type = (message.sender_id === currentUserId || (message.sender && message.sender.id === currentUserId)) ? 'sent' : 'received';
    }

    const isSent = type === 'sent';
    const checkIcon = message.read 
        ? '<i class="bi bi-check2-all text-info"></i>' 
        : `<i class="bi bi-check2 ${isSent ? 'text-white-50' : 'text-muted'}"></i>`;

    // Utilisation de data-id ici
    const messageHtml = `
        <div class="message-wrapper" data-id="${message.id}">
            <div class="d-flex ${isSent ? 'justify-content-end' : 'justify-content-start'} mb-3">
                <div class="${isSent ? 'bg-primary text-white' : 'bg-light'} p-2 rounded chat-message shadow-sm" style="max-width: 80%;">
                    <div class="message-text">${message.content || ''}</div>
                    <div class="small ${isSent ? 'text-end text-white-50' : 'text-start text-muted'} mt-1">
                        <span class="me-1">${message.created_at_formatted || 'À l\'instant'}</span>
                        ${isSent ? checkIcon : ''}
                    </div>
                </div>
            </div>
        </div>
    `;
    
    chatBox.insertAdjacentHTML('beforeend', messageHtml);
    chatBox.scrollTop = chatBox.scrollHeight;

    // IMPORTANT : On met à jour l'ID global pour que le polling ne reprenne pas ce message
    if (message.id > lastFetchedId) {
        lastFetchedId = message.id;
    }
}
        // --- 4. GESTION PUSHER (TEMPS RÉEL) ---
        const pusherKey = '<?php echo e(config('broadcasting.connections.pusher.key')); ?>';
        if (pusherKey && conversationId) {
            const pusher = new Pusher(pusherKey, {
                cluster: '<?php echo e(config('broadcasting.connections.pusher.options.cluster')); ?>',
                forceTLS: true
            });

            const channel = pusher.subscribe(`conversation.${conversationId}`);

            channel.bind('NewMessage', function(data) {
                if (data.message.sender_id !== currentUserId) {
                    appendMessage(data.message, 'received');
                }
            });

            channel.bind('TypingEvent', function(data) {
                if (data.userId !== currentUserId && typingIndicator) {
                    typingIndicator.textContent = `${data.userName} écrit...`;
                    typingIndicator.classList.remove('d-none');
                    clearTimeout(window.typingTimer);
                    window.typingTimer = setTimeout(() => typingIndicator.classList.add('d-none'), 3000);
                }
            });
        }

        // --- 5. ENVOI DE MESSAGE (AJAX) ---
        if (chatForm) {
            chatForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalHtml = submitBtn.innerHTML;

                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

                axios.post(this.action, new FormData(this))
                    .then(response => {
                        if (response.data.success) {
                            appendMessage(response.data.message, 'sent');
                            this.reset();
                            if (filePreview) filePreview.classList.add('d-none');
                        }
                    })
                    .catch(err => alert("Erreur d'envoi"))
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalHtml;
                    });
            });
        }

      // Assurez-vous que cette variable est accessible globalement dans votre script
let lastFetchedId = <?php echo e($messages->max('id') ?? 0); ?>;
const currentUserId = <?php echo e(auth()->id()); ?>;
function fetchNewMessages() {
    // Vérifiez que ces noms correspondent bien à vos <input type="hidden"> dans le HTML
    const exchangeIdInput = document.querySelector('input[name="echange_id"]');
    const recipientIdInput = document.querySelector('input[name="recipient_id"]');
    
    if (!exchangeIdInput || !recipientIdInput) return;

    const url = `/messages/echange/${exchangeIdInput.value}/latest?interlocutor_id=${recipientIdInput.value}&last_message_id=${lastFetchedId}`;

    fetch(url, { 
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } 
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && data.items.length > 0) {
            let shouldReload = false;

            data.items.forEach(item => {
                // On vérifie si l'ID existe déjà (grâce au data-id du wrapper)
                if (!document.querySelector(`[data-id="${item.id}"]`)) {
                    if (item.type === 'message') {
                        if (item.sender_id != currentUserId) {
                            appendMessage(item, 'received');
                        }
                    } else {
                        // Si c'est une offre, on recharge pour voir les boutons Blade
                        shouldReload = true;
                    }
                }
            });

            // Mise à jour de l'ID pour le prochain tour
            lastFetchedId = data.last_id;

            if (shouldReload) {
                location.reload();
            }
        }
    })
    .catch(err => console.error("Erreur polling:", err));
}

// Lancer le polling toutes les 5 secondes
setInterval(fetchNewMessages, 5000);

        // --- 7. MODALE DE SIGNALEMENT ---
        const reportForm = document.getElementById('reportForm');
        if (reportForm) {
            reportForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('submitReportBtn');
                const errorMsg = document.getElementById('report-error-message');
                
                btn.disabled = true;
                errorMsg.classList.add('d-none');

                axios.post(this.action, new FormData(this))
                    .then(res => {
                        if (res.data.success) {
                            alert('Signalement envoyé.');
                            bootstrap.Modal.getInstance(document.getElementById('reportUserModal')).hide();
                            reportForm.reset();
                        } else {
                            errorMsg.textContent = res.data.error;
                            errorMsg.classList.remove('d-none');
                        }
                    })
                    .finally(() => btn.disabled = false);
            });
        }

        // --- 8. PIÈCES JOINTES & TYPING ---
        if (attachmentInput) {
            attachmentInput.addEventListener('change', function() {
                if (this.files[0]) {
                    fileNameSpan.textContent = this.files[0].name;
                    filePreview.classList.remove('d-none');
                }
            });
        }
        if (removeFileButton) {
            removeFileButton.addEventListener('click', () => {
                attachmentInput.value = '';
                filePreview.classList.add('d-none');
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/messages/showexchange.blade.php ENDPATH**/ ?>