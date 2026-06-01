

<?php $__env->startSection('content'); ?>
<div class="notifications-page container py-4">

    <div class="notif-hero mb-4">
        <div>
            <h1 class="notif-title">Notifications</h1>
            <p class="notif-subtitle">Suivez vos messages, litiges et activités importantes.</p>
        </div>

        <?php if($notifications->count() > 0): ?>
            <form action="<?php echo e(route('notifications.markAllAsRead')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <button type="submit" class="notif-read-all-btn">
                    <i class="bi bi-check2-all me-1"></i>
                    Tout marquer comme lu
                </button>
            </form>
        <?php endif; ?>
    </div>


    <div class="notif-list-card">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $icon = 'bi bi-info-circle-fill';
                $messageText = 'Nouvelle notification';
                $typeLabel = 'Info';
                $accentClass = 'info';

                $data = $notification->data ?? [];

                if ($notification->type === 'App\Notifications\MessageReceived') {
                    $typeLabel = 'Message';

                    if (($data['type'] ?? null) === 'article_message') {
                        $icon = 'bi bi-chat-left-text-fill';
                        $accentClass = 'message';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') .
                            ' sur l’article : ' . ($data['article_name'] ?? 'N/A');
                    } elseif (($data['type'] ?? null) === 'echange_message') {
                        $icon = 'bi bi-arrow-left-right';
                        $accentClass = 'exchange';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') .
                            ' sur l’échange : ' . ($data['echange_name'] ?? 'N/A');
                    } else {
                        $icon = 'bi bi-envelope-fill';
                        $accentClass = 'message';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu');
                    }
                } elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                    $icon = 'bi bi-exclamation-triangle-fill';
                    $accentClass = 'danger';
                    $typeLabel = 'Litige';
                    $messageText = 'Nouveau litige créé : ' . ($data['dispute_subject'] ?? 'N/A');
                } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                    $icon = 'bi bi-check-circle-fill';
                    $accentClass = 'success';
                    $typeLabel = 'Résolu';
                    $messageText = 'Litige résolu : ' . ($data['dispute_subject'] ?? 'N/A');
                } else {
                    $messageText = $data['message'] ?? 'Notification inconnue';
                }

                $isRead = $notification->read();
            ?>

            <a href="<?php echo e(route('notifications.read', $notification->id)); ?>"
               class="notif-item <?php echo e($isRead ? 'is-read' : 'is-unread'); ?>">

                <div class="notif-icon <?php echo e($accentClass); ?>">
                    <i class="<?php echo e($icon); ?>"></i>
                </div>

                <div class="notif-content">
                    <div class="notif-topline">
                        <span class="notif-type <?php echo e($accentClass); ?>"><?php echo e($typeLabel); ?></span>

                        <?php if(!$isRead): ?>
                            <span class="notif-unread-dot"></span>
                        <?php endif; ?>
                    </div>

                    <div class="notif-message">
                        <?php echo e($messageText); ?>

                    </div>

                    <div class="notif-time">
                        <i class="bi bi-clock me-1"></i>
                        <?php echo e(\Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y à H:i')); ?>

                    </div>
                </div>

                <div class="notif-arrow">
                    <i class="bi bi-chevron-right"></i>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="notif-empty">
                <div class="notif-empty-icon">
                    <i class="bi bi-bell-slash"></i>
                </div>
                <h5>Aucune notification</h5>
                <p>Vous êtes à jour. Les nouvelles activités apparaîtront ici.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if($notifications->hasPages()): ?>
        <div class="mt-4 d-flex justify-content-center">
            <?php echo e($notifications->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.notifications-page {
    max-width: 900px;
}

.notif-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: linear-gradient(135deg, #312e81, #4f46e5);
    border-radius: 28px;
    padding: 24px;
    color: #fff;
    box-shadow: 0 20px 45px rgba(49, 46, 129, 0.22);
}

.notif-title {
    font-size: 1.7rem;
    font-weight: 900;
    margin: 0;
    letter-spacing: -0.04em;
}

.notif-subtitle {
    margin: 6px 0 0;
    color: rgba(255,255,255,.78);
    font-size: .92rem;
}

.notif-read-all-btn {
    border: 1px solid rgba(255,255,255,.35);
    background: rgba(255,255,255,.16);
    color: #fff;
    border-radius: 999px;
    padding: 10px 16px;
    font-size: .82rem;
    font-weight: 800;
    backdrop-filter: blur(10px);
    transition: .2s ease;
    white-space: nowrap;
}

.notif-read-all-btn:hover {
    background: rgba(255,255,255,.25);
    transform: translateY(-1px);
}

.notif-list-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 26px;
    overflow: hidden;
    box-shadow: 0 14px 35px rgba(15, 23, 42, .07);
}

.notif-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px;
    text-decoration: none;
    border-bottom: 1px solid #eef2f7;
    transition: .18s ease;
    color: inherit;
}

.notif-item:last-child {
    border-bottom: none;
}

.notif-item:hover {
    background: #f8fafc;
}

.notif-item.is-unread {
    background: linear-gradient(90deg, #eef2ff, #ffffff);
}

.notif-icon {
    width: 48px;
    height: 48px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.25rem;
}

.notif-icon.message {
    background: #eef2ff;
    color: #4f46e5;
}

.notif-icon.exchange {
    background: #fff7ed;
    color: #f97316;
}

.notif-icon.danger {
    background: #fff1f2;
    color: #e11d48;
}

.notif-icon.success {
    background: #ecfdf5;
    color: #059669;
}

.notif-icon.info {
    background: #f1f5f9;
    color: #334155;
}

.notif-content {
    flex: 1;
    min-width: 0;
}

.notif-topline {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}

.notif-type {
    font-size: .7rem;
    font-weight: 900;
    border-radius: 999px;
    padding: 4px 8px;
    line-height: 1;
}

.notif-type.message {
    background: #eef2ff;
    color: #4338ca;
}

.notif-type.exchange {
    background: #fff7ed;
    color: #c2410c;
}

.notif-type.danger {
    background: #fff1f2;
    color: #be123c;
}

.notif-type.success {
    background: #ecfdf5;
    color: #047857;
}

.notif-type.info {
    background: #f1f5f9;
    color: #475569;
}

.notif-unread-dot {
    width: 8px;
    height: 8px;
    background: #ef4444;
    border-radius: 999px;
    box-shadow: 0 0 0 4px rgba(239,68,68,.12);
}

.notif-message {
    color: #111827;
    font-size: .95rem;
    font-weight: 750;
    line-height: 1.35;
}

.notif-item.is-read .notif-message {
    color: #64748b;
    font-weight: 600;
}

.notif-time {
    margin-top: 6px;
    color: #94a3b8;
    font-size: .76rem;
    font-weight: 600;
}

.notif-arrow {
    color: #cbd5e1;
    flex-shrink: 0;
}

.notif-empty {
    text-align: center;
    padding: 70px 24px;
    color: #64748b;
}

.notif-empty-icon {
    width: 72px;
    height: 72px;
    border-radius: 24px;
    background: #eef2ff;
    color: #4f46e5;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 16px;
}

.notif-empty h5 {
    color: #111827;
    font-weight: 900;
    margin-bottom: 6px;
}

.notif-empty p {
    margin: 0;
    font-size: .9rem;
}

@media (max-width: 576px) {
    .notif-hero {
        flex-direction: column;
        align-items: flex-start;
        border-radius: 22px;
        padding: 20px;
    }

    .notif-read-all-btn {
        width: 100%;
    }

    .notif-item {
        padding: 14px;
        gap: 12px;
    }

    .notif-icon {
        width: 44px;
        height: 44px;
        border-radius: 16px;
    }

    .notif-message {
        font-size: .88rem;
    }
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/notifications/index.blade.php ENDPATH**/ ?>