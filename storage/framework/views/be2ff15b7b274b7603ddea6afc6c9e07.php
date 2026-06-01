<?php
    $acceptedAt = \Carbon\Carbon::parse($userOffer->accepted_at);
    $reservedUntil = \Carbon\Carbon::parse($userOffer->reserved_until);
    $expiresAt = \Carbon\Carbon::parse($userOffer->expires_at);

    $isPriorityActive = now()->lessThan($reservedUntil);
    $secondsLeftOffer = now()->diffInSeconds($expiresAt, false);
    $isUrgent = $secondsLeftOffer < 3600 && $secondsLeftOffer > 0;
    $isExpired = $secondsLeftOffer <= 0;
?>

<div id="buyer-offer-wrapper" class="chat-system-wrap">
    <?php if($isExpired): ?>
        <div class="chat-system-bubble danger">
            <div class="chat-system-headline">
                <i class="bi bi-x-circle"></i>
                <span>Votre offre a expiré</span>
            </div>

            <div class="chat-system-text">
                L’offre acceptée pour <strong><?php echo e($article->name); ?></strong> n’est plus valide.
            </div>

            <div class="chat-system-actions">
                <a href="<?php echo e(route('payment.direct', $article)); ?>" class="chat-system-btn buy">
                    <i class="bi bi-bag-check me-1"></i>
                    Acheter maintenant
                </a>

                <button type="button"
                        class="chat-system-btn offer"
                        data-bs-toggle="modal"
                        data-bs-target="#offerModal">
                    <i class="bi bi-tag me-1"></i>
                    Faire une offre
                </button>
            </div>
        </div>
    <?php else: ?>
        <div class="chat-system-bubble success" id="buyer-offer-bubble">
            <div class="chat-system-headline">
                <i class="bi bi-check2-circle"></i>
                <span>Votre offre a été acceptée</span>
            </div>

            <div class="chat-system-row">
                <div class="chat-system-main">
                    
                    <div class="chat-system-sub">
                 le <?php echo e($acceptedAt->format('d/m à H:i')); ?>

                    </div>
                </div>

                <div class="chat-system-price">
                    <?php echo e(number_format($userOffer->amount, 0, ',', ' ')); ?> €
                </div>
            </div>

            <div class="chat-system-meta">
                <span id="buyer-offer-badge">
                    <?php if($isPriorityActive): ?>
                        <span class="chat-system-chip primary">Réservée pour vous</span>
                    <?php elseif($isUrgent): ?>
                        <span class="chat-system-chip danger">Bientôt expirée</span>
                    <?php else: ?>
                        <span class="chat-system-chip warning">Vente libre</span>
                    <?php endif; ?>
                </span>

                <span class="chat-system-dot">•</span>

                <span class="chat-system-timer"
                      id="buyer-offer-timer"
                      data-reserved="<?php echo e($reservedUntil->toIso8601String()); ?>"
                      data-expires="<?php echo e($expiresAt->toIso8601String()); ?>">
                    --h --m --s
                </span>
            </div>

            <div class="chat-system-text" id="buyer-offer-note">
                <?php if($isPriorityActive): ?>
                    Priorité exclusive en cours.
                <?php elseif($isUrgent): ?>
                    Finalisez le paiement rapidement.
                <?php else: ?>
                    L’article est de nouveau visible par tous.
                <?php endif; ?>
            </div>

            <div class="chat-system-actions">
             <a href="<?php echo e(route('payment.form', ['offer_id' => $userOffer->id])); ?>"
   class="chat-system-btn pay">
    <i class="bi bi-lock-fill me-1"></i>
    Payer maintenant
</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.chat-system-wrap{
    width:100%;
    margin:8px 0;
}

.chat-system-bubble{
    border-radius:18px;
    padding:12px;
    border:1px solid #e5e7eb;
    background:#f8fafc;
}

.chat-system-bubble.success{
    background:#f8fafc;
}

.chat-system-bubble.danger{
    background:#fffafa;
    border-color:#fecaca;
}

.chat-system-headline{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:.82rem;
    font-weight:900;
    margin-bottom:8px;
}

.chat-system-bubble.success .chat-system-headline{
    color:#15803d;
}

.chat-system-bubble.danger .chat-system-headline{
    color:#b91c1c;
}

.chat-system-row{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:10px;
}

.chat-system-main{
    flex:1;
    min-width:0;
}

.chat-system-title{
    font-size:.86rem;
    font-weight:800;
    color:#111827;
    line-height:1.25;
}

.chat-system-sub{
    font-size:.73rem;
    color:#6b7280;
    margin-top:2px;
}

.chat-system-price{
    font-size:.92rem;
    font-weight:900;
    color:#16a34a;
    white-space:nowrap;
    flex-shrink:0;
}

.chat-system-meta{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:6px;
    margin-top:8px;
    font-size:.72rem;
}

.chat-system-chip{
    display:inline-flex;
    align-items:center;
    padding:4px 8px;
    border-radius:999px;
    font-size:.67rem;
    font-weight:800;
    line-height:1;
}

.chat-system-chip.primary{
    background:#dbeafe;
    color:#1d4ed8;
}

.chat-system-chip.warning{
    background:#fff7ed;
    color:#b45309;
}

.chat-system-chip.danger{
    background:#fee2e2;
    color:#b91c1c;
}

.chat-system-dot{
    color:#cbd5e1;
}

.chat-system-timer{
    font-size:.72rem;
    font-weight:800;
    color:#111827;
}

.chat-system-text{
    margin-top:8px;
    font-size:.72rem;
    color:#64748b;
    line-height:1.3;
}

.chat-system-actions{
    margin-top:10px;
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}

.chat-system-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border:none;
    text-decoration:none;
    border-radius:999px;
    padding:8px 12px;
    font-size:.76rem;
    font-weight:800;
    line-height:1;
}

.chat-system-btn.pay,
.chat-system-btn.buy{
    background:#16a34a;
    color:#fff;
}

.chat-system-btn.pay:hover,
.chat-system-btn.buy:hover{
    background:#15803d;
    color:#fff;
}

.chat-system-btn.offer{
    background:#fff;
    color:#2563eb;
    border:1px solid #bfdbfe;
}

.chat-system-btn.offer:hover{
    background:#eff6ff;
    color:#1d4ed8;
}

@media (max-width:768px){
    .chat-system-actions{
        flex-direction:column;
    }

    .chat-system-btn{
        width:100%;
    }

    .chat-system-price{
        font-size:.84rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const timerEl = document.getElementById('buyer-offer-timer');
    const badgeEl = document.getElementById('buyer-offer-badge');
    const noteEl = document.getElementById('buyer-offer-note');
    const wrapperEl = document.getElementById('buyer-offer-wrapper');

    if (!timerEl) return;

    const reservedUntil = new Date(timerEl.dataset.reserved).getTime();
    const expiresAt = new Date(timerEl.dataset.expires).getTime();

    function formatTime(s) {
        const h = String(Math.floor(s / 3600)).padStart(2, '0');
        const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
        const sec = String(Math.floor(s % 60)).padStart(2, '0');
        return `${h}h ${m}m ${sec}s`;
    }

    function expiredHtml() {
        return `
            <div class="chat-system-bubble danger">
                <div class="chat-system-headline">
                    <i class="bi bi-x-circle"></i>
                    <span>Votre offre a expiré</span>
                </div>

                <div class="chat-system-text">
                    L’offre acceptée pour <strong><?php echo e(addslashes($article->name)); ?></strong> n’est plus valide.
                </div>

                <div class="chat-system-actions">
                    <a href="<?php echo e(route('payment.direct', $article)); ?>" class="chat-system-btn buy">
                        <i class="bi bi-bag-check me-1"></i>
                        Acheter maintenant
                    </a>

                    <button type="button"
                            class="chat-system-btn offer"
                            data-bs-toggle="modal"
                            data-bs-target="#offerModal">
                        <i class="bi bi-tag me-1"></i>
                        Faire une offre
                    </button>
                </div>
            </div>
        `;
    }

    function updateBuyerOfferTimer() {
        const now = new Date().getTime();
        const diffPriority = Math.floor((reservedUntil - now) / 1000);
        const diffTotal = Math.floor((expiresAt - now) / 1000);

        if (diffPriority > 0) {
            timerEl.textContent = formatTime(diffPriority);
            badgeEl.innerHTML = `<span class="chat-system-chip primary">Réservée pendant</span>`;
           noteEl.textContent = 'Exclusivité 1h. Vous pouvez payer pendant 48h.';
            return;
        }

        if (diffTotal > 0) {
            timerEl.textContent = formatTime(diffTotal);

            if (diffTotal <= 3600) {
                badgeEl.innerHTML = `<span class="chat-system-chip danger">Bientôt expirée</span>`;
                noteEl.textContent = 'Finalisez le paiement rapidement.';
            } else {
                badgeEl.innerHTML = `<span class="chat-system-chip warning">Vente libre</span>`;
                noteEl.textContent = 'Votre offre reste payable, mais l’article est de nouveau visible par tous.';
            }
            return;
        }

        wrapperEl.innerHTML = expiredHtml();
    }

    updateBuyerOfferTimer();
    setInterval(updateBuyerOfferTimer, 1000);
});
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/buyer_offer_accepted_unpaid.blade.php ENDPATH**/ ?>