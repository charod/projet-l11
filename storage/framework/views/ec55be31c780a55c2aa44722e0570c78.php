<?php
    // Logique de récupération des offres
    $acceptedOffers = $article->offers()
        ->where('is_accepted', true)
        ->where(function ($query) {
            $query->whereDoesntHave('transaction')
                  ->orWhereHas('transaction', fn($q) => $q->where('status', '!=', 'paid'));
        })
        ->with('user')
        ->latest('accepted_at')
        ->get();
        
    $pendingOffers = $article->offers()
        ->where('is_accepted', false)
        ->where('is_rejected', false)
        ->whereNull('expired_at')
        ->with('user')
        ->get();
?>

<div class="container-fluid px-0">
    
    <?php if($pendingOffers->isNotEmpty()): ?>
        <div class="border rounded-4 p-4 bg-info bg-opacity-10 mb-4 shadow-sm">
            <h5 class="text-info mb-4 fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-hourglass-split fs-4"></i>
                Offres reçues – Réponse attendue (<?php echo e($pendingOffers->count()); ?>)
            </h5>
            <div class="row g-3">
                <?php $__currentLoopData = $pendingOffers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $expiredAt = \Carbon\Carbon::parse($offer->expired_at);
                        $isExpired = now()->greaterThan($expiredAt);
                        $remaining = $isExpired ? 'Expirée' : now()->diffForHumans($expiredAt, \Carbon\CarbonInterface::DIFF_ABSOLUTE);
                    ?>
                    <div class="col-12">
                        <div class="bg-white rounded-4 shadow-sm p-3 border-start border-info border-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?php echo e($offer->user->avatar ?? asset('images/default-avatar.png')); ?>" class="rounded-circle" style="width:45px;height:45px;object-fit:cover;">
                                    <div>
                                        <span class="fw-bold"><?php echo e($offer->user->name); ?></span> propose 
                                        <span class="text-success fw-bold"><?php echo e(number_format($offer->amount, 0, ',', ' ')); ?> €</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge <?php echo e($isExpired ? 'bg-danger' : 'bg-info'); ?> px-3 py-2">
                                        <i class="bi bi-clock me-1"></i> 
                                        <?php echo e($isExpired ? 'Délai dépassé' : 'Expire dans ' . $remaining); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($acceptedOffers->isNotEmpty()): ?>
        <div class="border rounded-4 p-4 bg-warning bg-opacity-10 mt-4 shadow-sm">
            <h5 class="text-warning mb-4 fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-clock-history fs-4"></i>
                Offres acceptées – En attente de paiement (<?php echo e($acceptedOffers->count()); ?>)
            </h5>

            <div class="row g-3">
                <?php $__currentLoopData = $acceptedOffers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $acceptedAt = \Carbon\Carbon::parse($offer->accepted_at);
                        // On définit les échéances
                        $reservedUntil = $acceptedAt->copy()->addHour(); 
                        $expiresAt = $acceptedAt->copy()->addHours(48);

                        $isPriorityActive = now()->lessThan($reservedUntil);
                        $isExpired = now()->greaterThan($expiresAt);
                        $canRelance = now()->greaterThan($acceptedAt->copy()->addHours(24)) && !$isExpired;
                    ?>

                    <div class="col-12">
                        <div class="bg-white rounded-4 shadow-sm p-4 transition-all <?php echo e($isPriorityActive ? 'border-start border-primary border-4' : ''); ?>" id="card-<?php echo e($offer->id); ?>">
                            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-4">

                                
                                <div class="d-flex align-items-center gap-3 flex-grow-1">
                                    <img src="<?php echo e($offer->user->avatar ?? asset('images/default-avatar.png')); ?>"
                                         class="rounded-circle object-fit-cover shadow-sm"
                                         style="width:60px;height:60px;">
                                    <div>
                                        <strong class="fs-5"><?php echo e($offer->user->name); ?></strong>
                                        <div class="fs-3 fw-bold text-success mt-1">
                                            <?php echo e(number_format($offer->amount, 0, ',', ' ')); ?> €
                                        </div>
                                        <small class="text-muted">Acceptée le <?php echo e($acceptedAt->format('d/m/Y à H:i')); ?></small>
                                    </div>
                                </div>

                                
                                <div class="text-md-end" style="min-width: 280px;">
                                    <div id="status-badge-<?php echo e($offer->id); ?>">
                                        <?php if($isPriorityActive): ?>
                                            <span class="badge bg-primary fs-6 px-3 py-2 mb-2 animate__animated animate__pulse animate__infinite">
                                                <i class="bi bi-shield-lock-fill me-1"></i> RÉSERVÉ EXCLUSIVEMENT
                                            </span>
                                        <?php elseif($isExpired): ?>
                                            <span class="badge bg-danger fs-6 px-3 py-2 mb-2">OFFRE EXPIRÉE</span>
                                        <?php else: ?>
                                            <span class="badge bg-dark fs-6 px-3 py-2 mb-2">
                                                <i class="bi bi-unlock-fill me-1"></i> VENTE LIBRE
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="fw-bold fs-4 mb-1" id="timer-<?php echo e($offer->id); ?>" 
                                         data-reserved="<?php echo e($reservedUntil->toIso8601String()); ?>" 
                                         data-expires="<?php echo e($expiresAt->toIso8601String()); ?>">
                                        
                                    </div>

                                    <div class="small fw-medium mb-3" id="msg-<?php echo e($offer->id); ?>">
                                        <?php if($isPriorityActive): ?>
                                            <span class="text-primary">Priorité exclusive en cours</span>
                                        <?php elseif(!$isExpired): ?>
                                            <span class="text-muted">L'article est de nouveau visible par tous</span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if($canRelance): ?>
                                        <form method="POST" action="<?php echo e(route('offers.relance', $offer->id)); ?>" onsubmit="event.preventDefault(); relancerOffre(this, <?php echo e($offer->id); ?>)">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-outline-primary btn-sm px-4 rounded-pill">
                                                <i class="bi bi-bell me-1"></i> Relancer l'acheteur
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const timerElements = document.querySelectorAll('[id^="timer-"]');

    function updateCounters() {
        const now = new Date().getTime();

        timerElements.forEach(el => {
            const id = el.id.split('-')[1];
            const reservedDate = new Date(el.dataset.reserved).getTime();
            const expiresDate = new Date(el.dataset.expires).getTime();
            
            const badgeBox = document.getElementById(`status-badge-${id}`);
            const msgBox = document.getElementById(`msg-${id}`);
            const cardBox = document.getElementById(`card-${id}`);

            let diffReserved = Math.floor((reservedDate - now) / 1000);
            let diffTotal = Math.floor((expiresDate - now) / 1000);

            if (diffReserved > 0) {
                // PHASE PRIORITÉ : on affiche le temps avant la fin de l'exclusivité
                el.innerHTML = format(diffReserved);
                el.className = "fw-bold fs-4 mb-1 text-primary";
            } else if (diffTotal > 0) {
                // PHASE VENTE LIBRE : on affiche le temps avant l'expiration totale
                el.innerHTML = format(diffTotal);
                el.className = "fw-bold fs-4 mb-1 text-dark";
                
                // Mise à jour visuelle si on vient de basculer
                if (badgeBox.querySelector('.bg-primary')) {
                    badgeBox.innerHTML = '<span class="badge bg-dark fs-6 px-3 py-2 mb-2 animate__animated animate__fadeIn"><i class="bi bi-unlock-fill me-1"></i> VENTE LIBRE</span>';
                    msgBox.innerHTML = '<span class="text-muted animate__animated animate__fadeIn">L\'article est de nouveau visible par tous</span>';
                    cardBox.classList.remove('border-start', 'border-primary', 'border-4');
                }
            } else {
                // EXPIRÉ
                el.innerHTML = "00h 00m 00s";
                el.className = "fw-bold fs-4 mb-1 text-danger";
                badgeBox.innerHTML = '<span class="badge bg-danger fs-6 px-3 py-2 mb-2">OFFRE EXPIRÉE</span>';
                msgBox.innerHTML = '<span class="text-danger">Délai de paiement dépassé</span>';
            }
        });
    }

    function format(s) {
        const h = String(Math.floor(s / 3600)).padStart(2, '0');
        const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
        const s_ = String(Math.floor(s % 60)).padStart(2, '0');
        return h + "h " + m + "m " + s_ + "s";
    }

    // Lancement immédiat puis toutes les secondes
    updateCounters();
    setInterval(updateCounters, 1000);
});

function relancerOffre(form, id) {
    const btn = form.querySelector('button');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            btn.className = "btn btn-success btn-sm px-4 rounded-pill disabled";
            btn.innerHTML = '<i class="bi bi-check-circle"></i> Relancé';
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = 'Erreur';
    });
}
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/seller_accepted_offer_pending_payment.blade.php ENDPATH**/ ?>