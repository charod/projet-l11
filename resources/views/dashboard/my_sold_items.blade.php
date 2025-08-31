<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes articles vendus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e73df;
            --primary-light: #e8eeff;
            --danger: #e74a3b;
            --danger-light: #f8d7da;
            --danger-dark: #c53030;
            --success: #1cc88a;
            --warning: #f6c23e;
            --info: #36b9cc;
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
            max-width: 1200px;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 0.75rem;
        }
        
        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, #3a56c6 100%);
            border-radius: 2px;
        }
        
        .empty-state {
            background: white;
            border-radius: 20px;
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
        
        .article-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }
        
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .article-image {
            height: 220px;
            overflow: hidden;
            position: relative;
        }
        
        .article-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .article-card:hover .article-image img {
            transform: scale(1.05);
        }
        
        .image-placeholder {
            height: 220px;
            background: linear-gradient(135deg, var(--gray-100) 0%, var(--gray-200) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-300);
        }
        
        .article-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            height: calc(100% - 220px);
        }
        
        .article-title {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--gray-800);
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }
        
        .article-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .article-title a:hover {
            color: var(--primary);
        }
        
        .article-description {
            color: var(--gray-600);
            line-height: 1.5;
            margin-bottom: 1rem;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .article-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .badge-category {
            background-color: rgba(78, 115, 223, 0.1);
            color: var(--primary);
        }
        
        .badge-price {
            background-color: rgba(28, 200, 138, 0.1);
            color: var(--success);
        }
        
        .badge-location {
            background-color: rgba(54, 185, 204, 0.1);
            color: var(--info);
        }
        
        .badge-status {
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
        }
        
        .status-available {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
        }
        
        .status-processing {
            background-color: rgba(246, 194, 62, 0.1);
            color: var(--warning);
        }
        
        .status-sold {
            background-color: rgba(231, 74, 59, 0.1);
            color: var(--danger);
        }
        
        .article-actions {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 10;
        }
        
        .dropdown-toggle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.3s ease;
        }
        
        .dropdown-toggle:hover {
            background: var(--gray-100);
            transform: scale(1.1);
        }
        
        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }
        
        .dropdown-item i {
            margin-right: 0.75rem;
            width: 16px;
            text-align: center;
        }
        
        .dropdown-item:hover {
            background-color: var(--gray-100);
        }
        
        .dropdown-item-danger {
            color: var(--danger);
        }
        
        .dropdown-item-danger:hover {
            background-color: rgba(231, 74, 59, 0.1);
        }
        
        .dropdown-divider {
            margin: 0.25rem 0.5rem;
            border-color: var(--gray-200);
        }
        
        .dispute-indicator {
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 10;
        }
        
        .dispute-badge {
            background: linear-gradient(135deg, var(--danger) 0%, #c53030 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(231, 74, 59, 0.3);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .pagination .page-link {
            border-radius: 12px;
            margin: 0 0.2rem;
            color: var(--primary);
            border: 1px solid var(--gray-200);
            padding: 0.5rem 0.75rem;
        }
        
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary) 0%, #3a56c6 100%);
            border-color: var(--primary);
        }
        
        /* Modal Styles */
        .dispute-modal .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }
        
        .modal-header-danger {
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
            border-bottom: none;
            padding: 1.5rem 2rem;
            position: relative;
        }
        
        .modal-header-danger::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            color: white;
        }
        
        .modal-title i {
            font-size: 1.75rem;
            margin-right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-body {
            padding: 2rem;
            background-color: white;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
        }
        
        .form-label i {
            color: var(--danger);
            margin-right: 0.5rem;
        }
        
        .form-control {
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            border: 2px solid var(--gray-200);
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(231, 74, 59, 0.15);
        }
        
        .btn-modal {
            border-radius: 12px;
            padding: 0.875rem 1.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-cancel {
            background-color: white;
            border: 2px solid var(--gray-300);
            color: var(--gray-600);
        }
        
        .btn-cancel:hover {
            background-color: var(--gray-200);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
            border: none;
            color: white;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 74, 59, 0.3);
            color: white;
        }
        
        /* Navigation Styles */
        .nav-disputes {
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
            color: white;
            border-radius: 12px;
            padding: 0.5rem 1rem;
            margin-bottom: 2rem;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .nav-disputes:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 74, 59, 0.3);
            color: white;
        }
        
        .nav-disputes i {
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .article-image, .image-placeholder {
                height: 180px;
            }
            
            .article-content {
                padding: 1.25rem;
            }
            
            .article-title {
                font-size: 1.1rem;
            }
            
            .page-title {
                font-size: 1.75rem;
            }
            
            .modal-body {
                padding: 1.5rem;
            }
        }
        
        .staggered-item {
            opacity: 0;
            animation: fadeInUp 0.6s ease forwards;
        }
        
        @keyframes fadeInUp {
            from { 
                opacity: 0; 
                transform: translateY(20px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">Mes articles vendus ou en cours de vente</h1>
            <a href="{{ route('user.disputes') }}" class="nav-disputes">
                <i class="fas fa-gavel"></i>
                <span>Voir mes litiges</span>
            </a>
        </div>

        @if($articles->isEmpty())
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>Aucun article trouvé</h3>
                <p>Vous n'avez aucun article mis en vente qui soit actuellement vendu ou en cours de transaction.</p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Créer une annonce
                </a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach ($articles as $index => $article)
                    @php
                        $currentOrderItem = $article->orderItems->firstWhere(function ($item) {
                            return $item->order && $item->order->status !== \App\Enums\OrderStatus::CANCELLED 
                                && $item->order->status !== \App\Enums\OrderStatus::COMPLETED;
                        });
                        
                        $soldOrderItem = $article->orderItems->firstWhere(function ($item) {
                            return $item->order && $item->order->status === \App\Enums\OrderStatus::COMPLETED;
                        });
                        
                        $hasDispute = false;
                        foreach ($article->orderItems as $orderItem) {
                            if ($orderItem->order && $orderItem->order->dispute) {
                                $hasDispute = true;
                                break;
                            }
                        }
                    @endphp

                    <div class="col staggered-item" style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="article-card">
                            @if($hasDispute)
                                <div class="dispute-indicator">
                                    <span class="dispute-badge">
                                        <i class="fas fa-gavel me-1"></i>Litige
                                    </span>
                                </div>
                            @endif
                            
                            <div class="article-actions">
                                <button class="dropdown-toggle" type="button" id="dropdownMenuButton{{ $article->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton{{ $article->id }}">
                                    <li>
                                        <a href="{{ route('articles.show', $article) }}" class="dropdown-item">
                                            <i class="fas fa-cog"></i>Gérer l'article
                                        </a>
                                    </li>
                                    
                                    @foreach ($article->orderItems as $orderItem)
                                        @if($orderItem->order)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a href="{{ route('user.order.show', $orderItem->order) }}" class="dropdown-item">
                                                <i class="fas fa-receipt"></i>Voir la commande #{{ $orderItem->order->id }}
                                            </a>
                                        </li>
                                        @if ($orderItem->order->dispute)
                                        <li>
                                            <a href="{{ route('disputes.show', $orderItem->order->dispute) }}" class="dropdown-item dropdown-item-danger">
                                                <i class="fas fa-gavel"></i>Voir le litige
                                            </a>
                                        </li>
                                        @else
                                        <li>
                                            <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#disputeModal" data-order-id="{{ $orderItem->order->id }}">
                                                <i class="fas fa-exclamation-circle"></i>Ouvrir un litige
                                            </button>
                                        </li>
                                        @endif
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            
                            <div class="article-image">
                                @if($article->photos->count() > 0)
                                    <img src="{{ $article->photos->first()->url }}" alt="Image de {{ $article->name }}">
                                @else
                                    <div class="image-placeholder">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="article-content">
                                <h3 class="article-title">
                                    <a href="{{ route('articles.show', $article) }}">{{ $article->name }}</a>
                                </h3>
                                
                                <p class="article-description">{{ Str::limit($article->description, 100) }}</p>
                                
                                <div class="article-meta">
                                    <span class="article-badge badge-category">
                                        <i class="fas fa-tag me-1"></i>{{ $article->category->name }}
                                    </span>
                                    <span class="article-badge badge-price">
                                        <i class="fas fa-euro-sign me-1"></i>{{ number_format($article->price, 2) }} €
                                    </span>
                                    @if($article->city)
                                    <span class="article-badge badge-location">
                                        <i class="fas fa-map-marker-alt me-1"></i>{{ $article->city->name }}
                                    </span>
                                    @endif
                                </div>
                                
                                <div class="mt-auto">
                                    @if($currentOrderItem)
                                        <span class="article-badge badge-status status-processing">
                                            <i class="fas fa-hourglass-half me-1"></i>Commande {{ ucfirst($currentOrderItem->order->status->value) }}
                                        </span>
                                    @elseif($soldOrderItem)
                                        <span class="article-badge badge-status status-sold">
                                            <i class="fas fa-check-circle me-1"></i>Vendu
                                        </span>
                                    @else
                                        <span class="article-badge badge-status status-available">Disponible</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $articles->links() }}
            </div>
        @endif
        <a href="javascript:history.back()" class="btn btn-secondary d-flex align-items-center fw-bold py-2 px-3 rounded-pill shadow-sm">
    <i class="bi bi-arrow-left me-2"></i>
    Retour
</a>
    </div>

    <!-- Modal pour ouvrir un litige -->
    <div class="modal fade dispute-modal" id="disputeModal" tabindex="-1" aria-labelledby="disputeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header modal-header-danger">
                    <h5 class="modal-title" id="disputeModalLabel">
                        <i class="fas fa-exclamation-triangle"></i>
                        Ouvrir un litige
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="disputeForm" action="{{ route('disputes.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="order_id" id="disputeOrderId">
                        
                        <div class="mb-4">
                            <label for="disputeSubject" class="form-label">
                                <i class="fas fa-flag me-1"></i>Sujet du litige
                            </label>
                            <input type="text" class="form-control" id="disputeSubject" name="reasons" required 
                                   placeholder="Ex: Article non reçu, Article endommagé, etc.">
                        </div>
                        
                        <div class="mb-4">
                            <label for="disputeMessage" class="form-label">
                                <i class="fas fa-comment-dots me-1"></i>Description détaillée
                            </label>
                            <textarea class="form-control" id="disputeMessage" name="content" rows="5" required 
                                      placeholder="Décrivez en détail le problème rencontré..."></textarea>
                            <div class="form-text">Plus vous fournirez de détails, plus nous pourrons vous aider rapidement</div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-cancel btn-modal" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-submit btn-modal">
                            <i class="fas fa-paper-plane me-2"></i>Soumettre le litige
                        </button>
                    </div>
                </form>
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
            
            // Animation pour les indicateurs de litige
            const disputeBadges = document.querySelectorAll('.dispute-badge');
            disputeBadges.forEach(badge => {
                setInterval(() => {
                    badge.classList.toggle('pulse');
                }, 2000);
            });
            
            // Gestion de la modal de litige
            const disputeModal = document.getElementById('disputeModal');
            if (disputeModal) {
                disputeModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const orderId = button.getAttribute('data-order-id');
                    const orderInput = document.getElementById('disputeOrderId');
                    
                    if (orderInput && orderId) {
                        orderInput.value = orderId;
                    }
                    
                    // Réinitialiser le formulaire
                    const form = document.getElementById('disputeForm');
                    if (form) {
                        form.reset();
                    }
                });
            }
            
            // Validation du formulaire
            const disputeForm = document.getElementById('disputeForm');
            if (disputeForm) {
                disputeForm.addEventListener('submit', function(e) {
                    const subject = document.getElementById('disputeSubject').value.trim();
                    const message = document.getElementById('disputeMessage').value.trim();
                    
                    if (!subject || !message) {
                        e.preventDefault();
                        alert('Veuillez remplir tous les champs obligatoires.');
                        return false;
                    }
                    
                    // Animation de chargement
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Traitement...';
                        submitBtn.disabled = true;
                    }
                });
            }
        });
    </script>
</body>
</html>