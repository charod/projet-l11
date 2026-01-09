

 

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h1 class="mb-4">Toutes mes Notifications</h1>

   <div class="d-flex justify-content-end mb-3">
    <form action="<?php echo e(route('notifications.markAllAsRead')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        
        <?php echo method_field('PATCH'); ?>  <button type="submit" class="btn btn-sm btn-outline-primary">Marquer tout comme lu</button>
    </form>
</div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="list-group">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $route = '#';
                $icon = 'fas fa-info-circle';
                $messageText = '';
                $bgColor = 'bg-primary'; // Couleur par défaut

                // Récupération des données spécifiques à la notification
                $data = $notification->data;

                // Construction du lien et du texte en fonction du type de notification
                if ($notification->type === 'App\Notifications\MessageReceived') {
                    $conversationId = $notification->conversation_id; // déjà attaché dans le contrôleur
                    $conversationRouteName = $notification->conversation_route_name; // déjà attaché

                    if ($conversationId && $conversationRouteName) {
                         $route = route($conversationRouteName, ['conversation' => $conversationId]);
                    }

                    if ($notification->message_type === 'article_message') {
                        $icon = 'fas fa-comment-alt';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') . '  l\'article : ' . ($data['article_name'] ?? 'N/A');
                    } elseif ($notification->message_type === 'echange_message') {
                        $icon = 'fas fa-exchange-alt';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') . '  l\'échange : ' . ($data['echange_name'] ?? 'N/A');
                        $bgColor = 'bg-info'; // Pour différencier visuellement
                    } else { // general_message
                        $icon = 'fas fa-envelope';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu');
                    }
                }
                elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                    $route = route('disputes.show', $data['dispute_id']);
                    $icon = 'fas fa-exclamation-triangle';
                    $bgColor = 'bg-warning';
                    $messageText = 'Nouveau litige créé : ' . ($data['dispute_subject'] ?? 'N/A');
                } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                    $route = route('disputes.show', $data['dispute_id']);
                    $icon = 'fas fa-check-circle';
                    $bgColor = 'bg-success';
                    $messageText = 'Litige résolu : ' . ($data['dispute_subject'] ?? 'N/A');
                }
                // Ajoutez ici d'autres types de notifications avec leur logique
                else {
                    $messageText = $data['message'] ?? 'Notification inconnue'; // Message générique si le type n'est pas géré
                }
            ?>

            
            <a href="<?php echo e($route); ?>"
               class="list-group-item list-group-item-action d-flex align-items-center mb-2
               <?php echo e($notification->read() ? 'text-muted' : 'bg-light fw-bold'); ?>"
               onclick="event.preventDefault(); document.getElementById('mark-as-read-form-<?php echo e($notification->id); ?>').submit();">
                <div class="flex-shrink-0 me-3">
                    <div class="icon-circle <?php echo e($bgColor); ?>">
                        <i class="<?php echo e($icon); ?> text-white"></i>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1 <?php echo e($notification->read() ? 'text-muted' : 'text-dark'); ?>"><?php echo e($messageText); ?></h5>
                        <small class="<?php echo e($notification->read() ? 'text-muted' : 'text-gray-500'); ?>">
                            <?php echo e(\Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y à H:i')); ?>

                        </small>
                    </div>
                    <?php if(!$notification->read()): ?>
                        <small class="text-primary">Non lue</small>
                    <?php endif; ?>
                </div>
            </a>
            
            <form id="mark-as-read-form-<?php echo e($notification->id); ?>"
                  action="<?php echo e(route('notifications.read', $notification->id)); ?>"
                  method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="alert alert-info text-center">Vous n'avez aucune notification pour le moment.</div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?php echo e($notifications->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app2', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/notifications/index.blade.php ENDPATH**/ ?>