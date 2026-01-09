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
    // On force le dernier RDV si pas passé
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

    // PARTENAIRE À NOTER – ON PREND DANS L'ORDER OU DANS L'ARTICLE
    $partner = $isSeller
        ? ($order?->user ?? $article->buyer ?? $article->user)
        : ($article->user ?? $order?->seller ?? null);

    $transactionId = $shipping->order->transaction->id ?? null;

    $hasLeftReview = \App\Models\Avis::where('author_id', Auth::id())
        ->where('article_id', $article->id)
        ->exists();
?>

<div class="border rounded-3 p-4 bg-light">
    <div class="d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-person-walking fs-2 text-primary"></i>
        <h5 class="mb-0 fw-bold">Remise en main propre</h5>
    </div>

    
    <?php if($isDelivered): ?>
        <div class="alert alert-success text-center p-5 rounded-3 shadow-sm">
            <i class="bi bi-check-circle-fill fs-1 text-success"></i>
            <h4 class="mt-3 mb-2">Commande clôturée</h4>
            <p class="mb-0 text-success fw-bold">
                L'article a été remis en main propre avec succès
            </p>
            <div class="mt-4">
                <i class="bi bi-trophy fs-1 text-warning"></i>
            </div>
        </div>

        
        <?php if($partner && !$hasLeftReview): ?>
            <div class="text-center mt-4 pt-3 border-top">
                <p class="fw-bold mb-3">
                    Aidez la communauté : laissez un avis sur votre expérience avec <?php echo e($partner->name); ?>

                </p>
                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#reviewModal">
                    <i class="bi bi-star-fill me-2"></i> Laisser un avis
                </button>
            </div>
        <?php elseif($hasLeftReview): ?>
            <div class="text-center mt-4 pt-3 border-top">
                <span class="badge bg-success p-3 fs-6">
                    <i class="bi bi-check-lg me-2"></i> Votre avis a été enregistré !
                </span>
            </div>
        <?php endif; ?>
        

    
    <?php elseif($latestAppointment?->status === 'accepted'): ?>
     <div class="container my-5">
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body text-center py-5">

            <h4 class="text-success mb-4">
                <i class="bi bi-shield-check fs-1"></i><br>
                Rendez-vous confirmé !
            </h4>

            <p class="lead text-muted mb-5">
                <?php echo e($date->format('d/m/Y')); ?> à <?php echo e($date->format('H\\hi')); ?>

            </p>

            
            <div class="bg-white p-4 rounded shadow-sm d-inline-block mb-4">
                <h5 class="text-primary mb-3">Code de validation</h5>
                <div class="fs-1 fw-bold text-primary letter-spacing-3">
                    <?php echo e(strtoupper($shipping->validation_code ?? 'ABC123XY')); ?>

                </div>
                <small class="text-muted d-block mt-2">
                    Montrez ce code au vendeur lors de la remise
                </small>
            </div>

            
<?php
    $codePourQr = $shipping->validation_code ?? 'ERREUR-CODE';
?>

<div class="text-center">
    
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=<?php echo e(route('handover.validate-by-qr', [
            'shipping' => $shipping->id,
            'code'     => $codePourQr 
        ])); ?>" 
    alt="QR Code de validation" 
    class="img-fluid rounded shadow mb-3">
    
    <p class="text-muted">Scannez avec votre téléphone pour valider</p>
</div>

        <form method="POST" action="<?php echo e(route('handover.confirm-delivery', $shipping->id)); ?>" class="text-center">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-success btn-lg px-5">
                <i class="bi bi-hand-thumbs-up-fill me-2"></i>
                J’ai bien reçu l’article
            </button>
        </form>

        <small class="d-block text-center text-muted mt-3">
            Cliquez une fois la remise effectuée pour clôturer la vente
        </small>

    
    <?php elseif($latestAppointment): ?>
        <?php if($iAmTheLastProposer): ?>
            <div class="alert alert-warning text-center p-4 rounded-3">
                <i class="bi bi-clock fs-1"></i>
                <h5 class="mt-2">Vous avez proposé :</h5>
                <p class="fs-4 fw-bold">
                    <?php echo e($date->format('d/m/Y')); ?> à <?php echo e($date->format('H\hi')); ?>

                </p>
                <p class="mb-0 text-muted">
                    En attente de la réponse <?php echo e($isSeller ? "de l’acheteur" : "du vendeur"); ?>…
                </p>
            </div>

            <div class="text-center mt-4">
                <button type="button" class="btn btn-outline-primary btn-lg"
                        onclick="document.getElementById('modify-my-proposal').classList.toggle('d-none')">
                    Modifier ma proposition
                </button>
            </div>

            <div id="modify-my-proposal" class="mt-4 p-4 border rounded bg-white d-none">
                <form method="POST" action="<?php echo e(route('handover.decline.propose', $latestAppointment->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label>Date</label>
                            <input type="date" name="appointment_date" class="form-control" required
                                   min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>"
                                   value="<?php echo e($date->format('Y-m-d')); ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Heure</label>
                            <input type="time" name="appointment_time" class="form-control" required
                                   value="<?php echo e($date->format('H:i')); ?>">
                        </div>
                    </div>
                    <textarea name="rejection_reason" class="form-control" rows="2"
                              placeholder="Motif du changement (facultatif)"></textarea>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-warning btn-lg">
                            Envoyer la nouvelle date
                        </button>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <div class="alert alert-info text-center p-4 border-start border-primary border-5">
                <i class="bi bi-calendar-plus fs-1"></i>
                <h5 class="mt-3">
                    <?php echo e($isSeller ? 'L’acheteur' : 'Le vendeur'); ?> propose :
                </h5>
                <p class="fs-4 fw-bold text-primary">
                    <?php echo e($date->format('d/m/Y')); ?> à <?php echo e($date->format('H\hi')); ?>

                </p>

                <?php if($latestAppointment->rejection_reason): ?>
                    <div class="alert alert-light small mt-3 p-2">
                        <strong>Motif :</strong> <?php echo e($latestAppointment->rejection_reason); ?>

                    </div>
                <?php endif; ?>
            </div>

            <div class="d-flex flex-column flex-md-row gap-3 mt-3">
              <form method="POST" 
      action="<?php echo e(route('handover.accept', $latestAppointment->id)); ?>" 
      class="flex-fill" 
      id="accept-handover-form">
    <?php echo csrf_field(); ?>
                 <button type="submit" class="btn btn-success btn-lg w-100 position-relative">
        <span class="btn-text">Accepter ce créneau</span>
        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
    </button>
                </form>

                <button type="button" class="btn btn-warning btn-lg flex-fill"
                        onclick="document.getElementById('counter-proposal').classList.toggle('d-none')">
                    Proposer une autre date
                </button>
            </div>

            <div id="counter-proposal" class="mt-4 p-4 border rounded bg-white d-none">
                <form method="POST" action="<?php echo e(route('handover.decline.propose', $latestAppointment->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label>Nouvelle date</label>
                            <input type="date" name="appointment_date" class="form-control" required
                                   min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>">
                        </div>
                        <div class="col-md-6">
                            <label>Heure</label>
                            <input type="time" name="appointment_time" class="form-control" required>
                        </div>
                    </div>
                    <textarea name="rejection_reason" class="form-control" rows="2"
                              placeholder="Motif de la contre-proposition (facultatif)"></textarea>
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-warning btn-lg">
                            Envoyer ma contre-proposition
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

    
    <?php else: ?>
        <div class="text-center py-4 text-muted">
            <i class="bi bi-calendar-x fs-1"></i>
            <p class="mt-3 mb-4">Aucun créneau proposé pour le moment</p>
        </div>

        <a href="<?php echo e(route('shipping.schedule.form', $shipping->id)); ?>" class="btn btn-success btn-lg w-100">
            Proposer un rendez-vous
        </a>
    <?php endif; ?>
</div>

<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?php echo e(route('avis.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewModalLabel">
                        Noter votre transaction avec <?php echo e($partner->name ?? 'cet utilisateur'); ?>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Comment évaluez-vous votre expérience d'échange/de vente avec <?php echo e($partner->name ?? 'votre partenaire'); ?> ?
                    </p>
                    
                    
                    <input type="hidden" name="article_id" value="<?php echo e($article->id); ?>">
                    
                    <input type="hidden" name="user_id" value="<?php echo e($partner->id ?? ''); ?>"> 
                    <input type="hidden" name="transaction_id" value="<?php echo e($transactionId); ?>">
                    <div class="mb-4 text-center">

                        <label for="note" class="form-label d-block fw-bold">Note (1 à 5 étoiles)</label>
                        <div id="note-stars" class="d-inline-flex gap-1 fs-3">
                            <?php for($i = 5; $i >= 1; $i--): ?>
                                <i class="bi bi-star-fill text-muted review-star" data-rating="<?php echo e($i); ?>" style="cursor: pointer;"></i>
                            <?php endfor; ?>
                            <input type="hidden" name="note" id="review-note" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Commentaire (facultatif)</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" maxlength="1000"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" id="submitReviewBtn" disabled>
                        Envoyer l'avis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
.letter-spacing-3 {
    letter-spacing: 8px;
    font-family: 'Courier New', monospace;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const starsContainer = document.getElementById('note-stars');
        const stars = starsContainer ? starsContainer.querySelectorAll('.review-star') : [];
        const noteInput = document.getElementById('review-note');
        const submitBtn = document.getElementById('submitReviewBtn');

        stars.forEach(star => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                noteInput.value = rating;
                submitBtn.disabled = false; // Activer le bouton
                updateStars(rating);
            });
            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                updateStars(rating, true);
            });
            star.addEventListener('mouseout', function() {
                const currentRating = noteInput.value ? parseInt(noteInput.value) : 0;
                updateStars(currentRating);
            });
        });

        function updateStars(rating, isHover = false) {
            stars.forEach(star => {
                const starRating = parseInt(star.getAttribute('data-rating'));
                if (starRating <= rating) {
                    star.classList.remove('text-muted', 'text-warning');
                    star.classList.add('text-warning');
                } else {
                    star.classList.remove('text-warning');
                    star.classList.add('text-muted');
                }
            });
        }
    });
   
document.getElementById('accept-handover-form')?.addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const button = form.querySelector('button[type="submit"]');
    const btnText = button.querySelector('.btn-text');
    const spinner = button.querySelector('.spinner-border');

    // Désactiver + spinner
    button.disabled = true;
    btnText.classList.add('d-none');
    spinner.classList.remove('d-none');

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: new FormData(form)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Toast ou SweetAlert2 (tu peux choisir)
            const toast = document.createElement('div');
            toast.className = 'position-fixed top-0 end-0 p-3 z-index-9999';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show shadow-lg border-0">
                    <strong>Parfait !</strong> ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
            document.body.appendChild(toast);

            // Redirection douce après 1.5s
            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 1500);
        } else {
            alert(data.message || 'Une erreur est survenue');
            button.disabled = false;
            btnText.classList.remove('d-none');
            spinner.classList.add('d-none');
        }
    })
    .catch(() => {
        alert('Erreur réseau. Réessayez.');
        button.disabled = false;
        btnText.classList.remove('d-none');
        spinner.classList.add('d-none');
    });
});

</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/handover_actions.blade.php ENDPATH**/ ?>