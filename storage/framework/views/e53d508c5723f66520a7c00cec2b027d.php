<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes litiges</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e73df;
            --danger: #e74a3b;
            --danger-light: #f8d7da;
            --danger-dark: #c53030;
            --success: #1cc88a;
            --warning: #f6c23e;
            --gray-100: #f8f9fc;
            --gray-200: #eaecf4;
            --gray-300: #dddfeb;
            --gray-600: #6e707e;
            --gray-800: #5a5c69;
        }
        
        body {
            background-color: var(--gray-100);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--gray-800);
        }
        
        .container {
            max-width: 900px;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--danger) 0%, var(--danger-dark) 100%);
            border-radius: 3px;
        }
        
        .empty-state {
            background: white;
            border-radius: 16px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-top: 2rem;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: var(--gray-300);
            margin-bottom: 1.5rem;
        }
        
        .empty-state h3 {
            color: var(--gray-600);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 1.5rem;
        }
        
        .dispute-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid var(--danger);
            display: block;
            text-decoration: none;
            color: inherit;
        }
        
        .dispute-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            color: inherit;
        }
        
        .dispute-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .dispute-title {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }
        
        .dispute-article {
            color: var(--danger);
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .dispute-article i {
            margin-right: 0.5rem;
        }
        
        .dispute-status {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-open {
            background-color: rgba(231, 74, 59, 0.1);
            color: var(--danger);
        }
        
        .status-in-progress {
            background-color: rgba(246, 194, 62, 0.1);
            color: var(--warning);
        }
        
        .status-resolved {
            background-color: rgba(28, 200, 138, 0.1);
            color: var(--success);
        }
        
        .status-closed {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
        }
        
        .dispute-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .dispute-detail {
            display: flex;
            align-items: center;
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .dispute-detail i {
            margin-right: 0.5rem;
            color: var(--gray-600);
        }
        
        .dispute-reason {
            background-color: var(--gray-100);
            padding: 0.75rem 1rem;
            border-radius: 12px;
            margin-top: 1rem;
            font-size: 0.95rem;
            color: var(--gray-800);
            border-left: 3px solid var(--gray-300);
        }
        
        .dispute-reason i {
            color: var(--danger);
            margin-right: 0.5rem;
        }
        
        .dispute-arrow {
            color: var(--gray-400);
            font-size: 1.25rem;
            transition: transform 0.3s ease;
        }
        
        .dispute-card:hover .dispute-arrow {
            transform: translateX(3px);
            color: var(--danger);
        }
        
        @media (max-width: 768px) {
            .dispute-header {
                flex-direction: column;
            }
            
            .dispute-status {
                margin-top: 0.5rem;
                align-self: flex-start;
            }
            
            .dispute-details {
                flex-direction: column;
                gap: 0.75rem;
            }
        }
        
        .badge-count {
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
            color: white;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }
        
        .dispute-messages {
            display: flex;
            align-items: center;
            background-color: rgba(78, 115, 223, 0.1);
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--primary);
            font-weight: 500;
        }
        
        .dispute-messages i {
            margin-right: 0.4rem;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">Mes litiges</h1>
            <div class="badge bg-light text-dark p-2">
                <i class="fas fa-exclamation-triangle me-1 text-danger"></i>
                <?php echo e($disputes->count()); ?> litige(s)
            </div>
        </div>
<a href="javascript:history.back()" class="btn btn-secondary d-flex align-items-center fw-bold py-2 px-3 rounded-pill shadow-sm">
    <i class="bi bi-arrow-left me-2"></i>
    Retour
</a>
        <?php if($disputes->isEmpty()): ?>
            <div class="empty-state">
                <i class="fas fa-handshake"></i>
                <h3>Aucun litige trouvé</h3>
                <p>Vous n'avez aucun litige en cours ou historique.</p>
                <a href="<?php echo e(route('articles.index')); ?>" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i>Voir les articles
                </a>
            </div>
        <?php else: ?>
            <div class="dispute-list">
                <?php $__currentLoopData = $disputes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dispute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('disputes.show', $dispute)); ?>" class="dispute-card">
                        <div class="dispute-header">
                            <div>
                                <div class="dispute-title">
                                    Litige #<?php echo e($dispute->id); ?>

                                </div>
                                <div class="dispute-article">
                                    <i class="fas fa-box-open"></i>
                                    <?php if($dispute->order && $dispute->order->orderItems->isNotEmpty()): ?>
                                        <?php echo e($dispute->order->orderItems->first()->article->name); ?>

                                    <?php else: ?>
                                        Article non disponible
                                    <?php endif; ?>
                                </div>
                            </div>
                            <span class="dispute-status status-<?php echo e($dispute->status); ?>">
                                <?php echo e($dispute->status); ?>

                            </span>
                        </div>
                        
                        <div class="dispute-details">
                            <div class="dispute-detail">
                                <i class="fas fa-calendar-day"></i>
                                Créé le <?php echo e($dispute->created_at->format('d/m/Y')); ?>

                            </div>
                            
                            <div class="dispute-detail">
                                <i class="fas fa-clock"></i>
                                <?php echo e($dispute->created_at->diffForHumans()); ?>

                            </div>
                            
                            <div class="dispute-messages">
                                <i class="fas fa-comments"></i>
                                <?php echo e($dispute->messages->count()); ?> message(s)
                            </div>
                        </div>
                        
                        <div class="dispute-reason">
                            <i class="fas fa-flag"></i>
                            <?php echo e(Str::limit($dispute->reason, 100)); ?>

                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="dispute-detail">
                                <i class="fas fa-user-tag"></i>
                                <?php if($dispute->seller): ?>
                                    Vendeur: <?php echo e($dispute->seller->name); ?>

                                <?php else: ?>
                                    Vendeur non disponible
                                <?php endif; ?>
                            </div>
                            <i class="fas fa-chevron-right dispute-arrow"></i>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation pour les cartes de litige
            const disputeCards = document.querySelectorAll('.dispute-card');
            
            disputeCards.forEach((card, index) => {
                // Animation d'apparition séquentielle
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
            
            // Effet de survol pour les statuts
            const statusBadges = document.querySelectorAll('.dispute-status');
            
            statusBadges.forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });
                
                badge.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\projet-l11\resources\views/dashboard/my_disputes.blade.php ENDPATH**/ ?>