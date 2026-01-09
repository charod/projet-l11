<?php
    $acceptedAt = \Carbon\Carbon::parse($userOffer->accepted_at);
    $reservedUntil = \Carbon\Carbon::parse($userOffer->reserved_until); 
    $expiresAt = \Carbon\Carbon::parse($userOffer->expires_at); 

    $isPriorityActive = now()->lessThan($reservedUntil);
    $secondsLeftOffer = now()->diffInSeconds($expiresAt, false);
    $isUrgent = $secondsLeftOffer < 3600 && $secondsLeftOffer > 0;
?>

<div class="container my-5">
    <div class="card border-0 shadow-xl rounded-4 overflow-hidden">

        
        <div id="state-banner">
            <?php if($isPriorityActive): ?>
                <div class="bg-primary text-white text-center py-3 animate__animated animate__pulse animate__infinite">
                    <i class="bi bi-shield-lock-fill"></i>
                    <strong>PRIORITÉ EXCLUSIVE : L'article est bloqué pour vous seul !</strong>
                </div>
            <?php elseif($isUrgent): ?>
                <div class="bg-danger text-white text-center py-3 animate__animated animate__flash animate__infinite animate__slower">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>OFFRE BIENTÔT EXPIRÉE : D'autres acheteurs peuvent commander !</strong>
                </div>
            <?php else: ?>
                <div class="bg-warning text-dark text-center py-3">
                    <i class="bi bi-unlock-fill"></i>
                    L'exclusivité est terminée : <strong>L'article est de nouveau visible par tous.</strong>
                </div>
            <?php endif; ?>
        </div>

        <div class="card-header <?php echo e($isUrgent ? 'bg-danger' : ($isPriorityActive ? 'bg-primary' : 'bg-success')); ?> text-white text-center py-5 transition-all" id="main-header">
            <i class="bi bi-gift fs-1 mb-3"></i>
            <h2 class="mb-0">Félicitations ! Votre offre a été acceptée</h2>
        </div>

        <div class="card-body text-center py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
            <div class="mb-4">
                <p class="display-4 fw-bold text-success mb-2">
                    <?php echo e(number_format($userOffer->amount, 0, ',', ' ')); ?> €
                </p>
                <p class="lead text-dark">
                    Article : <strong><?php echo e($article->name); ?></strong>
                </p>
            </div>

            
            <div id="timer-container" class="my-5 p-4 bg-white rounded-4 shadow-sm border mx-auto transition-all" style="max-width: 500px;">
                <h6 class="text-uppercase text-muted fw-bold mb-3" id="timer-label">
                    <?php echo e($isPriorityActive ? 'Fin de votre priorité exclusive :' : 'Votre offre expire dans :'); ?>

                </h6>
                
                <div class="display-5 fw-bold transition-all" id="main-timer"
                     data-reserved="<?php echo e($reservedUntil->toIso8601String()); ?>"
                     data-expires="<?php echo e($expiresAt->toIso8601String()); ?>">
                    --h --m --s
                </div>

                <div class="mt-3" id="timer-instruction">
                    <?php if($isPriorityActive): ?>
                        <span class="text-primary small"><i class="bi bi-info-circle"></i> Après ce délai, un autre acheteur peut l'acheter.</span>
                    <?php else: ?>
                        <span class="text-danger small"><i class="bi bi-lightning-fill"></i> Dépêchez-vous, l'article est en vente libre !</span>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="d-grid col-lg-6 mx-auto">
                <a href="<?php echo e(route('payment.form', ['offer_id' => $userOffer->id, 'article_id' => $article->id])); ?>"
                   class="btn btn-success btn-lg rounded-pill shadow-lg py-4 fs-4 fw-bold position-relative overflow-hidden">
                    <i class="bi bi-lock-fill me-2"></i>
                    SÉCURISER MON ACHAT
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger pulse">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const timerEl = document.getElementById('main-timer');
    const timerContainer = document.getElementById('timer-container');
    const bannerEl = document.getElementById('state-banner');
    const headerEl = document.getElementById('main-header');
    const labelEl = document.getElementById('timer-label');
    const instructionEl = document.getElementById('timer-instruction');

    const reservedUntil = new Date(timerEl.dataset.reserved).getTime();
    const expiresAt = new Date(timerEl.dataset.expires).getTime();

    function update() {
        const now = new Date().getTime();
        let diffPriority = Math.floor((reservedUntil - now) / 1000);
        let diffTotal = Math.floor((expiresAt - now) / 1000);

        if (diffPriority > 0) {
            // --- MODE PRIORITÉ (Bleu) ---
            timerEl.innerHTML = formatTime(diffPriority);
            timerEl.className = "display-5 fw-bold text-primary";
        } else if (diffTotal > 0) {
            // --- MODE VENTE LIBRE ---
            timerEl.innerHTML = formatTime(diffTotal);
            
            // Mise à jour si on vient de basculer de Priorité à Libre
            if (labelEl.innerText.includes('priorité')) {
                labelEl.innerText = "Votre offre expire dans :";
                headerEl.classList.replace('bg-primary', 'bg-success');
                bannerEl.innerHTML = `
                    <div class="bg-warning text-dark text-center py-3 animate__animated animate__fadeIn">
                        <i class="bi bi-unlock-fill"></i>
                        L'exclusivité est terminée : <strong>L'article est de nouveau visible par tous.</strong>
                    </div>`;
            }

            // GESTION DES COULEURS D'URGENCE
            if (diffTotal <= 900) { 
                // Moins de 15mn : Rouge + Animation Flash rapide
                timerEl.className = "display-5 fw-bold text-danger animate__animated animate__flash animate__infinite animate__fast";
                timerContainer.style.borderColor = "#dc3545";
                instructionEl.innerHTML = '<span class="text-danger fw-bold small"><i class="bi bi-alarm-fill"></i> ACTION REQUISE : Expire dans moins de 15mn !</span>';
            } else if (diffTotal <= 1800) { 
                // Entre 15mn et 30mn : Jaune / Orange
                timerEl.className = "display-5 fw-bold text-warning";
                timerContainer.style.borderColor = "#ffc107";
                instructionEl.innerHTML = '<span class="text-warning fw-bold small"><i class="bi bi-lightning-fill"></i> Attention, fin de l\'offre imminente.</span>';
            } else {
                // Plus de 30mn : Vert (Success) ou Rouge standard selon ton choix
                timerEl.className = "display-5 fw-bold text-danger";
                timerContainer.style.borderColor = "#dee2e6";
            }

            // Mode Urgent global (> 1h) pour le header
            if (diffTotal < 3600 && !headerEl.classList.contains('bg-danger')) {
                headerEl.classList.replace('bg-success', 'bg-danger');
                bannerEl.innerHTML = `
                    <div class="bg-danger text-white text-center py-3 animate__animated animate__flash animate__infinite">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <strong>OFFRE EXPIRERA BIENTÔT !</strong>
                    </div>`;
            }
        } else {
            // --- EXPIRÉ ---
            timerEl.innerHTML = "OFFRE EXPIRÉE";
            timerEl.className = "display-5 fw-bold text-muted";
            bannerEl.innerHTML = '<div class="bg-dark text-white text-center py-3">Cette offre n\'est plus valide.</div>';
            headerEl.className = "card-header bg-secondary text-white text-center py-5";
        }
    }

    function formatTime(s) {
        const h = String(Math.floor(s / 3600)).padStart(2, '0');
        const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
        const s_ = String(Math.floor(s % 60)).padStart(2, '0');
        return `${h}h ${m}m ${s_}s`;
    }

    setInterval(update, 1000);
    update();
});
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/buyer_offer_accepted_unpaid.blade.php ENDPATH**/ ?>