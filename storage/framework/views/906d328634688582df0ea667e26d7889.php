<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'shipping',
    'latestAppointment' => null,
    'article',
    'order' => null
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'shipping',
    'latestAppointment' => null,
    'article',
    'order' => null
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
    $latestAppointment = $latestAppointment ?? $shipping->handoverAppointments()
        ->whereIn('status', ['proposed', 'accepted'])
        ->latest('appointment_at')
        ->first();

    $date = $latestAppointment?->appointment_at
        ? \Carbon\Carbon::parse($latestAppointment->appointment_at)
        : null;

    $isSeller = Auth::id() === $article->user_id;
    $isBuyer  = $order && Auth::id() === $order->user_id;

    $lastProposer = $latestAppointment?->proposed_by ?? null;
    $iAmTheLastProposer = ($isSeller && $lastProposer === 'seller') ||
                          ($isBuyer && $lastProposer === 'buyer');

    $isDelivered = $shipping->status === 'delivered';

    $partner = $isSeller
        ? ($order?->user ?? null)
        : ($article->user ?? $order?->seller ?? null);

    $transactionId = $shipping->order->transaction->id ?? null;

    $hasLeftReview = \App\Models\Avis::where('author_id', Auth::id())
        ->where('article_id', $article->id)
        ->exists();

    $validationCode = strtoupper($shipping->validation_code ?? '------');
    $qrUrl = route('handover.validate-by-qr', [
        'shipping' => $shipping->id,
        'code' => $validationCode
    ]);
?>

<div class="handover-chat-card">
    <div class="handover-chat-top">
        <div class="handover-chat-icon">
            <i class="bi bi-person-walking"></i>
        </div>

        <div class="handover-chat-main">
            <div class="handover-chat-title">Remise en main propre</div>

            <?php if($isDelivered): ?>
                <div class="handover-chat-sub success">
                    Article remis avec succès
                </div>
            <?php elseif($latestAppointment?->status === 'accepted'): ?>
                <div class="handover-chat-sub success">
                    RDV confirmé • <?php echo e($date->format('d/m')); ?> à <?php echo e($date->format('H\hi')); ?>

                </div>
            <?php elseif($latestAppointment): ?>
                <div class="handover-chat-sub info">
                    Proposition en attente • <?php echo e($date->format('d/m')); ?> à <?php echo e($date->format('H\hi')); ?>

                </div>
            <?php else: ?>
                <div class="handover-chat-sub muted">
                    Aucun rendez-vous proposé
                </div>
            <?php endif; ?>
        </div>

        <?php if($latestAppointment?->status === 'accepted'): ?>
            <div class="handover-chat-code-inline">
                <?php echo e($validationCode); ?>

            </div>
        <?php endif; ?>
    </div>

    
    <?php if($isDelivered): ?>
        <div class="handover-chat-actions">
            <?php if($partner && !$hasLeftReview): ?>
                <button type="button"
                        class="btn btn-sm handover-btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#reviewModal">
                    <i class="bi bi-star-fill me-1"></i> Noter
                </button>
            <?php elseif($hasLeftReview): ?>
                <span class="handover-chip success">
                    <i class="bi bi-check-circle me-1"></i> Avis envoyé
                </span>
            <?php endif; ?>
        </div>

    
    <?php elseif($latestAppointment?->status === 'accepted'): ?>
        <div class="handover-chat-actions">
            <button type="button"
                    class="btn btn-sm handover-btn-outline"
                    data-bs-toggle="modal"
                    data-bs-target="#handoverQrModal<?php echo e($shipping->id); ?>">
                <i class="bi bi-qr-code me-1"></i> QR / Détails
            </button>

            <form method="POST"
                  action="<?php echo e(route('handover.confirm-delivery', $shipping->id)); ?>"
                  class="m-0">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm handover-btn-success">
                    <i class="bi bi-check2-circle me-1"></i> Confirmer
                </button>
            </form>
        </div>

    
    <?php elseif($latestAppointment): ?>
        <?php if($iAmTheLastProposer): ?>
            <div class="handover-chat-note">
                Vous attendez la réponse <?php echo e($isSeller ? 'de l’acheteur' : 'du vendeur'); ?>.
            </div>

            <div class="handover-chat-actions">
                <button type="button"
                        class="btn btn-sm handover-btn-outline"
                        data-bs-toggle="collapse"
                        data-bs-target="#modifyProposal<?php echo e($shipping->id); ?>">
                    <i class="bi bi-pencil-square me-1"></i> Modifier
                </button>
            </div>

            <div class="collapse mt-2" id="modifyProposal<?php echo e($shipping->id); ?>">
                <div class="handover-chat-panel">
                    <form method="POST" action="<?php echo e(route('handover.decline.propose', $latestAppointment->id)); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="row g-2">
                            <div class="col-6">
                                <input type="date"
                                       name="appointment_date"
                                       class="form-control form-control-sm"
                                       required
                                       min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>"
                                       value="<?php echo e($date->format('Y-m-d')); ?>">
                            </div>
                            <div class="col-6">
                                <input type="time"
                                       name="appointment_time"
                                       class="form-control form-control-sm"
                                       required
                                       value="<?php echo e($date->format('H:i')); ?>">
                            </div>
                        </div>

                        <textarea name="rejection_reason"
                                  class="form-control form-control-sm mt-2"
                                  rows="2"
                                  placeholder="Motif facultatif"></textarea>

                        <button type="submit" class="btn btn-sm handover-btn-warning w-100 mt-2">
                            Envoyer la nouvelle date
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <?php if($latestAppointment->rejection_reason): ?>
                <div class="handover-chat-note">
                    <strong>Motif :</strong> <?php echo e($latestAppointment->rejection_reason); ?>

                </div>
            <?php endif; ?>

            <div class="handover-chat-actions stacked-mobile">
                <form method="POST"
                      action="<?php echo e(route('handover.accept', $latestAppointment->id)); ?>"
                      class="m-0 flex-fill"
                      id="accept-handover-form-<?php echo e($shipping->id); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-sm handover-btn-success w-100">
                        <span class="accept-btn-text">
                            <i class="bi bi-check2-circle me-1"></i> Accepter
                        </span>
                        <span class="spinner-border spinner-border-sm d-none accept-btn-spinner" role="status"></span>
                    </button>
                </form>

                <button type="button"
                        class="btn btn-sm handover-btn-outline-warning flex-fill"
                        data-bs-toggle="collapse"
                        data-bs-target="#counterProposal<?php echo e($shipping->id); ?>">
                    <i class="bi bi-arrow-repeat me-1"></i> Autre date
                </button>
            </div>

            <div class="collapse mt-2" id="counterProposal<?php echo e($shipping->id); ?>">
                <div class="handover-chat-panel">
                    <form method="POST" action="<?php echo e(route('handover.decline.propose', $latestAppointment->id)); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="row g-2">
                            <div class="col-6">
                                <input type="date"
                                       name="appointment_date"
                                       class="form-control form-control-sm"
                                       required
                                       min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>">
                            </div>
                            <div class="col-6">
                                <input type="time"
                                       name="appointment_time"
                                       class="form-control form-control-sm"
                                       required>
                            </div>
                        </div>

                        <textarea name="rejection_reason"
                                  class="form-control form-control-sm mt-2"
                                  rows="2"
                                  placeholder="Motif facultatif"></textarea>

                        <button type="submit" class="btn btn-sm handover-btn-warning w-100 mt-2">
                            Envoyer la contre-proposition
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    
    <?php else: ?>
        <div class="handover-chat-actions">
            <a href="<?php echo e(route('shipping.schedule.form', $shipping->id)); ?>"
               class="btn btn-sm handover-btn-success">
                <i class="bi bi-calendar-plus me-1"></i> Proposer un RDV
            </a>
        </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="handoverQrModal<?php echo e($shipping->id); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Validation remise</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center pt-2">
                <div class="small text-muted mb-2">Code de validation</div>
                <div class="handover-modal-code mb-3"><?php echo e($validationCode); ?></div>

                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?php echo e($qrUrl); ?>"
                     alt="QR Code"
                     class="img-fluid rounded-4 shadow-sm mb-3"
                     style="max-width: 180px;">

                <p class="small text-muted mb-0">
                    Présentez ce QR code ou le code manuel lors de la remise.
                </p>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="<?php echo e(route('avis.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="reviewModalLabel">
                        Noter <?php echo e($partner->name ?? 'cet utilisateur'); ?>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">
                    <input type="hidden" name="user_id" value="<?php echo e($partner->id ?? ''); ?>">
                    <input type="hidden" name="transaction_id" value="<?php echo e($transactionId); ?>">

                    <div class="mb-4 text-center">
                        <label class="form-label d-block fw-semibold">Votre note</label>
                        <div id="note-stars" class="d-inline-flex gap-1 fs-3">
                            <?php for($i = 5; $i >= 1; $i--): ?>
                                <i class="bi bi-star-fill text-muted review-star"
                                   data-rating="<?php echo e($i); ?>"
                                   style="cursor: pointer;"></i>
                            <?php endfor; ?>
                            <input type="hidden" name="note" id="review-note" required>
                        </div>
                    </div>

                    <div>
                        <label for="comment" class="form-label">Commentaire</label>
                        <textarea class="form-control rounded-3"
                                  id="comment"
                                  name="comment"
                                  rows="3"
                                  maxlength="1000"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="submitReviewBtn" disabled>
                        Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.handover-chat-card{
    background:#ffffff;
    border:1px solid #e5e7eb;
    border-radius:18px;
    padding:12px;
    max-width:100%;
    box-shadow:0 6px 20px rgba(15,23,42,.04);
}

.handover-chat-top{
    display:flex;
    align-items:center;
    gap:10px;
}

.handover-chat-icon{
    width:36px;
    height:36px;
    border-radius:12px;
    background:#eef4ff;
    color:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1rem;
    flex-shrink:0;
}

.handover-chat-main{
    min-width:0;
    flex:1;
}

.handover-chat-title{
    font-size:.92rem;
    font-weight:800;
    color:#0f172a;
    line-height:1.15;
}

.handover-chat-sub{
    font-size:.78rem;
    margin-top:2px;
    line-height:1.3;
    white-space:normal;
}

.handover-chat-sub.success{ color:#059669; }
.handover-chat-sub.info{ color:#2563eb; }
.handover-chat-sub.muted{ color:#64748b; }

.handover-chat-code-inline{
    font-family:monospace;
    font-size:.8rem;
    font-weight:900;
    letter-spacing:.08em;
    color:#2563eb;
    background:#f8fafc;
    border:1px dashed #cbd5e1;
    padding:6px 8px;
    border-radius:10px;
    flex-shrink:0;
}

.handover-chat-note{
    margin-top:10px;
    padding:9px 10px;
    border-radius:12px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
    color:#64748b;
    font-size:.78rem;
    line-height:1.35;
}

.handover-chat-actions{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:10px;
}

.handover-chat-actions.stacked-mobile{
    display:flex;
    gap:8px;
}

.handover-chat-panel{
    margin-top:2px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:10px;
}

.handover-chip{
    display:inline-flex;
    align-items:center;
    font-size:.76rem;
    font-weight:700;
    padding:7px 10px;
    border-radius:999px;
}

.handover-chip.success{
    background:#ecfdf5;
    color:#047857;
}

.handover-btn-primary{
    background:#2563eb;
    border:none;
    color:#fff;
    border-radius:999px;
    padding:.5rem .9rem;
    font-weight:700;
}

.handover-btn-success{
    background:#16a34a;
    border:none;
    color:#fff;
    border-radius:999px;
    padding:.5rem .9rem;
    font-weight:700;
}

.handover-btn-warning{
    background:#f59e0b;
    border:none;
    color:#fff;
    border-radius:999px;
    padding:.5rem .9rem;
    font-weight:700;
}

.handover-btn-outline{
    background:#fff;
    border:1px solid #dbe3ef;
    color:#0f172a;
    border-radius:999px;
    padding:.5rem .9rem;
    font-weight:700;
}

.handover-btn-outline-warning{
    background:#fff;
    border:1px solid #fcd34d;
    color:#b45309;
    border-radius:999px;
    padding:.5rem .9rem;
    font-weight:700;
}

.handover-modal-code{
    font-family:monospace;
    font-size:1.15rem;
    font-weight:900;
    letter-spacing:.18em;
    color:#2563eb;
}

@media (max-width: 768px){
    .handover-chat-actions.stacked-mobile{
        flex-direction:column;
    }

    .handover-chat-code-inline{
        font-size:.72rem;
        padding:5px 7px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const starsContainer = document.getElementById('note-stars');
    const stars = starsContainer ? starsContainer.querySelectorAll('.review-star') : [];
    const noteInput = document.getElementById('review-note');
    const submitBtn = document.getElementById('submitReviewBtn');

    function updateStars(rating) {
        stars.forEach(star => {
            const starRating = parseInt(star.dataset.rating, 10);
            if (starRating <= rating) {
                star.classList.remove('text-muted');
                star.classList.add('text-warning');
            } else {
                star.classList.remove('text-warning');
                star.classList.add('text-muted');
            }
        });
    }

    stars.forEach(star => {
        star.addEventListener('click', function () {
            const rating = parseInt(this.dataset.rating, 10);
            noteInput.value = rating;
            submitBtn.disabled = false;
            updateStars(rating);
        });

        star.addEventListener('mouseover', function () {
            updateStars(parseInt(this.dataset.rating, 10));
        });

        star.addEventListener('mouseout', function () {
            updateStars(noteInput.value ? parseInt(noteInput.value, 10) : 0);
        });
    });

    const acceptForm = document.getElementById('accept-handover-form-<?php echo e($shipping->id); ?>');
    if (acceptForm) {
        acceptForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const button = this.querySelector('button[type="submit"]');
            const text = button.querySelector('.accept-btn-text');
            const spinner = button.querySelector('.accept-btn-spinner');

            button.disabled = true;
            text.classList.add('d-none');
            spinner.classList.remove('d-none');

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new FormData(this)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect_url;
                    return;
                }

                alert(data.message || 'Une erreur est survenue.');
                button.disabled = false;
                text.classList.remove('d-none');
                spinner.classList.add('d-none');
            })
            .catch(() => {
                alert('Erreur réseau. Réessayez.');
                button.disabled = false;
                text.classList.remove('d-none');
                spinner.classList.add('d-none');
            });
        });
    }
});
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/handover_actions.blade.php ENDPATH**/ ?>