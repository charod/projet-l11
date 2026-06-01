

<?php $__env->startSection('content'); ?>
<div class="success-v2-shell">

    <div class="success-v2-header">
        <div class="success-v2-header-top">
            <div class="success-v2-check">
                <i class="bi bi-check2"></i>
            </div>
            <div>
                <p class="success-v2-kicker mb-1">Paiement confirmé</p>
                <h1 class="success-v2-title mb-0">Transaction validée</h1>
            </div>
        </div>

      <div class="success-v2-steps bg-indigo-light rounded-4 p-3 mb-3">
    <p class="fw-bold text-indigo mb-2 small text-uppercase">Prochaines étapes :</p>
    <ul class="list-unstyled mb-0 small text-dark">
        <li class="mb-2 d-flex align-items-center">
            <i class="bi bi-1-circle-fill me-2 text-indigo"></i> 
            Le vendeur confirme la disponibilité.
        </li>
        <li class="mb-2 d-flex align-items-center">
            <i class="bi bi-2-circle-fill me-2 text-indigo"></i> 
            Vous choisissez une date parmi ses propositions.
        </li>
        <li class="d-flex align-items-center">
            <i class="bi bi-3-circle-fill me-2 text-indigo"></i> 
            Rendez-vous sur place pour la remise !
        </li>
    </ul>
</div>
<p class="success-v2-subtitle text-muted small px-2">
    Surveillez votre messagerie, le calendrier des rendez-vous s'affichera dès validation du vendeur.
</p>
    </div>

    <div class="success-v2-content">
        <?php if(isset($transaction) && $transaction): ?>

            <div class="success-v2-card success-v2-product-card">
                <div class="success-v2-product-top">
                    <div class="success-v2-product-visual">
                        <?php if(isset($transaction->article) && method_exists($transaction->article, 'getMainPhotoUrlAttribute')): ?>
                            <img src="<?php echo e($transaction->article->getMainPhotoUrlAttribute()); ?>"
                                 alt="<?php echo e($transaction->article->name); ?>"
                                 class="success-v2-product-image">
                        <?php elseif(isset($transaction->article->photos) && $transaction->article->photos->first()): ?>
                            <img src="<?php echo e($transaction->article->photos->first()->url); ?>"
                                 alt="<?php echo e($transaction->article->name); ?>"
                                 class="success-v2-product-image">
                        <?php else: ?>
                            <div class="success-v2-product-placeholder">
                                <i class="bi bi-bag"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="success-v2-product-info">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <p class="success-v2-label mb-0">Article</p>
                            <span class="success-v2-badge">
                                Confirmé
                            </span>
                        </div>

                        <h2 class="success-v2-product-title">
                            <?php echo e($transaction->article->name ?? 'Article non spécifié'); ?>

                        </h2>

                        <div class="success-v2-price">
                            <?php echo e(number_format($transaction->amount / 100, 2, ',', ' ')); ?> €
                        </div>

                        <p class="success-v2-muted mb-0">
                            Paiement enregistré avec succès.
                        </p>
                    </div>
                </div>
            </div>

          <div class="success-v2-card">
    <div class="success-v2-card-head d-flex justify-content-between align-items-center">
        <h3 class="success-v2-card-title mb-0">Suivi de la transaction</h3>
        <span class="badge bg-indigo-light text-indigo rounded-pill px-3">Étapes</span>
    </div>

    <div class="success-v2-timeline">
        <div class="success-v2-step is-done">
            <div class="success-v2-step-dot"><i class="bi bi-credit-card"></i></div>
            <div class="success-v2-step-body">
                <p class="success-v2-step-title mb-1">Paiement validé</p>
                <p class="success-v2-step-text mb-0">Votre paiement est bien enregistré et sécurisé.</p>
            </div>
        </div>

        <div class="success-v2-step is-current">
            <div class="success-v2-step-dot"><i class="bi bi-person-check"></i></div>
            <div class="success-v2-step-body">
                <p class="success-v2-step-title mb-1">Attente de validation vendeur</p>
                <p class="success-v2-step-text mb-0">Le vendeur doit confirmer la remise et proposer un rendez-vous.</p>
            </div>
        </div>

        <div class="success-v2-step">
            <div class="success-v2-step-dot"><i class="bi bi-calendar-event"></i></div>
            <div class="success-v2-step-body">
                <p class="success-v2-step-title mb-1">Proposition de rendez-vous</p>
                <p class="success-v2-step-text mb-0">Une date et une heure seront proposées directement dans la discussion.</p>
            </div>
        </div>

        <div class="success-v2-step">
            <div class="success-v2-step-dot"><i class="bi bi-check2-square"></i></div>
            <div class="success-v2-step-body">
                <p class="success-v2-step-title mb-1">Confirmation du rendez-vous</p>
                <p class="success-v2-step-text mb-0">Vous validerez la proposition du vendeur pour bloquer la rencontre.</p>
            </div>
        </div>

        <div class="success-v2-step">
            <div class="success-v2-step-dot"><i class="bi bi-box-seam"></i></div>
            <div class="success-v2-step-body">
                <p class="success-v2-step-title mb-1">Remise de l’article</p>
                <p class="success-v2-step-text mb-0">L’article est remis en main propre et la transaction est finalisée.</p>
            </div>
        </div>
    </div>
</div>


<div class="success-v2-card mt-4 shadow-sm border-0">
    <div class="success-v2-card-head">
        <h3 class="success-v2-card-title mb-0">Prochaines étapes</h3>
    </div>
    <div class="p-3">
        <div class="d-flex align-items-start mb-3">
            <div class="bg-indigo-light text-indigo rounded-3 p-2 me-3">
                <i class="bi bi-chat-dots fs-4"></i>
            </div>
            <div>
                <p class="fw-bold mb-1">Discussion ouverte</p>
                <p class="text-muted small mb-0">Continuez l’échange avec le vendeur directement dans la messagerie.</p>
            </div>
        </div>
        <div class="d-flex align-items-start">
            <div class="bg-indigo-light text-indigo rounded-3 p-2 me-3">
                <i class="bi bi-calendar2-week fs-4"></i>
            </div>
            <div>
                <p class="fw-bold mb-1">Rendez-vous à venir</p>
                <p class="text-muted small mb-0">Le vendeur pourra bientôt proposer une date, une heure et un lieu de remise.</p>
            </div>
        </div>
    </div>
</div>

            <div class="success-v2-card">
                <div class="success-v2-card-head">
                    <h3 class="success-v2-card-title mb-0">Livraison</h3>
                </div>

                <div class="success-v2-grid">
                    <div class="success-v2-info-box">
                        <span class="success-v2-info-label">Mode</span>
                        <span class="success-v2-info-value">
                            <?php echo e($transaction->delivery_mode ?? $transaction->shipping_method ?? 'Non défini'); ?>

                        </span>
                    </div>

                    <div class="success-v2-info-box">
                        <span class="success-v2-info-label">Frais</span>
                        <span class="success-v2-info-value">
                            <?php echo e(number_format(($transaction->shipping_price ?? 0) / 100, 2, ',', ' ')); ?> €
                        </span>
                    </div>
                </div>

                <div class="success-v2-address">
                    <div class="success-v2-address-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <p class="success-v2-label mb-1">Adresse de livraison</p>
                        <p class="mb-0 fw-semibold"><?php echo e($transaction->shipping_address); ?></p>
                        <p class="mb-0 text-muted"><?php echo e($transaction->shipping_postal_code); ?> <?php echo e($transaction->shipping_city); ?></p>
                        <?php if(!empty($transaction->shipping_country)): ?>
                            <p class="mb-0 text-muted"><?php echo e($transaction->shipping_country); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="success-v2-card success-v2-code-card">
                <div class="text-center">
                    <p class="success-v2-code-label mb-2">Code de validation</p>

                    <div class="success-v2-code-wrap">
                        <div class="success-v2-code-box" id="validationCodeText">
                            <?php echo e($transaction->validation_code ?? '------'); ?>

                        </div>

                        <button type="button" class="success-v2-copy-btn" id="copyValidationCodeBtn">
                            <i class="bi bi-copy me-2"></i>Copier
                        </button>
                    </div>

                    <p class="success-v2-code-help mb-0">
                        Présentez ce code au vendeur pour finaliser la transaction au moment de la remise.
                    </p>
                </div>
            </div>

            <div class="success-v2-card">
                <div class="success-v2-card-head">
                    <h3 class="success-v2-card-title mb-0">Récapitulatif</h3>
                </div>

                <div class="success-v2-summary">
                    <div class="success-v2-summary-row">
                        <span>Article</span>
                        <strong><?php echo e(number_format(($transaction->article_price ?? 0) / 100, 2, ',', ' ')); ?> €</strong>
                    </div>
                    <div class="success-v2-summary-row">
                        <span>Service</span>
                        <strong><?php echo e(number_format(($transaction->service_fee ?? 0) / 100, 2, ',', ' ')); ?> €</strong>
                    </div>
                    <div class="success-v2-summary-row">
                        <span>Livraison</span>
                        <strong><?php echo e(number_format(($transaction->shipping_price ?? 0) / 100, 2, ',', ' ')); ?> €</strong>
                    </div>

                    <div class="success-v2-summary-separator"></div>

                    <div class="success-v2-summary-row is-total">
                        <span>Total payé</span>
                        <strong><?php echo e(number_format($transaction->amount / 100, 2, ',', ' ')); ?> €</strong>
                    </div>
                </div>
            </div>

            <div class="success-v2-actions">
                <?php if(isset($conversation) && $conversation): ?>
                    <a href="<?php echo e(route('messages.show_conversation', ['conversation' => $conversation->id])); ?>"
                       class="success-v2-btn success-v2-btn-primary">
                        <i class="bi bi-chat-dots-fill me-2"></i>
                        Contacter le vendeur
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('articles.index')); ?>" class="success-v2-btn success-v2-btn-secondary">
                    Retour aux articles
                </a>
            </div>

        <?php else: ?>
            <div class="success-v2-empty">
                <div class="success-v2-empty-icon">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <h2 class="success-v2-empty-title">Transaction introuvable</h2>
                <p class="success-v2-empty-text">
                    Les détails de la transaction ne sont pas disponibles.
                </p>
                <a href="<?php echo e(route('articles.index')); ?>" class="success-v2-btn success-v2-btn-primary">
                    Retour à l’accueil
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
:root {
    --sv2-bg: #f6f8fb;
    --sv2-surface: rgba(255,255,255,0.92);
    --sv2-surface-solid: #ffffff;
    --sv2-text: #0f172a;
    --sv2-muted: #64748b;
    --sv2-border: #e2e8f0;
    --sv2-dark: #111827;
    --sv2-accent: #16a34a;
    --sv2-accent-soft: #dcfce7;
    --sv2-blue-soft: #eff6ff;
    --sv2-blue: #2563eb;
    --sv2-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    --sv2-shadow-soft: 0 4px 16px rgba(15, 23, 42, 0.05);
    --sv2-radius-xl: 28px;
    --sv2-radius-lg: 22px;
    --sv2-radius-md: 16px;
}

.success-v2-shell {
    min-height: 100vh;
    max-width: 560px;
    margin: 0 auto;
    background:
        radial-gradient(circle at top right, rgba(37, 99, 235, 0.08), transparent 26%),
        radial-gradient(circle at top left, rgba(22, 163, 74, 0.08), transparent 24%),
        linear-gradient(180deg, #fbfcfe 0%, var(--sv2-bg) 100%);
    color: var(--sv2-text);
}

.success-v2-header {
    padding: 26px 18px 14px;
}

.success-v2-header-top {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 12px;
}

.success-v2-check {
    width: 54px;
    height: 54px;
    border-radius: 18px;
    background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    box-shadow: 0 12px 24px rgba(22, 163, 74, 0.22);
}

.success-v2-kicker {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--sv2-muted);
    font-weight: 700;
}

.success-v2-title {
    font-size: 1.7rem;
    line-height: 1.1;
    font-weight: 900;
    letter-spacing: -0.04em;
}

.success-v2-subtitle {
    color: var(--sv2-muted);
    line-height: 1.5;
    font-size: 0.96rem;
}

.success-v2-content {
    padding: 0 16px 30px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.success-v2-card,
.success-v2-empty {
    background: var(--sv2-surface);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: var(--sv2-radius-xl);
    box-shadow: var(--sv2-shadow);
    padding: 18px;
}

.success-v2-product-card {
    padding: 16px;
}

.success-v2-product-top {
    display: grid;
    grid-template-columns: 94px 1fr;
    gap: 14px;
    align-items: start;
}

.success-v2-product-visual {
    width: 94px;
    height: 94px;
    border-radius: 24px;
    overflow: hidden;
    background: #eef2f7;
    border: 1px solid var(--sv2-border);
}

.success-v2-product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.success-v2-product-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--sv2-muted);
    font-size: 1.8rem;
}

.success-v2-label {
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--sv2-muted);
    font-weight: 700;
}

.success-v2-badge {
    background: var(--sv2-accent-soft);
    color: #15803d;
    border: 1px solid rgba(22, 163, 74, 0.14);
    padding: 7px 12px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 800;
    white-space: nowrap;
}

.success-v2-product-title {
    font-size: 1.12rem;
    line-height: 1.25;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
}

.success-v2-price {
    font-size: 1.8rem;
    font-weight: 900;
    letter-spacing: -0.04em;
    margin-bottom: 6px;
}

.success-v2-muted {
    color: var(--sv2-muted);
    font-size: 0.92rem;
    line-height: 1.45;
}

.success-v2-card-head {
    margin-bottom: 14px;
}

.success-v2-card-title {
    font-size: 1rem;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.success-v2-timeline {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.success-v2-step {
    display: grid;
    grid-template-columns: 34px 1fr;
    gap: 12px;
    position: relative;
}

.success-v2-step:not(:last-child)::after {
    content: "";
    position: absolute;
    left: 16px;
    top: 36px;
    width: 2px;
    height: calc(100% + 4px);
    background: #e5e7eb;
}

.success-v2-step.is-done::after {
    background: #bbf7d0;
}

.success-v2-step-dot {
    width: 34px;
    height: 34px;
    border-radius: 999px;
    background: #f1f5f9;
    color: var(--sv2-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
    border: 1px solid var(--sv2-border);
    z-index: 1;
}

.success-v2-step.is-done .success-v2-step-dot {
    background: var(--sv2-accent-soft);
    color: #15803d;
    border-color: rgba(22, 163, 74, 0.14);
}

.success-v2-step.is-current .success-v2-step-dot {
    background: var(--sv2-blue-soft);
    color: var(--sv2-blue);
    border-color: rgba(37, 99, 235, 0.16);
}

.success-v2-step-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--sv2-text);
}

.success-v2-step-text {
    color: var(--sv2-muted);
    font-size: 0.9rem;
    line-height: 1.45;
}

.success-v2-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 14px;
}

.success-v2-info-box {
    border: 1px solid var(--sv2-border);
    background: #fbfdff;
    border-radius: 18px;
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.success-v2-info-label {
    color: var(--sv2-muted);
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.success-v2-info-value {
    color: var(--sv2-text);
    font-size: 0.98rem;
    font-weight: 800;
}

.success-v2-address {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: #fbfdff;
    border: 1px solid var(--sv2-border);
    border-radius: 18px;
    padding: 14px;
}

.success-v2-address-icon {
    width: 36px;
    height: 36px;
    border-radius: 12px;
    background: #f1f5f9;
    color: var(--sv2-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.success-v2-code-card {
    background: linear-gradient(180deg, #111827 0%, #1f2937 100%);
    color: white;
    border: 1px solid rgba(255,255,255,0.06);
}

.success-v2-code-label {
    color: rgba(255,255,255,0.72);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-size: 0.78rem;
    font-weight: 700;
}

.success-v2-code-wrap {
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: center;
}

.success-v2-code-box {
    width: 100%;
    max-width: 100%;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 20px;
    padding: 18px 14px;
    font-size: 1.9rem;
    font-weight: 900;
    letter-spacing: 0.18em;
    text-align: center;
    font-family: Inter, ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
}

.success-v2-copy-btn {
    border: none;
    background: rgba(255,255,255,0.1);
    color: white;
    border-radius: 14px;
    padding: 10px 14px;
    font-weight: 700;
    font-size: 0.9rem;
    transition: opacity 0.18s ease, transform 0.18s ease;
}

.success-v2-copy-btn:hover {
    opacity: 0.92;
    transform: translateY(-1px);
}

.success-v2-code-help {
    margin-top: 12px;
    color: rgba(255,255,255,0.75);
    font-size: 0.9rem;
    line-height: 1.45;
}

.success-v2-summary {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.success-v2-summary-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: var(--sv2-muted);
    font-size: 0.95rem;
}

.success-v2-summary-row strong {
    color: var(--sv2-text);
    font-weight: 800;
}

.success-v2-summary-separator {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
}

.success-v2-summary-row.is-total {
    color: var(--sv2-text);
    font-weight: 800;
}

.success-v2-summary-row.is-total strong {
    font-size: 1.05rem;
}

.success-v2-actions {
    display: grid;
    gap: 12px;
    padding-bottom: 26px;
}

.success-v2-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    text-decoration: none;
    border-radius: 18px;
    padding: 15px 18px;
    font-weight: 800;
    font-size: 0.96rem;
    transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.18s ease;
}

.success-v2-btn:hover {
    transform: translateY(-1px);
}

.success-v2-btn-primary {
    background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
    color: white;
    box-shadow: 0 12px 24px rgba(17, 24, 39, 0.15);
}

.success-v2-btn-primary:hover {
    color: white;
}

.success-v2-btn-secondary {
    background: white;
    color: var(--sv2-text);
    border: 1px solid var(--sv2-border);
    box-shadow: var(--sv2-shadow-soft);
}

.success-v2-btn-secondary:hover {
    color: var(--sv2-text);
}

.success-v2-empty {
    text-align: center;
    padding: 30px 20px;
    margin-top: 12px;
}

.success-v2-empty-icon {
    width: 72px;
    height: 72px;
    border-radius: 22px;
    margin: 0 auto 16px;
    background: #fee2e2;
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
}

.success-v2-empty-title {
    font-size: 1.25rem;
    font-weight: 800;
    margin-bottom: 8px;
}

.success-v2-empty-text {
    color: var(--sv2-muted);
    line-height: 1.5;
    margin-bottom: 16px;
}

@media (max-width: 576px) {
    .success-v2-header {
        padding: 22px 14px 12px;
    }

    .success-v2-content {
        padding: 0 12px 24px;
        gap: 14px;
    }

    .success-v2-product-top {
        grid-template-columns: 80px 1fr;
    }

    .success-v2-product-visual {
        width: 80px;
        height: 80px;
        border-radius: 20px;
    }

    .success-v2-title {
        font-size: 1.45rem;
    }

    .success-v2-price {
        font-size: 1.55rem;
    }

    .success-v2-grid {
        grid-template-columns: 1fr;
    }

    .success-v2-code-box {
        font-size: 1.45rem;
        letter-spacing: 0.12em;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('copyValidationCodeBtn');
    const codeEl = document.getElementById('validationCodeText');

    if (copyBtn && codeEl) {
        copyBtn.addEventListener('click', async function () {
            try {
                await navigator.clipboard.writeText(codeEl.textContent.trim());
                const oldHtml = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="bi bi-check2 me-2"></i>Copié';
                setTimeout(() => {
                    copyBtn.innerHTML = oldHtml;
                }, 1600);
            } catch (e) {
                console.error('Copie impossible', e);
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/payment/confirm.blade.php ENDPATH**/ ?>