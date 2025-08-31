<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Litiges - Vendeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e73df;
            --warning: #f6c23e;
            --warning-light: #fdf6e3;
            --warning-dark: #dda20a;
            --danger: #e74a3b;
            --success: #1cc88a;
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
        
        .dispute-container {
            max-width: 1000px;
        }
        
        .dispute-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .card-header-warning {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
            border-bottom: none;
            padding: 1.5rem 2rem;
            position: relative;
        }
        
        .card-header-warning::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .card-title {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            margin-bottom: 0;
            color: #2d3748;
        }
        
        .title-icon {
            font-size: 1.75rem;
            margin-right: 1rem;
            background: rgba(255, 255, 255, 0.3);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .card-body {
            padding: 2rem;
            background-color: white;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--gray-600);
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: var(--gray-300);
        }
        
        .empty-state h5 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--gray-600);
        }
        
        .dispute-list {
            display: grid;
            gap: 1rem;
        }
        
        .dispute-item {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid var(--warning);
            display: flex;
            justify-content: between;
            align-items: center;
        }
        
        .dispute-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .dispute-info {
            flex: 1;
        }
        
        .dispute-id {
            font-weight: 700;
            color: var(--gray-800);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .dispute-id i {
            color: var(--warning);
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }
        
        .dispute-reason {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }
        
        .dispute-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .detail-item i {
            margin-right: 0.5rem;
            color: var(--gray-600);
        }
        
        .status-badge {
            padding: 0.4rem 0.8rem;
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
            color: var(--warning-dark);
        }
        
        .status-resolved {
            background-color: rgba(28, 200, 138, 0.1);
            color: var(--success);
        }
        
        .status-closed {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
        }
        
        .btn-view {
            background: linear-gradient(135deg, var(--primary) 0%, #3a56c6 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
            color: white;
        }
        
        .btn-view i {
            margin-right: 0.5rem;
        }
        
        .dispute-count {
            background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
            color: #2d3748;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        
        .dispute-count i {
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .dispute-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dispute-actions {
                width: 100%;
                margin-top: 1rem;
                display: flex;
                justify-content: flex-end;
            }
            
            .dispute-details {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .card-title {
                font-size: 1.25rem;
            }
            
            .title-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
        }
        
        .animation-fade-in {
            animation: fadeIn 0.6s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .staggered-item {
            opacity: 0;
            animation: fadeIn 0.6s ease forwards;
        }
    </style>
</head>
<body>
    <div class="container my-5 dispute-container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card dispute-card">
                    <div class="card-header card-header-warning">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="card-title">
                                <div class="title-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                Vos litiges en tant que vendeur
                            </h4>
                            <span class="dispute-count">
                                <i class="fas fa-list"></i>
                                {{ $disputes->count() }} litige(s)
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        @if ($disputes->isEmpty())
                            <div class="empty-state">
                                <i class="fas fa-handshake"></i>
                                <h5>Aucun litige en cours</h5>
                                <p class="mb-4">Vous n'avez aucun litige à traiter pour le moment.</p>
                                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-left me-2"></i>Retour au tableau de bord
                                </a>
                            </div>
                        @else
                            <div class="dispute-list">
                                @foreach ($disputes as $index => $dispute)
                                    <div class="dispute-item staggered-item" style="animation-delay: {{ $index * 0.1 }}s">
                                        <div class="dispute-info">
                                            <div class="dispute-id">
                                                <i class="fas fa-hashtag"></i>
                                                Litige #{{ $dispute->id }}
                                            </div>
                                            <div class="dispute-reason">
                                                {{ $dispute->reasons }}
                                            </div>
                                            <div class="dispute-details">
                                                <div class="detail-item">
                                                    <i class="fas fa-shopping-cart"></i>
                                                    Commande #{{ $dispute->order->id }}
                                                </div>
                                                <div class="detail-item">
                                                    <i class="fas fa-user"></i>
                                                    Client: {{ $dispute->user->name }}
                                                </div>
                                                <div class="detail-item">
                                                    <i class="fas fa-calendar"></i>
                                                    {{ $dispute->created_at->format('d/m/Y') }}
                                                </div>
                                            </div>
                                            <span class="status-badge status-{{ $dispute->status }}">
                                                {{ ucfirst($dispute->status) }}
                                            </span>
                                        </div>
                                        <div class="dispute-actions">
                                            <a href="{{ route('disputes.show', $dispute->id) }}" class="btn btn-view">
                                                <i class="fas fa-eye me-2"></i>Voir le litige
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'apparition des éléments
            const staggeredItems = document.querySelectorAll('.staggered-item');
            staggeredItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Effet de survol pour les badges de statut
            const statusBadges = document.querySelectorAll('.status-badge');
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
</html>