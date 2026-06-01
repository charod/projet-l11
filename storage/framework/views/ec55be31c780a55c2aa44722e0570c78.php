<?php
    $latestOffer = $article->offers()
        ->latest()
        ->first();

    $offerState = null;
    $acceptedAt = null;
    $reservedUntil = null;
    $expiresAt = null;
    $isPriorityActive = false;
    $isAcceptedExpired = false;

    if ($latestOffer) {
        if ($latestOffer->is_rejected || $latestOffer->status === 'rejected' || $latestOffer->status === 'canceled') {
            $offerState = 'rejected';
        } elseif ($latestOffer->is_accepted) {
            $acceptedAt = \Carbon\Carbon::parse($latestOffer->accepted_at ?? $latestOffer->updated_at);
            $reservedUntil = $latestOffer->reserved_until
                ? \Carbon\Carbon::parse($latestOffer->reserved_until)
                : $acceptedAt->copy()->addHour();

            $expiresAt = $latestOffer->expires_at
                ? \Carbon\Carbon::parse($latestOffer->expires_at)
                : $acceptedAt->copy()->addHours(48);

            $isPriorityActive = now()->lessThan($reservedUntil);
            $isAcceptedExpired = now()->greaterThan($expiresAt);

            $offerState = $isAcceptedExpired ? 'expired' : 'accepted';
        } else {
            $pendingExpiresAt = $latestOffer->expired_at
                ? \Carbon\Carbon::parse($latestOffer->expired_at)
                : null;

            $offerState = ($pendingExpiresAt && now()->greaterThan($pendingExpiresAt))
                ? 'expired'
                : 'pending';
        }
    }
?>

<?php if($latestOffer): ?>
<div class="chat-system-stack">
    <div class="chat-system-block">
        <div class="chat-system-head">
            <span class="chat-system-title <?php echo e(in_array($offerState, ['accepted','expired']) ? 'warning' : ''); ?>">
                <?php if($offerState === 'pending'): ?>
                    <i class="bi bi-hourglass-split me-2"></i>Dernière offre reçue
                <?php elseif($offerState === 'accepted'): ?>
                    <i class="bi bi-clock-history me-2"></i>Offre acceptée
                <?php elseif($offerState === 'rejected'): ?>
                    <i class="bi bi-x-circle me-2"></i>Offre refusée
                <?php else: ?>
                    <i class="bi bi-exclamation-circle me-2"></i>Offre expirée
                <?php endif; ?>
            </span>

            <span class="chat-system-counter <?php echo e(in_array($offerState, ['accepted','expired']) ? 'warning' : ''); ?>">1</span>
        </div>

        <div class="chat-system-list">
            <div class="chat-system-item <?php echo e($offerState); ?>" id="offer-item-<?php echo e($latestOffer->id); ?>">
                <div class="chat-system-item-main">
                    <div class="chat-system-item-title"><?php echo e($article->name); ?></div>

                    <div class="chat-system-item-sub">
                        <?php if($offerState === 'pending'): ?>
                            En attente de votre réponse
                        <?php elseif($offerState === 'accepted'): ?>
                            Acceptée le <?php echo e($acceptedAt->format('d/m à H:i')); ?>

                        <?php elseif($offerState === 'rejected'): ?>
                            Cette offre a été refusée
                        <?php else: ?>
                            Cette offre n’est plus active
                        <?php endif; ?>
                    </div>

                    <?php if($offerState === 'pending'): ?>
                        <div class="chat-system-actions">
                            <form method="POST" action="<?php echo e(route('offers.accept', $latestOffer->id)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="chat-system-btn success">
                                    <i class="bi bi-check-lg me-1"></i>Accepter
                                </button>
                            </form>

                            <form method="POST" action="<?php echo e(route('offers.reject', $latestOffer->id)); ?>" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="chat-system-btn danger">
                                    <i class="bi bi-x-lg me-1"></i>Refuser
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <?php if($offerState === 'accepted'): ?>
                        <div class="chat-system-meta-row">
                            <span id="offer-badge-<?php echo e($latestOffer->id); ?>">
                                <?php if($isPriorityActive): ?>
                                    <span class="chat-system-chip primary">Réservée</span>
                                <?php else: ?>
                                    <span class="chat-system-chip dark">Vente libre</span>
                                <?php endif; ?>
                            </span>

                            <span class="chat-system-timer"
                                  id="offer-timer-<?php echo e($latestOffer->id); ?>"
                                  data-reserved="<?php echo e($reservedUntil->toIso8601String()); ?>"
                                  data-expires="<?php echo e($expiresAt->toIso8601String()); ?>">
                            </span>
                        </div>

                        <div class="chat-system-note" id="offer-msg-<?php echo e($latestOffer->id); ?>">
                            <?php echo e($isPriorityActive ? 'Priorité exclusive en cours' : 'Visible par tous'); ?>

                        </div>
                    <?php endif; ?>
                </div>

                <div class="chat-system-item-side">
                    <div class="chat-system-price">
                        <?php echo e(number_format($latestOffer->amount, 0, ',', ' ')); ?> €
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
    .chat-system-item.pending{
    background:#f8fafc;
}

.chat-system-item.accepted{
    background:#fffdfa;
}

.chat-system-item.rejected{
    background:#fef2f2;
}

.chat-system-item.expired{
    background:#f8fafc;
    opacity:.75;
}

.chat-system-btn.success{
    background:#ecfdf5;
    color:#047857;
}

.chat-system-btn.danger{
    background:#fef2f2;
    color:#b91c1c;
}
.chat-system-stack{
    display:flex;
    flex-direction:column;
    gap:10px;
    width:100%;
}

.chat-system-flash{
    display:flex;
    align-items:center;
    padding:10px 12px;
    border-radius:14px;
    font-size:.8rem;
    font-weight:800;
    line-height:1.2;
}

.chat-system-flash.danger{
    background:#fef2f2;
    color:#b91c1c;
    border:1px solid #fecaca;
}

.chat-system-block{
    background:#ffffff;
    border:1px solid #e5e7eb;
    border-radius:16px;
    padding:10px;
}

.chat-system-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    margin-bottom:8px;
}

.chat-system-title{
    font-size:.83rem;
    font-weight:900;
    color:#0f172a;
}

.chat-system-title.warning{
    color:#b45309;
}

.chat-system-counter{
    min-width:24px;
    height:24px;
    padding:0 8px;
    border-radius:999px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:#eff6ff;
    color:#2563eb;
    font-size:.72rem;
    font-weight:900;
}

.chat-system-counter.warning{
    background:#fff7ed;
    color:#b45309;
}

.chat-system-list{
    display:flex;
    flex-direction:column;
    gap:8px;
}

.chat-system-item{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:10px;
    background:#f8fafc;
    border:1px solid #e5e7eb;
    border-radius:14px;
    padding:10px;
}

.chat-system-item.accepted{
    background:#fffdfa;
}

.chat-system-item-main{
    flex:1;
    min-width:0;
}

.chat-system-item-side{
    flex-shrink:0;
}

.chat-system-item-title{
    font-size:.84rem;
    font-weight:800;
    color:#111827;
    line-height:1.25;
}

.chat-system-item-sub{
    font-size:.73rem;
    color:#6b7280;
    margin-top:2px;
    line-height:1.2;
}

.chat-system-price{
    font-size:.9rem;
    font-weight:900;
    color:#16a34a;
    white-space:nowrap;
}

.chat-system-meta-row{
    display:flex;
    align-items:center;
    gap:8px;
    flex-wrap:wrap;
    margin-top:8px;
}

.chat-system-chip{
    display:inline-flex;
    align-items:center;
    padding:5px 9px;
    border-radius:999px;
    font-size:.68rem;
    font-weight:800;
    line-height:1;
}

.chat-system-chip.primary{
    background:#dbeafe;
    color:#1d4ed8;
}

.chat-system-chip.dark{
    background:#e5e7eb;
    color:#111827;
}

.chat-system-timer{
    font-size:.72rem;
    font-weight:800;
    color:#111827;
}

.chat-system-note{
    font-size:.72rem;
    color:#64748b;
    margin-top:6px;
    line-height:1.2;
}

.chat-system-actions{
    margin-top:8px;
}

.chat-system-btn{
    border:none;
    background:#eff6ff;
    color:#2563eb;
    font-size:.74rem;
    font-weight:800;
    border-radius:999px;
    padding:7px 10px;
}

.chat-system-btn:hover{
    background:#dbeafe;
}

@media (max-width: 768px){
    .chat-system-item{
        gap:8px;
    }

    .chat-system-price{
        font-size:.84rem;
    }

    .chat-system-timer{
        font-size:.7rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const timerElements = document.querySelectorAll('[id^="offer-timer-"]');

    function formatSeconds(s) {
        const h = String(Math.floor(s / 3600)).padStart(2, '0');
        const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
        const sec = String(Math.floor(s % 60)).padStart(2, '0');
        return `${h}h ${m}m ${sec}s`;
    }

    function updateOfferTimers() {
        const now = new Date().getTime();

        timerElements.forEach(el => {
            const id = el.id.replace('offer-timer-', '');
            const reservedDate = new Date(el.dataset.reserved).getTime();
            const expiresDate = new Date(el.dataset.expires).getTime();

            const badgeBox = document.getElementById(`offer-badge-${id}`);
            const msgBox = document.getElementById(`offer-msg-${id}`);
            const itemBox = document.getElementById(`offer-item-${id}`);

            const diffReserved = Math.floor((reservedDate - now) / 1000);
            const diffTotal = Math.floor((expiresDate - now) / 1000);

            if (diffReserved > 0) {
                el.textContent = formatSeconds(diffReserved);
                badgeBox.innerHTML = `<span class="chat-system-chip primary">Réservée</span>`;
                msgBox.textContent = 'Priorité exclusive en cours';
                return;
            }

            if (diffTotal > 0) {
                el.textContent = formatSeconds(diffTotal);
                badgeBox.innerHTML = `<span class="chat-system-chip dark">Vente libre</span>`;
                msgBox.textContent = 'Achetable par tous';
                return;
            }

            if (itemBox) {
                itemBox.remove();
            }
        });
    }

    updateOfferTimers();
    setInterval(updateOfferTimers, 1000);
});

function relancerOffreSystem(form) {
    const btn = form.querySelector('button');
    const oldHtml = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Envoi';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Relancé';
            btn.style.background = '#ecfdf5';
            btn.style.color = '#047857';
            return;
        }

        btn.disabled = false;
        btn.innerHTML = oldHtml;
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = oldHtml;
    });
}
</script><?php /**PATH C:\xampp\projet-l11\resources\views/partials/seller_accepted_offer_pending_payment.blade.php ENDPATH**/ ?>