

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <h1 class="mb-4 text-center text-primary fw-bold">
        <i class="bi bi-shield-lock-fill me-2"></i> Tableau de bord Admin
    </h1>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-info-subtle">
                <div class="card-body">
                    <h5 class="card-title text-info"><i class="bi bi-people me-2"></i> Total Utilisateurs</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo e($users->total()); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-warning-subtle">
                <div class="card-body">
                    <h5 class="card-title text-warning"><i class="bi bi-flag-fill me-2"></i> Signalements Actifs</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo e($reports->count()); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-danger-subtle">
                <div class="card-body">
                    <h5 class="card-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Litiges à traiter</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo e($disputes->count()); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-success-subtle">
                <div class="card-body">
                    <h5 class="card-title text-success"><i class="bi bi-chat-dots me-2"></i> Conversations</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo e($conversations->total()); ?></p>
                </div>
            </div>
        </div>
          
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-0 bg-secondary-subtle">
                <div class="card-body">
                    <h5 class="card-title text-secondary"><i class="bi bi-question-circle me-2"></i> Requêtes en attente</h5>
                    <p class="card-text fs-2 fw-bold"><?php echo e($pendingHelpRequests->count()); ?></p>
                    <a href="<?php echo e(route('admin.help_requests.index')); ?>" class="btn btn-sm btn-secondary mt-2">
                        Gérer les requêtes <i class="bi bi-arrow-right-circle ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
          <div class="col-md-3">
    <div class="card shadow-sm h-100 border-0 bg-primary-subtle">
        <div class="card-body">
            <h5 class="card-title text-primary"><i class="bi bi-person-check-fill me-2"></i> KYC en attente</h5>
            <p class="card-text fs-2 fw-bold"><?php echo e($pendingKycCount); ?></p>
            <a href="<?php echo e(route('admin.kyc.index')); ?>" class="btn btn-sm btn-primary mt-2">
                Gérer les vérifications <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card shadow-sm h-100 border-0" style="background-color: #f3e5f5;"> 
        <div class="card-body">
            <h5 class="card-title" style="color: #6a1b9a;"><i class="bi bi-shield-lock-fill me-2"></i> Mots Interdits</h5>
            
            <p class="card-text fs-2 fw-bold" style="color: #4a148c;"><?php echo e(\App\Models\ForbiddenKeyword::count()); ?></p>
            <a href="<?php echo e(route('admin.keywords.index')); ?>" class="btn btn-sm mt-2" style="background-color: #6a1b9a; color: white;">
                Gérer le filtre <i class="bi bi-plus-circle ms-2"></i>
            </a>
        </div>
    </div>
</div>
<div class="col-md-3">
    <div class="card shadow-sm h-100 border-0" style="background-color: #e8eaf6;"> 
        <div class="card-body">
            <h5 class="card-title" style="color: #3f51b5;"><i class="bi bi-graph-up-arrow me-2"></i> Statistiques</h5>
            
            <p class="card-text fs-2 fw-bold" style="color: #1a237e;">
                <?php echo e(number_format(array_sum($visitData ?? [0]))); ?>

            </p>
            <p class="text-muted small" style="margin-top: -10px;">Visites uniques (30j)</p>
            
<a href="<?php echo e(route('admin.stats.index')); ?>" class="btn btn-sm mt-2" style="background-color: #3f51b5; color: white;">
    Voir les détails <i class="bi bi-chevron-right ms-2"></i>
</a>
        </div>
    </div>
</div>
<div class="card shadow-sm mt-4 border-0">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h3 class="h6 mb-0"><i class="bi bi-journal-text me-2"></i> Journal d'activité</h3>
        <div class="btn-group btn-group-sm" id="logFilters">
            <button class="btn btn-outline-light active" data-filter="all">Tous</button>
            <button class="btn btn-outline-light" data-filter="ban">Bans</button>
            <button class="btn btn-outline-light" data-filter="restrict">Restrictions</button>
            <button class="btn btn-outline-light" data-filter="un">Libérations</button>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0" id="activityTable">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Utilisateur visé</th>
                    <th>Motif</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = \App\Models\ActivityLog::with(['admin', 'target'])->latest()->take(20)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="log-row" data-action="<?php echo e($log->action); ?>">
                    <td class="text-muted small"><?php echo e($log->created_at->format('d/m H:i')); ?></td>
                    <td><span class="badge bg-secondary"><?php echo e($log->admin->name); ?></span></td>
                    <td>
                        <?php if($log->action == 'ban'): ?> 
                            <span class="text-danger fw-bold"><i class="bi bi-slash-circle"></i> Bannissement</span>
                        <?php elseif($log->action == 'unban'): ?> 
                            <span class="text-success fw-bold"><i class="bi bi-check-circle"></i> Débannissement</span>
                        <?php elseif($log->action == 'restrict'): ?> 
                            <span class="text-warning fw-bold"><i class="bi bi-lock"></i> Restriction</span>
                        <?php elseif($log->action == 'unrestrict'): ?> 
                            <span class="text-info fw-bold"><i class="bi bi-unlock"></i> Libération</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo e($log->target->name ?? 'N/A'); ?></strong></td>
                    <td class="small"><?php echo e(Str::limit($log->reason, 50)); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>



<div class="row mt-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h3 class="h6 mb-0">Évolution de la Modération (6 mois)</h3>
            </div>
            <div class="card-body">
                <canvas id="moderationChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white text-center">
                <h3 class="h6 mb-0">Répartition des Sanctions</h3>
            </div>
            <div class="card-body d-flex align-items-center">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // On attend que la page soit prête
   document.addEventListener('DOMContentLoaded', function() {
    const labels = <?php echo json_encode($labels, 15, 512) ?>;
    const banData = <?php echo json_encode($banData, 15, 512) ?>;
    const restrictData = <?php echo json_encode($restrictData, 15, 512) ?>;

    // Configuration commune pour l'animation
    const chartAnimation = {
        duration: 2000,
        easing: 'easeInOutQuart',
        from: 1,
        to: 0,
        loop: false
    };

    // --- Graphique Linéaire (Évolution) ---
    const ctx = document.getElementById('moderationChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Bannissements',
                data: banData,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4
            }, {
                label: 'Restrictions',
                data: restrictData,
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            animation: chartAnimation, // Activation de l'animation
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    ticks: { stepSize: 1 } 
                }
            }
        }
    });

    // --- Graphique Doughnut (Répartition) ---
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Bans', 'Restrictions'],
            datasets: [{
                data: [<?php echo e($totalBans); ?>, <?php echo e($totalRestrictions); ?>],
                backgroundColor: ['#dc3545', '#ffc107'],
                hoverOffset: 10
            }]
        },
        options: {
            cutout: '70%',
            animation: {
                animateScale: true, // Le cercle grandit
                animateRotate: true, // Le cercle tourne en se dessinant
                duration: 2000
            },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
    </div>
  
    </div> 


    
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-exclamation-octagon-fill me-2"></i> Litiges avec demande d'intervention</h2>
            <a href="<?php echo e(route('admin.disputes.index')); ?>" class="btn btn-sm btn-light fw-bold">
                Voir tout <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
        <div class="card-body">
            <?php if($disputes->isEmpty()): ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i> Aucun litige en attente d'intervention.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                <table class="table table-hover align-middle">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Acheteur</th>
                <th>Vendeur</th>
                <th>Statut</th>
                <th>Date de création</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $disputes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dispute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($dispute->id); ?></td>
                <td><?php echo e($dispute->user->name ?? 'N/A'); ?></td>
                <td><?php echo e($dispute->seller->name ?? 'N/A'); ?></td>
                <td>
                    <span class="badge text-bg-danger"><?php echo e($dispute->status); ?></span>
                </td>
                <td><?php echo e($dispute->created_at->format('d/m/Y H:i')); ?></td>
                <td class="text-center">
                    <a href="<?php echo e(route('disputes.show', $dispute->id)); ?>" 
                       class="btn btn-sm btn-outline-danger" 
                       title="Voir les détails">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?php echo e(route('admin.disputes.index')); ?>" 
                       class="btn btn-sm btn-light fw-bold"
                       title="Trancher le litige">
                        <i class="bi bi-balance-scale"></i>
                    ⚖️
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-question-circle me-2"></i> Requêtes d'Aide en attente</h2>
            <a href="<?php echo e(route('admin.help_requests.index')); ?>" class="btn btn-sm btn-light fw-bold">
                Voir tout <i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>
        <div class="card-body">
            <?php if($pendingHelpRequests->isEmpty()): ?>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i> Aucune requête d'aide en attente.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th>ID</th>
                                <th>Sujet</th>
                                <th>Email</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $pendingHelpRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helpRequest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($helpRequest->id); ?></td>
                                <td><?php echo e(Str::limit($helpRequest->subject, 50)); ?></td>
                                <td><?php echo e($helpRequest->email); ?></td>
                                <td>
                                    <span class="badge text-bg-warning">En attente</span>
                                </td>
                                <td><?php echo e($helpRequest->created_at->format('d/m/Y H:i')); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('admin.help_requests.show', $helpRequest->id)); ?>"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Voir et répondre">
                                        <i class="bi bi-reply-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
<div class="card shadow-sm mb-5 border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h2 class="card-title h5 mb-0">
            <i class="bi bi-truck-flatbed me-2"></i> Étiquettes à rembourser (Transporteurs)
        </h2>
        <span class="badge bg-light text-primary fw-bold">
            Total à récupérer : <?php echo e(number_format($labelsToClaim->sum('cost_in_cents') / 100, 2, ',', ' ')); ?> €
        </span>
    </div>
    <div class="card-body">
        <?php if($labelsToClaim->isEmpty()): ?>
            <div class="alert alert-info mb-0">
                <i class="bi bi-check-circle-fill me-2"></i> Aucune étiquette en attente de remboursement.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Commande</th>
                            <th>Transporteur</th>
                            <th>N° Suivi / Étiquette</th>
                            <th>Coût</th>
                            <th>Annulée le</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $labelsToClaim; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="fw-bold">#<?php echo e($label->order->id); ?></td>
                            <td>
                                <span class="text-uppercase badge border text-dark bg-light">
                                    <?php echo e($label->provider); ?>

                                </span>
                            </td>
                            <td>
                                <code class="user-select-all"><?php echo e($label->tracking_number ?? 'N/A'); ?></code>
                            </td>
                            <td class="text-danger fw-bold">
                                <?php echo e(number_format($label->cost_in_cents / 100, 2, ',', ' ')); ?> €
                            </td>
                            <td><?php echo e($label->order->updated_at->format('d/m/Y H:i')); ?></td>
                            <td class="text-center">
                                <form action="<?php echo e(route('admin.labels.mark-recovered', $label->id)); ?>" method="POST" 
                                      onsubmit="return confirm('Confirmez-vous avoir reçu le remboursement de la part du transporteur ?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn btn-sm btn-success shadow-sm">
                                        <i class="bi bi-cash-stack me-1"></i> Recouvré
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
    
    <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-people me-2"></i> Gestion des Utilisateurs</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Profil</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Admin</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <span class="badge text-bg-secondary"><?php echo e($user->profile_type); ?></span>
                            </td>
                            <td><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <?php if($user->is_admin): ?>
                                <span class="badge text-bg-primary">Oui</span>
                                <?php else: ?>
                                <span class="badge text-bg-secondary">Non</span>
                                <?php endif; ?>
                            </td>
                        <td>
    <?php if($user->is_banned): ?>
        <span class="badge text-bg-dark">Banni</span>
    <?php elseif($user->restricted_until && now()->lessThan($user->restricted_until)): ?>
        <span class="badge text-bg-danger">Restreint</span>
    <?php else: ?>
        <span class="badge text-bg-success">Actif</span>
    <?php endif; ?>
</td>
                         <td class="text-center">
    <div class="d-flex justify-content-center gap-2">
        <a href="<?php echo e(route('users.show', $user->id)); ?>" class="btn btn-sm btn-outline-info" title="Voir le profil">
            <i class="bi bi-eye"></i>
        </a>

        <?php if($user->restricted_until && now()->lessThan($user->restricted_until)): ?>
            <button type="button" class="btn btn-sm btn-success unrestrict-btn"
                data-user-id="<?php echo e($user->id); ?>"
                data-user-name="<?php echo e($user->name); ?>"
                data-bs-toggle="modal"
                data-bs-target="#unrestrictModal"
                title="Lever la restriction">
                <i class="bi bi-unlock-fill"></i>
            </button>
        <?php else: ?>
            <button type="button" class="btn btn-sm btn-warning restrict-btn"
                data-user-id="<?php echo e($user->id); ?>"
                data-user-name="<?php echo e($user->name); ?>"
                data-bs-toggle="modal"
                data-bs-target="#restrictModal"
                title="Restreindre l'utilisateur">
                <i class="bi bi-lock-fill"></i>
            </button>
        <?php endif; ?>

        <?php if($user->is_banned): ?>
            
            <form action="<?php echo e(route('admin.users.unban', $user->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <button type="submit" class="btn btn-sm btn-success shadow-sm" title="Lever le bannissement">
                    <i class="bi bi-person-check-fill"></i>
                </button>
            </form>
        <?php else: ?>
            
            <button type="button" class="btn btn-sm btn-danger shadow-sm ban-btn" 
                    data-user-id="<?php echo e($user->id); ?>" 
                    data-user-name="<?php echo e($user->name); ?>"
                    data-bs-toggle="modal" 
                    data-bs-target="#banModal" 
                    title="Bannir définitivement">
                <i class="bi bi-slash-circle-fill"></i>
            </button>
        <?php endif; ?>

        <button type="button" class="btn btn-sm btn-outline-danger"
            data-bs-toggle="modal"
            data-bs-target="#deleteUserModal"
            data-user-id="<?php echo e($user->id); ?>"
            data-user-name="<?php echo e($user->name); ?>"
            title="Supprimer l'utilisateur">
            <i class="bi bi-trash-fill"></i>
        </button>
    </div>
</td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <?php echo e($users->links()); ?>

            </div>
        </div>
    </div>
  <div class="card shadow-sm mb-5 border-0">
        <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-flag-fill me-2"></i> Signalements</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID Rapport</th> 
                            <th>Type Annonce</th> 
                            <th>Annonce Signalée</th>
                            <th>Signalé par</th>
                            <th>Vendeur / Propriétaire</th> 
                            <th>Raison</th>
                            <th>Description</th>
                            <th>Date Signalement</th> 
                            <th>Statut</th>
                            <th>Actions</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($report->id); ?></td>
                            <td>
                                <?php if($report->article_id): ?> 
                                    <span class="badge bg-info text-dark">Article</span> 
                                <?php endif; ?>
                                <?php if($report->echange_id): ?> 
                                    <span class="badge bg-primary">Échange</span> 
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($report->article): ?>
                                    <a href="<?php echo e(route('articles.show', $report->article->id)); ?>" target="_blank" class="text-decoration-none text-primary">
                                        <?php echo e(Str::limit($report->article->name ?? 'Article sans nom', 30)); ?>

                                    </a>
                                <?php elseif($report->echange): ?>
                                    <a href="<?php echo e(route('echanges.show', $report->echange->id)); ?>" target="_blank" class="text-decoration-none text-primary">
                                        <?php echo e(Str::limit($report->echange->name ?? 'Échange sans nom', 30)); ?> 
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Annonce Supprimée</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($report->user ? $report->user->name : 'Utilisateur Supprimé'); ?></td>
                            <td>
                                <?php if($report->article && $report->article->user): ?>
                                    <a href="<?php echo e(route('users.show', $report->article->user->id)); ?>" target="_blank" class="text-decoration-none text-info">
                                        <?php echo e($report->article->user->name); ?>

                                    </a>
                                <?php elseif($report->echange && $report->echange->user): ?> 
                                    <a href="<?php echo e(route('users.show', $report->echange->user->id)); ?>" target="_blank" class="text-decoration-none text-info">
                                        <?php echo e($report->echange->user->name); ?>

                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Inconnu / Supprimé</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($report->reason); ?></td>
                            <td><?php echo e(Str::limit($report->description, 50)); ?></td>
                            <td><?php echo e($report->created_at->format('d/m/Y H:i')); ?></td>
                            <td>
                                <form action="<?php echo e(route('admin.reports.updateStatus', $report)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <select name="status" class="form-select form-select-sm <?php echo e($report->status === 'pending' ? 'bg-warning' : 
                                        ($report->status === 'in_review' ? 'bg-info text-white' :
                                        ($report->status === 'resolved' ? 'bg-success text-white' : 
                                        ($report->status === 'dismissed' ? 'bg-secondary text-white' : 
                                        ($report->status === 'action_taken' ? 'bg-danger text-white' : 
                                        ''))))); ?>" onchange="this.form.submit()">
                                        <?php $__currentLoopData = [
                                            'pending' => 'En Attente', 
                                            'in_review' => 'En Examen', 
                                            'resolved' => 'Résolu', 
                                            'dismissed' => 'Rejeté', 
                                            'action_taken' => 'Action Prise'
                                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusValue => $statusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($statusValue); ?>" <?php echo e($report->status === $statusValue ? 'selected' : ''); ?>>
                                                <?php echo e($statusLabel); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </form>
                            </td>
                           <td> 
                                <div class="d-flex justify-content-center gap-2"> 
                                    
                                    
                                    <a href="<?php echo e(route('admin.reports.index', ['report_id' => $report->id])); ?>" class="btn btn-sm btn-outline-info" title="Voir les détails du rapport">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    
                                    <form action="<?php echo e(route('admin.reports.destroy', $report)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce signalement ?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Supprimer le signalement">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    
                                    <?php if($report->article): ?>
                                        <form action="<?php echo e(route('admin.reports.deleteArticle', $report->article)); ?>" method="POST" class="d-inline" onsubmit="return confirm('ATTENTION : Êtes-vous sûr de vouloir SUPPRIMER DÉFINITIVEMENT cet article et marquer les signalements comme traités ?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer définitivement l'Article">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    <?php elseif($report->echange): ?>
                                        <form action="<?php echo e(route('admin.reports.deleteEchange', $report->echange)); ?>" method="POST" class="d-inline" onsubmit="return confirm('ATTENTION : Êtes-vous sûr de vouloir SUPPRIMER DÉFINITIVEMENT cet échange et marquer les signalements comme traités ?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer définitivement l'Échange">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div> 
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4">Aucun signalement trouvé.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <?php echo e($reports->links()); ?>

            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h2 class="card-title h5 mb-0"><i class="bi bi-chat-dots-fill me-2"></i> Conversations</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Participant 1</th>
                            <th>Participant 2</th>
                            <th>Article</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($conversation->id); ?></td>
                            <td><?php echo e($conversation->userOne->name ?? 'N/A'); ?></td>
                            <td><?php echo e($conversation->userTwo->name ?? 'N/A'); ?></td>
                            <td><?php echo e($conversation->article->name ?? 'N/A'); ?></td>
                            <td class="text-center">
                                <a href="<?php echo e(route('messages.show_conversation', $conversation->id)); ?>" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-chat-text me-1"></i> Voir
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <?php echo e($conversations->links()); ?>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="restrictModal" tabindex="-1" aria-labelledby="restrictModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="restrictForm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="restrictModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmer la restriction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment restreindre l'utilisateur <strong id="restrictUserName"></strong> pour une période de 7 jours ?</p>
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-info-circle me-2"></i> L'utilisateur ne pourra plus publier d'articles ni envoyer de messages.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-lock me-1"></i> Restreindre</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="deleteArticleModal" tabindex="-1" aria-labelledby="deleteArticleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteArticleModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirmer la suppression</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir <strong>supprimer définitivement</strong> l'article <strong id="articleNameDelete"></strong> ?</p>
                <div class="alert alert-warning" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> Cette action supprimera également <u>tous les signalements associés</u> et est irréversible.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                <form id="deleteArticleForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="markAsTreatedModal" tabindex="-1" aria-labelledby="markAsTreatedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="markAsTreatedModalLabel"><i class="bi bi-check-circle-fill me-2"></i> Confirmer le traitement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir marquer ce signalement comme <strong>traité</strong> ?</p>
                <p class="mb-0">L'article <strong id="articleNameTreated"></strong> ne sera <u>pas supprimé</u> par cette action.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                <form id="markAsTreatedForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i> Confirmer</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="banModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="banForm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="bi bi-slash-circle me-2"></i> Bannir définitivement</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Bannir <strong id="banUserName"></strong> ? Cette action est définitive.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Motifs fréquents :</label>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Vente d'animaux interdite</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Tentative d'arnaque / Scam</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Contenu inapproprié</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary reason-suggestion">Comportement toxique</button>
                        </div>

                        <label for="banned_reason" class="form-label fw-bold">Motif final (affiché à l'utilisateur)</label>
                        <input type="text" name="banned_reason" id="banned_reason_input" class="form-control" placeholder="Saisissez ou choisissez un motif ci-dessus" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-dark">Confirmer le Bannissement</button>
                </div>
            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="deleteUserForm" action="">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteUserModalLabel"><i class="bi bi-person-x-fill me-2"></i> Supprimer l'utilisateur</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment supprimer l'utilisateur <strong id="userNameToDelete"></strong> ?</p>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Cette action est irréversible et supprimera toutes les données de l'utilisateur !
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Supprimer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="unrestrictModal" tabindex="-1" aria-labelledby="unrestrictModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="unrestrictForm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="unrestrictModalLabel"><i class="bi bi-check-circle-fill me-2"></i> Lever la restriction</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment lever la restriction pour <strong id="unrestrictUserName"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-circle me-1"></i> Annuler</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-unlock me-1"></i> Confirmer</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
    
document.addEventListener('DOMContentLoaded', function () {
    // Événement pour la modale de restriction
    const restrictModal = document.getElementById('restrictModal');
    if (restrictModal) {
        restrictModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const restrictForm = document.getElementById('restrictForm');
            
            document.getElementById('restrictUserName').textContent = userName;
            restrictForm.action = `/admin/users/${userId}/restrict`;
        });
    }

    // Événement pour la modale de levée de restriction
    const unrestrictModal = document.getElementById('unrestrictModal');
    if (unrestrictModal) {
        unrestrictModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const unrestrictForm = document.getElementById('unrestrictForm');
            
            document.getElementById('unrestrictUserName').textContent = userName;
            unrestrictForm.action = `/admin/users/${userId}/unrestrict`;
        });
    }

    // Événement pour la modale de suppression d'utilisateur
    const deleteUserModal = document.getElementById('deleteUserModal');
    if (deleteUserModal) {
        deleteUserModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const userId = button.getAttribute('data-user-id');
            const userName = button.getAttribute('data-user-name');
            const deleteUserForm = document.getElementById('deleteUserForm');
            
            document.getElementById('userNameToDelete').textContent = userName;
            deleteUserForm.action = `/admin/users/${userId}/delete`;
        });
    }

    // Événement pour la modale de suppression d'article
    const deleteArticleModal = document.getElementById('deleteArticleModal');
    if (deleteArticleModal) {
        deleteArticleModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const articleId = button.getAttribute('data-article-id');
            const articleName = button.getAttribute('data-article-name');
            const deleteArticleForm = document.getElementById('deleteArticleForm');
            
            document.getElementById('articleNameDelete').textContent = articleName;
            deleteArticleForm.action = `/admin/articles/${articleId}`;
        });
    }

    // Événement pour la modale "Marquer comme traité"
    const markAsTreatedModal = document.getElementById('markAsTreatedModal');
    if (markAsTreatedModal) {
        markAsTreatedModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const reportId = button.getAttribute('data-report-id');
            const articleName = button.getAttribute('data-article-name');
            const markAsTreatedForm = document.getElementById('markAsTreatedForm');
            
            document.getElementById('articleNameTreated').textContent = articleName;
            markAsTreatedForm.action = `/admin/reports/${reportId}/treat`;
        });
    }
});
   // Gestion des suggestions de motifs
    document.querySelectorAll('.reason-suggestion').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('banned_reason_input').value = this.innerText;
        });
    });

    // Mise à jour de l'URL du formulaire au clic sur le bouton d'ouverture
    document.querySelectorAll('.ban-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-user-id');
            const name = this.getAttribute('data-user-name');
            document.getElementById('banUserName').innerText = name;
            // Assure-toi que cette route correspond à ton web.php
            document.getElementById('banForm').action = `/admin/users/${id}/ban`; 
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('#logFilters button');
    const rows = document.querySelectorAll('.log-row');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');

            // Mise à jour de l'apparence des boutons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            // Filtrage des lignes
            rows.forEach(row => {
                const action = row.getAttribute('data-action');
                
                if (filter === 'all') {
                    row.style.display = '';
                } else if (filter === 'un') {
                    // Filtre spécial pour regrouper 'unban' et 'unrestrict'
                    row.style.display = action.startsWith('un') ? '' : 'none';
                } else {
                    row.style.display = action === filter ? '' : 'none';
                }
            });
        });
    });
});

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.article-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border: 2px solid #e67e22;
}

.table-responsive {
    border-radius: 0.5rem;
}

.card-header.bg-primary, .card-header.bg-warning, .card-header.bg-info {
    border-radius: 0.5rem 0.5rem 0 0;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.05);
}

.dropdown-item i {
    width: 20px;
}
</style>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\projet-l11\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>